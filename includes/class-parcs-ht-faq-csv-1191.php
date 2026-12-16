<?php

if (!defined('ABSPATH')) { exit; }

/**
 * FAQ 1.19.1 — administration CSV.
 *
 * La FAQ reste stockée dans parcs_ht_faq et reste totalement indépendante
 * des saisons. Cette couche remplace uniquement l'ancien parcours Google
 * Apps Script dans l'administration ; le moteur public 1.19.0 est conservé.
 */
final class Parcs_HT_FAQ_CSV_1191 {
    const PREVIEW_TTL = 1800;
    const MAX_BYTES = 5242880;
    const MAX_ROWS = 2000;
    const SITE_CODE_OPTION = 'parcs_ht_faq_csv_site_code';
    const EXPORT_VERSION = '1';

    public static function init() {
        // Désactive les anciens endpoints Google 1.19.0 : ils ne sont plus
        // accessibles depuis l'administration 1.19.1.
        remove_action('admin_post_parcs_ht_faq_save_connection', array('Parcs_HT_FAQ', 'save_connection'));
        remove_action('admin_post_parcs_ht_faq_check_google', array('Parcs_HT_FAQ', 'check_google'));
        remove_action('admin_post_parcs_ht_faq_apply_import', array('Parcs_HT_FAQ', 'apply_import'));

        add_action('admin_post_parcs_ht_faq_csv_configure_site', array(__CLASS__, 'configure_site'));
        add_action('admin_post_parcs_ht_faq_csv_export', array(__CLASS__, 'export_csv'));
        add_action('admin_post_parcs_ht_faq_csv_preview', array(__CLASS__, 'preview_csv'));
        add_action('admin_post_parcs_ht_faq_csv_apply', array(__CLASS__, 'apply_csv'));
        add_action('admin_menu', array(__CLASS__, 'replace_page'), 60);
    }

    public static function replace_page() {
        if (!class_exists('Parcs_HT_Admin') || !class_exists('Parcs_HT_FAQ')) return;
        $hook = get_plugin_page_hookname(Parcs_HT_FAQ::PAGE, Parcs_HT_Admin::PAGE);
        if (!$hook) return;
        remove_action($hook, array('Parcs_HT_FAQ', 'page'));
        add_action($hook, array(__CLASS__, 'page'));
    }

    private static function raw_settings() {
        $settings = get_option(Parcs_HT_FAQ::OPTION, array());
        return is_array($settings) ? $settings : array();
    }

    private static function normalize_site_code($value) {
        $code = is_string($value) ? strtoupper(trim($value)) : '';
        return preg_match('/^[A-Z][A-Z0-9]{0,15}$/D', $code) ? $code : '';
    }

    private static function site_code() {
        return self::normalize_site_code(get_option(self::SITE_CODE_OPTION, ''));
    }

    private static function has_site_items($site_code) {
        if ($site_code === '') return false;
        $settings = self::raw_settings();
        foreach ((array)($settings['items'] ?? array()) as $item) {
            if (is_array($item) && self::belongs_to_site($item['id'] ?? '', $site_code)) return true;
        }
        return false;
    }

    public static function configure_site() {
        if (!current_user_can('manage_options')) wp_die('Accès refusé.');
        check_admin_referer('parcs_ht_faq_csv_configure_site');
        $current = self::site_code();
        if (self::has_site_items($current)) self::error_redirect('Des fiches utilisent déjà ce code FAQ. Il ne peut pas être remplacé ici.');
        $code = self::normalize_site_code(isset($_POST['site_code']) ? wp_unslash($_POST['site_code']) : '');
        if ($code === '') self::error_redirect('Indiquez le préfixe de ce site : une lettre suivie de 15 lettres ou chiffres au maximum.');
        if ($code !== $current) update_option(self::SITE_CODE_OPTION, $code, false);
        if (self::site_code() !== $code) self::error_redirect('Impossible d’enregistrer le code FAQ. Actualisez la page.');
        delete_transient(self::preview_key());
        self::redirect();
    }

    private static function belongs_to_site($id, $site_code) {
        $id = strtoupper((string)$id);
        return $site_code !== '' && preg_match('/^[A-Z0-9][A-Z0-9_-]{2,80}$/D', $id)
            && strpos($id, $site_code . '-') === 0;
    }

    private static function items_fingerprint($settings) {
        return hash('sha256', wp_json_encode((array)($settings['items'] ?? array())));
    }

    private static function preview_key() {
        return 'parcs_ht_faq_csv_preview_' . (int)get_current_user_id();
    }

    private static function redirect($args = array()) {
        wp_safe_redirect(add_query_arg(array_merge(array('page'=>Parcs_HT_FAQ::PAGE), $args), admin_url('admin.php')));
        exit;
    }

    private static function error_redirect($message) {
        set_transient('parcs_ht_faq_csv_notice_' . (int)get_current_user_id(), sanitize_text_field((string)$message), 120);
        self::redirect(array('faq_csv_error'=>'1'));
    }

    private static function notice() {
        $key = 'parcs_ht_faq_csv_notice_' . (int)get_current_user_id();
        $message = get_transient($key);
        if ($message) delete_transient($key);
        return is_string($message) ? $message : '';
    }

    private static function normalize_text($value) {
        $value = remove_accents(wp_strip_all_tags((string)$value));
        $value = strtolower($value);
        $value = preg_replace('/[^a-z0-9]+/', '-', $value);
        return trim((string)$value, '-');
    }

    private static function value_from($row, $aliases, $fallback = '') {
        if (!is_array($row)) return $fallback;
        foreach ((array)$aliases as $alias) {
            if (array_key_exists($alias, $row)) return is_scalar($row[$alias]) ? (string)$row[$alias] : $fallback;
        }
        $normalized = array();
        foreach ($row as $key => $value) $normalized[self::normalize_text($key)] = $value;
        foreach ((array)$aliases as $alias) {
            $key = self::normalize_text($alias);
            if (array_key_exists($key, $normalized)) return is_scalar($normalized[$key]) ? (string)$normalized[$key] : $fallback;
        }
        return $fallback;
    }

    private static function list_from($value) {
        $parts = preg_split('/\s*\|\s*|\r\n|\r|\n/', (string)$value);
        $out = array();
        foreach ((array)$parts as $part) {
            $part = sanitize_text_field(trim((string)$part));
            if ($part !== '') $out[] = $part;
        }
        return array_values(array_unique($out));
    }

    private static function bool_value($value) {
        return in_array(self::normalize_text($value), array('1','oui','yes','ja','true','actif','active'), true);
    }

    private static function triple($fr, $en, $de) {
        return array('fr'=>(string)$fr, 'en'=>(string)$en, 'de'=>(string)$de);
    }

    private static function category_labels($category, $row) {
        $category = sanitize_text_field((string)$category);
        $slug = self::normalize_text($category);
        $dictionary = array(
            'horaires'=>self::triple('Horaires','Opening hours','Öffnungszeiten'),
            'meteo'=>self::triple('Météo','Weather','Wetter'),
            'visite'=>self::triple('Visite','Visit','Besuch'),
            'billets'=>self::triple('Billets','Tickets','Tickets'),
            'tarifs'=>self::triple('Tarifs','Prices','Preise'),
            'tarifs-reduits'=>self::triple('Tarifs réduits','Reduced rates','Ermäßigte Tarife'),
            'paiement'=>self::triple('Paiement','Payment','Zahlung'),
            'accessibilite'=>self::triple('Accessibilité','Accessibility','Barrierefreiheit'),
            'chiens'=>self::triple('Chiens','Dogs','Hunde'),
            'restauration'=>self::triple('Restauration','Food & drink','Gastronomie'),
            'pique-nique'=>self::triple('Pique-nique','Picnic','Picknick'),
            'familles'=>self::triple('Familles','Families','Familien'),
            'parking'=>self::triple('Parking','Parking','Parkplatz'),
            'acces'=>self::triple('Accès','Getting here','Anreise'),
            'camping-car'=>self::triple('Camping-car','Camper vans','Wohnmobile'),
            'groupes'=>self::triple('Groupes','Groups','Gruppen'),
            'groupes-scolaires'=>self::triple('Groupes scolaires','School groups','Schulgruppen'),
            'activites'=>self::triple('Activités','Activities','Aktivitäten'),
            'regles-du-parc'=>self::triple('Règles du parc','Visiting rules','Besuchsregeln'),
            'animations'=>self::triple('Animations','Activities & talks','Animationen'),
            'tombola-demande-de-lots'=>self::triple('Tombola / demande de lots','Raffle / prize requests','Tombola / Sachspendenanfragen'),
        );
        $labels = isset($dictionary[$slug]) ? $dictionary[$slug] : self::triple($category, $category, $category);
        $en = sanitize_text_field(self::value_from($row, array('Catégorie EN','Categorie EN','Category EN'), ''));
        $de = sanitize_text_field(self::value_from($row, array('Catégorie DE','Categorie DE','Kategorie DE'), ''));
        if ($en !== '') $labels['en'] = $en;
        if ($de !== '') $labels['de'] = $de;
        return $labels;
    }

    private static function safe_public_url($candidate) {
        $candidate = trim((string)$candidate);
        if (!preg_match('#^https://#i', $candidate)) return '';
        $url = esc_url_raw($candidate);
        $host = strtolower((string)wp_parse_url($url, PHP_URL_HOST));
        if ($host === '' || in_array($host, array('docs.google.com','drive.google.com','mail.google.com'), true)) return '';
        return $url;
    }

    private static function public_urls($row) {
        $urls = self::triple('', '', '');
        $aliases = array(
            'fr'=>array('Lien de redirection FR','Lien public FR','URL publique FR','Public URL FR','Lien public','URL publique','Public URL'),
            'de'=>array('Weiterleitungslink DE','Lien de redirection DE','Lien public DE','URL publique DE','Public URL DE'),
            'en'=>array('Redirect link EN','Lien de redirection EN','Lien public EN','URL publique EN','Public URL EN'),
        );
        foreach ($aliases as $language => $headers) {
            $urls[$language] = self::safe_public_url(self::value_from($row, $headers, ''));
        }
        if ($urls['fr'] === '' && !isset($row['Version export FAQ'])) {
            $urls['fr'] = self::safe_public_url(self::value_from($row, array('Source principale','Source'), ''));
        }
        return $urls;
    }

    private static function default_link_label($category) {
        $slug = self::normalize_text($category);
        if ($slug === 'horaires') return self::triple('Voir les horaires à jour','See current opening hours','Aktuelle Öffnungszeiten ansehen');
        if ($slug === 'tarifs' || $slug === 'tarifs-reduits') return self::triple('Voir les tarifs à jour','See current prices','Aktuelle Preise ansehen');
        if (strpos($slug, 'groupes') === 0) return self::triple('Voir les informations groupes','See group information','Gruppeninformationen ansehen');
        if ($slug === 'acces' || $slug === 'camping-car' || $slug === 'parking') return self::triple('Voir les informations d’accès','See access information','Anreiseinformationen ansehen');
        return self::triple('Voir les informations à jour','See up-to-date information','Aktuelle Informationen ansehen');
    }

    private static function response_mode($row, $id, $category, $dynamic, $public_url) {
        $raw = self::normalize_text(self::value_from($row, array('Mode FAQ','Type de réponse','Type de reponse','Response mode'), ''));
        if (in_array($raw, array('direct','reponse-directe'), true)) return 'direct';
        if (in_array($raw, array('lien','reponse-lien','answer-link','answer-linked'), true)) return 'answer_link';
        if (in_array($raw, array('renvoi','renvoi-canonique','canonical','lien-dynamique','link-only'), true)) return 'canonical';
        $category_slug = self::normalize_text($category);
        if ($public_url !== '' && ($category_slug === 'horaires' || $category_slug === 'tarifs') && preg_match('/-(?:OUV|TAR)-001$/', strtoupper((string)$id))) return 'canonical';
        if ($dynamic && $public_url !== '') return 'answer_link';
        return 'direct';
    }

    private static function import_row($row, $order) {
        if (!is_array($row)) return null;
        $id = strtoupper(sanitize_text_field(self::value_from($row, array('ID stable','ID','Stable ID'), '')));
        if ($id === '' || !preg_match('/^[A-Z0-9][A-Z0-9_-]{2,80}$/', $id)) return null;

        $priority = strtoupper(sanitize_text_field(self::value_from($row, array('Priorité','Priorite','Priority'), 'P3')));
        if (!in_array($priority, array('P1','P2','P3'), true)) $priority = 'P3';
        $category = sanitize_text_field(self::value_from($row, array('Catégorie','Categorie','Category'), 'Autres'));
        if ($category === '') $category = 'Autres';

        $question = array(
            'fr'=>sanitize_text_field(self::value_from($row, array('Question canonique FR','Question FR'), '')),
            'en'=>sanitize_text_field(self::value_from($row, array('Question canonique EN','Question EN'), '')),
            'de'=>sanitize_text_field(self::value_from($row, array('Question canonique DE','Question DE','Frage DE'), '')),
        );
        $answer = array(
            'fr'=>wp_kses_post(self::value_from($row, array('Réponse courte FR','Reponse courte FR','Réponse FR','Reponse FR'), '')),
            'en'=>wp_kses_post(self::value_from($row, array('Réponse courte EN','Reponse courte EN','Answer EN','Short answer EN'), '')),
            'de'=>wp_kses_post(self::value_from($row, array('Réponse courte DE','Reponse courte DE','Antwort DE','Kurzantwort DE'), '')),
        );
        if ($question['fr'] === '' || $answer['fr'] === '') return null;

        $variants = array(
            'fr'=>self::list_from(self::value_from($row, array('Variantes / formulations IA FR','Variantes FR','Synonymes FR'), '')),
            'en'=>self::list_from(self::value_from($row, array('Variantes / formulations IA EN','Variantes EN','Synonymes EN','AI variants / phrasings EN'), '')),
            'de'=>self::list_from(self::value_from($row, array('Variantes / formulations IA DE','Variantes DE','Synonymes DE','Varianten / KI-Formulierungen DE'), '')),
        );

        $visibility = sanitize_text_field(self::value_from($row, array('Usage / visibilité','Usage / visibilite','Usage','Visibilité','Visibility'), ''));
        $status = sanitize_text_field(self::value_from($row, array('Statut','Status'), ''));
        $status_key = self::normalize_text($status);
        $visibility_key = self::normalize_text($visibility);
        $publishable = in_array($status_key, array('valide','publie','published'), true) && (strpos($visibility_key, 'faq-publique') !== false || strpos($visibility_key, 'public-faq') !== false);
        $dynamic = self::bool_value(self::value_from($row, array('Donnée dynamique ?','Donnee dynamique ?','Dynamique','Dynamic'), ''));
        $public_url = self::public_urls($row);
        $mode_url = $public_url['fr'] !== '' ? $public_url['fr'] : ($public_url['en'] !== '' ? $public_url['en'] : $public_url['de']);
        $link_label = self::default_link_label($category);
        $button_label = self::triple('', '', '');
        foreach (array('fr'=>'FR','en'=>'EN','de'=>'DE') as $language => $suffix) {
            $custom = sanitize_text_field(self::value_from($row, array('Libellé du lien ' . $suffix, 'Libelle du lien ' . $suffix, 'Link label ' . $suffix), ''));
            if ($custom !== '') $link_label[$language] = $custom;

            $button_aliases = array(
                'fr'=>array('Texte bouton FR','Libellé bouton FR','Libelle bouton FR','Button text FR','Button label FR'),
                'de'=>array('Button-Text DE','Texte bouton DE','Libellé bouton DE','Libelle bouton DE','Button text DE','Button label DE'),
                'en'=>array('Button text EN','Texte bouton EN','Libellé bouton EN','Libelle bouton EN','Button-Text EN','Button label EN'),
            );
            $button_label[$language] = sanitize_text_field(self::value_from($row, $button_aliases[$language], ''));
        }

        return array(
            'id'=>$id,
            'priority'=>$priority,
            'category'=>$category,
            'category_label'=>self::category_labels($category, $row),
            'question'=>$question,
            'variants'=>$variants,
            'answer'=>$answer,
            'visibility'=>$visibility,
            'dynamic'=>$dynamic ? '1' : '0',
            'source_url'=>esc_url_raw(self::value_from($row, array('Source principale','Source'), '')),
            'public_url'=>$public_url,
            'link_label'=>$link_label,
            'button_label'=>$button_label,
            'response_mode'=>self::response_mode($row, $id, $category, $dynamic, $mode_url),
            'verified'=>sanitize_text_field(self::value_from($row, array('Vérifié le','Verifie le','Verified'), '')),
            'status'=>$status,
            'notes'=>sanitize_textarea_field(self::value_from($row, array('Notes / garde-fou','Notes','Guardrail'), '')),
            'enabled'=>$publishable ? '1' : '0',
            'remote_order'=>(int)$order,
        );
    }

    private static function item_fingerprint($item) {
        $copy = is_array($item) ? $item : array();
        unset($copy['remote_order']);
        return hash('sha256', wp_json_encode($copy));
    }

    private static function strip_bom($value) {
        $value = (string)$value;
        return strncmp($value, "\xEF\xBB\xBF", 3) === 0 ? substr($value, 3) : $value;
    }

    private static function detect_delimiter($path) {
        foreach (array(',', ';', "\t") as $delimiter) {
            $handle = fopen($path, 'rb');
            if (!$handle) continue;
            if (fread($handle, 3) !== "\xEF\xBB\xBF") rewind($handle);
            $found = false;
            for ($i = 0; $i < 15 && ($row = fgetcsv($handle, 0, $delimiter, '"', '')) !== false; $i++) {
                if (isset($row[0])) $row[0] = self::strip_bom($row[0]);
                if (in_array('ID stable', array_map('trim', $row), true)) { $found = true; break; }
            }
            fclose($handle);
            if ($found) return $delimiter;
        }
        return '';
    }

    private static function parse_csv($path, $park_code) {
        $delimiter = self::detect_delimiter($path);
        if ($delimiter === '') self::error_redirect('Format CSV non reconnu : la colonne « ID stable » est introuvable.');
        $handle = fopen($path, 'rb');
        if (!$handle) self::error_redirect('Impossible de lire le fichier CSV.');
        if (fread($handle, 3) !== "\xEF\xBB\xBF") rewind($handle);

        $headers = null;
        $records = array();
        $seen = array();
        $row_number = 0;
        while (($cells = fgetcsv($handle, 0, $delimiter, '"', '')) !== false) {
            $row_number++;
            if ($row_number > self::MAX_ROWS + 20) { fclose($handle); self::error_redirect('Le CSV contient trop de lignes.'); }
            if (isset($cells[0])) $cells[0] = self::strip_bom($cells[0]);
            $cells = array_map(static function ($value) { return trim((string)$value); }, $cells);

            if ($headers === null) {
                if (!in_array('ID stable', $cells, true)) continue;
                $headers = $cells;
                $required = array('ID stable','Question canonique FR','Réponse courte FR','Statut','Usage / visibilité');
                foreach ($required as $required_header) {
                    if (!in_array($required_header, $headers, true)) { fclose($handle); self::error_redirect('CSV incomplet : colonne requise manquante (« ' . $required_header . ' »).'); }
                }
                $non_empty = array_values(array_filter($headers, static function ($value) { return $value !== ''; }));
                if (count($non_empty) !== count(array_unique($non_empty))) { fclose($handle); self::error_redirect('CSV invalide : un nom de colonne est dupliqué.'); }
                continue;
            }

            $has_value = false;
            foreach ($cells as $cell) if ($cell !== '') { $has_value = true; break; }
            if (!$has_value) continue;
            if (count($cells) < count($headers)) $cells = array_pad($cells, count($headers), '');
            if (count($cells) > count($headers)) $cells = array_slice($cells, 0, count($headers));
            $record = array();
            foreach ($headers as $index => $header) if ($header !== '') $record[$header] = $cells[$index] ?? '';

            if (isset($record['Code du site']) && self::normalize_site_code($record['Code du site']) !== $park_code) {
                fclose($handle);
                self::error_redirect('Le CSV a été exporté pour un autre site ou le code du site est vide. Import annulé.');
            }
            if (isset($record['Version export FAQ'])) {
                if ($record['Version export FAQ'] !== self::EXPORT_VERSION) { fclose($handle); self::error_redirect('Version d’export FAQ non reconnue.'); }
                $record = array_map(array(__CLASS__, 'decode_export_cell'), $record);
            }

            $id = strtoupper(trim((string)($record['ID stable'] ?? '')));
            if ($id === '') continue;
            if (!self::belongs_to_site($id, $park_code)) { fclose($handle); self::error_redirect('Le CSV contient une fiche d’un autre parc (' . $id . '). Import annulé.'); }
            if (isset($seen[$id])) { fclose($handle); self::error_redirect('Le CSV contient un ID stable dupliqué : ' . $id . '.'); }
            $seen[$id] = true;
            $records[] = $record;
        }
        fclose($handle);
        if ($headers === null) self::error_redirect('Format CSV non reconnu.');
        if (!$records) self::error_redirect('Aucune fiche FAQ n’a été trouvée dans le CSV.');
        return $records;
    }

    public static function preview_csv() {
        if (!current_user_can('manage_options')) wp_die('Accès refusé.');
        check_admin_referer('parcs_ht_faq_csv_preview');
        delete_transient(self::preview_key());

        $park_code = self::site_code();
        if ($park_code === '') self::error_redirect('Configurez d’abord le code FAQ de ce site.');
        if (empty($_FILES['faq_csv']) || !is_array($_FILES['faq_csv'])) self::error_redirect('Choisissez un fichier CSV.');
        $file = $_FILES['faq_csv'];
        if ((int)($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) self::error_redirect('Le téléversement du CSV a échoué.');
        $name = sanitize_file_name((string)($file['name'] ?? ''));
        if (strtolower(pathinfo($name, PATHINFO_EXTENSION)) !== 'csv') self::error_redirect('Le fichier doit avoir l’extension .csv.');
        $size = (int)($file['size'] ?? 0);
        if ($size < 1 || $size > self::MAX_BYTES) self::error_redirect('Le CSV est vide ou dépasse 5 Mo.');
        $path = (string)($file['tmp_name'] ?? '');
        if ($path === '' || !is_uploaded_file($path)) self::error_redirect('Fichier CSV temporaire invalide.');

        $records = self::parse_csv($path, $park_code);
        $items_fingerprint = self::items_fingerprint(self::raw_settings());
        $current = Parcs_HT_FAQ::settings();
        $current_index = array();
        foreach ((array)($current['items'] ?? array()) as $item) {
            if (is_array($item) && !empty($item['id'])) $current_index[(string)$item['id']] = $item;
        }

        $rows = array();
        $counts = array('new'=>0,'modified'=>0,'unchanged'=>0,'blocked'=>0,'invalid'=>0);
        foreach ($records as $order => $record) {
            $item = self::import_row($record, $order);
            if (!$item) { $counts['invalid']++; continue; }
            $id = (string)$item['id'];
            if (isset($record['Version export FAQ'], $current_index[$id]['remote_order'])) $item['remote_order'] = $current_index[$id]['remote_order'];
            $publishable = (string)$item['enabled'] === '1';
            if (!$publishable) { $change = 'blocked'; $counts['blocked']++; }
            elseif (!isset($current_index[$id])) { $change = 'new'; $counts['new']++; }
            elseif (hash_equals(self::item_fingerprint($current_index[$id]), self::item_fingerprint($item))) { $change = 'unchanged'; $counts['unchanged']++; }
            else { $change = 'modified'; $counts['modified']++; }
            $rows[] = array('id'=>$id,'change'=>$change,'publishable'=>$publishable,'item'=>$item);
        }
        if (!$rows) self::error_redirect('Aucune fiche exploitable n’a été trouvée dans le CSV.');

        set_transient(self::preview_key(), array(
            'created_at'=>time(),
            'park_code'=>$park_code,
            'source_name'=>$name,
            'items_fingerprint'=>$items_fingerprint,
            'counts'=>$counts,
            'rows'=>$rows,
        ), self::PREVIEW_TTL);
        self::redirect(array('csv_preview'=>'1'));
    }

    private static function add_revision($settings, $reason) {
        $revisions = get_option(Parcs_HT_FAQ::REVISIONS_OPTION, array());
        if (!is_array($revisions)) $revisions = array();
        array_unshift($revisions, array(
            'id'=>gmdate('YmdHis') . '-' . wp_generate_password(6, false, false),
            'created_at'=>time(),
            'reason'=>sanitize_text_field((string)$reason),
            'items'=>isset($settings['items']) && is_array($settings['items']) ? array_values($settings['items']) : array(),
            'has_import'=>(string)($settings['has_import'] ?? '0'),
            'last_import'=>(string)($settings['last_import'] ?? ''),
        ));
        $revisions = array_slice($revisions, 0, 10);
        update_option(Parcs_HT_FAQ::REVISIONS_OPTION, $revisions, false);
        if (get_option(Parcs_HT_FAQ::REVISIONS_OPTION) !== $revisions) self::error_redirect('Sauvegarde de sécurité impossible : import annulé.');
    }

    public static function apply_csv() {
        if (!current_user_can('manage_options')) wp_die('Accès refusé.');
        check_admin_referer('parcs_ht_faq_csv_apply');
        $preview = get_transient(self::preview_key());
        if (!is_array($preview) || empty($preview['rows'])) self::error_redirect('L’aperçu CSV a expiré. Importez à nouveau le fichier.');

        $site_code = self::site_code();
        if ($site_code === '' || ($preview['park_code'] ?? '') !== $site_code) self::error_redirect('Ce fichier ne correspond pas au site actuel. Relancez l’analyse.');
        $settings = self::raw_settings();
        if (!hash_equals(self::items_fingerprint($settings), (string)($preview['items_fingerprint'] ?? ''))) self::error_redirect('La FAQ a changé depuis l’aperçu. Relancez l’analyse.');

        $selected = array();
        if (isset($_POST['selected']) && is_array($_POST['selected'])) $selected = array_values(array_unique(array_map('sanitize_text_field', wp_unslash($_POST['selected']))));
        if (!$selected) self::error_redirect('Aucune modification n’a été sélectionnée.');

        $index = array();
        foreach ((array)($settings['items'] ?? array()) as $item) if (is_array($item) && !empty($item['id'])) $index[(string)$item['id']] = $item;
        $applied = 0;
        foreach ((array)$preview['rows'] as $row) {
            if (!is_array($row) || empty($row['publishable']) || !isset($row['item']) || !is_array($row['item'])) continue;
            $id = (string)($row['id'] ?? '');
            if (!in_array($id, $selected, true)) continue;
            if (!self::belongs_to_site($id, $site_code) || ($row['item']['id'] ?? '') !== $id) self::error_redirect('Une fiche sélectionnée ne correspond pas au site actuel. Import annulé.');
            if (isset($index[$id]) && hash_equals(self::item_fingerprint($index[$id]), self::item_fingerprint($row['item']))) continue;
            $index[$id] = $row['item'];
            $applied++;
        }
        if ($applied < 1) self::error_redirect('Aucune fiche validée et publiable n’a été sélectionnée.');

        self::add_revision($settings, 'Avant import CSV FAQ');
        $items = array_values($index);
        usort($items, static function ($a, $b) {
            $pa = (int)substr((string)($a['priority'] ?? 'P3'), 1);
            $pb = (int)substr((string)($b['priority'] ?? 'P3'), 1);
            if ($pa !== $pb) return $pa <=> $pb;
            return (int)($a['remote_order'] ?? 9999) <=> (int)($b['remote_order'] ?? 9999);
        });
        $settings['items'] = $items;
        $settings['has_import'] = '1';
        $settings['last_import'] = gmdate('c');
        $settings['store_version'] = 1;
        update_option(Parcs_HT_FAQ::OPTION, $settings, false);
        if (get_option(Parcs_HT_FAQ::OPTION) !== $settings) self::error_redirect('Échec de l’enregistrement FAQ : import annulé.');
        delete_transient(self::preview_key());
        do_action('litespeed_purge_all');
        self::redirect(array('csv_imported'=>(string)$applied));
    }

    // Only the FAQ content is exported, never the serialized option or Google connection settings.
    private static function export_record($item, $site_code) {
        $row = array(
            'Version export FAQ'=>self::EXPORT_VERSION,
            'Code du site'=>$site_code,
            'ID stable'=>strtoupper((string)$item['id']),
            'Priorité'=>$item['priority'] ?? '',
            'Catégorie'=>$item['category'] ?? '',
            'Catégorie EN'=>$item['category_label']['en'] ?? '',
            'Catégorie DE'=>$item['category_label']['de'] ?? '',
            'Usage / visibilité'=>$item['visibility'] ?? '',
            'Statut'=>$item['status'] ?? '',
            'Donnée dynamique ?'=>$item['dynamic'] ?? '',
            'Source principale'=>$item['source_url'] ?? '',
            'Mode FAQ'=>$item['response_mode'] ?? '',
            'Vérifié le'=>$item['verified'] ?? '',
            'Notes / garde-fou'=>$item['notes'] ?? '',
        );
        foreach (array('fr'=>'FR','en'=>'EN','de'=>'DE') as $language => $suffix) {
            $row['Question canonique ' . $suffix] = $item['question'][$language] ?? '';
            $row['Réponse courte ' . $suffix] = $item['answer'][$language] ?? '';
            $row['Variantes / formulations IA ' . $suffix] = implode(' | ', (array)($item['variants'][$language] ?? array()));
            $row['Lien de redirection ' . $suffix] = $item['public_url'][$language] ?? '';
            $row['Libellé du lien ' . $suffix] = $item['link_label'][$language] ?? '';
            $row['Texte bouton ' . $suffix] = $item['button_label'][$language] ?? '';
        }
        return $row;
    }

    private static function encode_export_cell($value) {
        $value = (string)$value;
        return preg_match('/^(?:[\x00-\x20]*[=+\-@]|[\x09\x0A\x0D]|\x27)/', $value) ? "'" . $value : $value;
    }

    private static function decode_export_cell($value) {
        $value = (string)$value;
        $tail = substr($value, 1);
        return substr($value, 0, 1) === "'" && self::encode_export_cell($tail) !== $tail ? $tail : $value;
    }

    public static function export_csv() {
        if (!current_user_can('manage_options')) wp_die('Accès refusé.');
        check_admin_referer('parcs_ht_faq_csv_export');
        $site_code = self::site_code();
        if ($site_code === '') self::error_redirect('Configurez d’abord le code FAQ de ce site.');
        $settings = self::raw_settings();
        $records = array();
        foreach ((array)($settings['items'] ?? array()) as $item) {
            if (is_array($item) && (string)($item['enabled'] ?? '') === '1' && self::belongs_to_site($item['id'] ?? '', $site_code)) $records[] = self::export_record($item, $site_code);
        }
        if (count($records) > self::MAX_ROWS) self::error_redirect('La FAQ contient plus de 2 000 fiches. Réduisez le périmètre avant l’export.');
        $output = fopen('php://temp', 'w+b');
        if (!$output) self::error_redirect('Impossible de générer le CSV.');
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, array_keys(self::export_record(array('id'=>''), $site_code)), ';', '"', '');
        foreach ($records as $record) fputcsv($output, array_map(array(__CLASS__, 'encode_export_cell'), $record), ';', '"', '');
        if (ftell($output) > self::MAX_BYTES) {
            fclose($output);
            self::error_redirect('L’export dépasse 5 Mo et ne peut pas être réimporté tel quel.');
        }
        rewind($output);
        nocache_headers();
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="faq-' . strtolower($site_code) . '-' . gmdate('Ymd-His') . '.csv"');
        fpassthru($output);
        fclose($output);
        exit;
    }

    private static function change_label($change) {
        $map = array('new'=>'Nouvelle','modified'=>'Modifiée','unchanged'=>'Identique','blocked'=>'Non publiable');
        return $map[$change] ?? $change;
    }

    public static function page() {
        if (!current_user_can('manage_options')) return;
        $settings = self::raw_settings();
        $display = Parcs_HT_FAQ::settings();
        $items = (array)($display['items'] ?? array());
        $preview = get_transient(self::preview_key());
        if (!is_array($preview)) $preview = array();
        $revisions = get_option(Parcs_HT_FAQ::REVISIONS_OPTION, array());
        if (!is_array($revisions)) $revisions = array();
        $error = self::notice();
        $site_code = self::site_code();
        $unexported = 0;
        foreach ($items as $item) if (is_array($item) && ((string)($item['enabled'] ?? '') !== '1' || !self::belongs_to_site($item['id'] ?? '', $site_code))) $unexported++;
        $enabled_count = 0;
        foreach ($items as $item) if (is_array($item) && (string)($item['enabled'] ?? '0') === '1') $enabled_count++;
        ?>
        <div class="wrap htp-faq-admin">
            <h1>FAQ</h1>
            <p class="description">Base FAQ globale du parc, indépendante des années et des saisons. Les mises à jour de contenu se font désormais par import CSV.</p>
            <?php if ($error !== '') : ?><div class="notice notice-error is-dismissible"><p><?php echo esc_html($error); ?></p></div><?php endif; ?>
            <?php if (isset($_GET['updated'])) : /* phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Message visuel uniquement. */ ?><div class="notice notice-success is-dismissible"><p>Les réglages FAQ ont été enregistrés.</p></div><?php endif; ?>
            <?php if (isset($_GET['csv_imported'])) : /* phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Message visuel uniquement. */ ?><div class="notice notice-success is-dismissible"><p><?php echo esc_html((int)$_GET['csv_imported']); ?> fiche(s) FAQ ont été appliquées. Les fiches absentes du CSV n’ont pas été supprimées.</p></div><?php endif; ?>
            <?php if (isset($_GET['restored'])) : /* phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Message visuel uniquement. */ ?><div class="notice notice-success is-dismissible"><p>La révision FAQ a été restaurée.</p></div><?php endif; ?>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:18px;align-items:start;">
                <section class="postbox" style="padding:18px;">
                    <h2 style="margin-top:0;">Affichage public</h2>
                    <p><strong><?php echo esc_html($enabled_count); ?></strong> fiche(s) publiable(s) actuellement disponibles.</p>
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <input type="hidden" name="action" value="parcs_ht_faq_save_settings">
                        <?php wp_nonce_field('parcs_ht_faq_save_settings'); ?>
                        <label><input type="checkbox" name="faq[enabled]" value="1" <?php checked((string)($settings['enabled'] ?? '0'), '1'); ?>> Activer la FAQ publique</label><br>
                        <label><input type="checkbox" name="faq[show_search]" value="1" <?php checked((string)($settings['show_search'] ?? '1'), '1'); ?>> Afficher la recherche</label><br>
                        <label><input type="checkbox" name="faq[show_categories]" value="1" <?php checked((string)($settings['show_categories'] ?? '1'), '1'); ?>> Afficher les filtres par catégorie</label>
                        <input type="hidden" name="faq[_complete]" value="1">
                        <p><button type="submit" class="button button-primary">Enregistrer l’affichage FAQ</button></p>
                    </form>
                </section>

                <section class="postbox" style="padding:18px;">
                    <h2 style="margin-top:0;">Import / export FAQ</h2>
                    <?php if ($site_code === '') : ?>
                    <p>Associez une seule fois la FAQ à ce site. Utilisez le préfixe situé avant le premier tiret des identifiants stables de votre onglet Google Sheets (par exemple MDS ou FDS). Vérifiez-le avant l’enregistrement.</p>
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <input type="hidden" name="action" value="parcs_ht_faq_csv_configure_site">
                        <?php wp_nonce_field('parcs_ht_faq_csv_configure_site'); ?>
                        <label><strong>Code FAQ du site</strong> <input type="text" name="site_code" maxlength="16" required></label>
                        <button type="submit" class="button button-primary">Associer à ce site</button>
                    </form>
                    <?php else : ?>
                    <p><strong>Code FAQ de ce site :</strong> <?php echo esc_html($site_code); ?></p>
                    <?php if (!self::has_site_items($site_code)) : ?>
                    <details><summary>Corriger le code avant le premier import</summary>
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <input type="hidden" name="action" value="parcs_ht_faq_csv_configure_site">
                        <?php wp_nonce_field('parcs_ht_faq_csv_configure_site'); ?>
                        <p><label>Nouveau code <input type="text" name="site_code" maxlength="16" required></label> <button type="submit" class="button">Enregistrer le code</button></p>
                    </form></details>
                    <?php endif; ?>
                    <?php if ($unexported > 0) : ?><p class="description"><?php echo esc_html((string)$unexported); ?> fiche(s) désactivée(s), héritée(s) ou hors de ce site ne seront pas exportées et resteront inchangées.</p><?php endif; ?>
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <input type="hidden" name="action" value="parcs_ht_faq_csv_export">
                        <?php wp_nonce_field('parcs_ht_faq_csv_export'); ?>
                        <p><button type="submit" class="button">Télécharger le CSV de la FAQ</button></p>
                    </form>
                    <p class="description">Le CSV contient les fiches publiables de ce site et leurs traductions, pas les réglages ni les identifiants de connexion. Conservez les ID stables lors de vos modifications.</p>
                    <p>Dans Google Sheets : ouvrez l’onglet du parc puis <strong>Fichier → Télécharger → Valeurs séparées par des virgules (.csv)</strong>. Importez ensuite ce fichier ici.</p>
                    <form method="post" enctype="multipart/form-data" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <input type="hidden" name="action" value="parcs_ht_faq_csv_preview">
                        <?php wp_nonce_field('parcs_ht_faq_csv_preview'); ?>
                        <p><label><strong>Fichier CSV</strong><br><input type="file" name="faq_csv" accept=".csv,text/csv" required></label></p>
                        <p><button type="submit" class="button button-primary">Analyser le CSV</button></p>
                    </form>
                    <p class="description">L’analyse ne modifie rien. Le fichier doit correspondre au site. Une validation distincte est requise et aucune fiche absente du CSV n’est supprimée.</p>
                    <?php endif; ?>
                </section>

                <section class="postbox" style="padding:18px;">
                    <h2 style="margin-top:0;">Shortcodes</h2>
                    <code>[parc_faq]</code><br><code>[parc_faq_fr]</code><br><code>[parc_faq_en]</code><br><code>[parc_faq_de]</code>
                    <p class="description">Exemple : <code>[parc_faq_fr categorie="billets"]</code>. Options : <code>recherche="0"</code>, <code>categories="0"</code>, <code>titre="0"</code>.</p>
                    <h3>Sécurité</h3>
                    <ul style="list-style:disc;padding-left:20px;"><li>Aucune suppression automatique.</li><li>Les lignes non validées ou non publiques sont bloquées.</li><li>Une révision est créée avant chaque import.</li><li>L’import n’écrit jamais dans les horaires, tarifs, saisons ou devis.</li></ul>
                </section>
            </div>

            <?php if (!empty($preview['rows'])) : ?>
                <section class="postbox" style="padding:18px;margin-top:18px;">
                    <h2 style="margin-top:0;">Aperçu CSV — aucune modification n’est encore appliquée</h2>
                    <p><strong>Fichier :</strong> <?php echo esc_html((string)($preview['source_name'] ?? '')); ?> · <strong>Parc :</strong> <?php echo esc_html((string)($preview['park_code'] ?? '')); ?></p>
                    <?php $counts = (array)($preview['counts'] ?? array()); ?>
                    <p><strong><?php echo esc_html((int)($counts['new'] ?? 0)); ?></strong> nouvelle(s) · <strong><?php echo esc_html((int)($counts['modified'] ?? 0)); ?></strong> modifiée(s) · <strong><?php echo esc_html((int)($counts['unchanged'] ?? 0)); ?></strong> identique(s) · <strong><?php echo esc_html((int)($counts['blocked'] ?? 0)); ?></strong> non publiable(s) · <strong><?php echo esc_html((int)($counts['invalid'] ?? 0)); ?></strong> invalide(s)</p>
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <input type="hidden" name="action" value="parcs_ht_faq_csv_apply">
                        <?php wp_nonce_field('parcs_ht_faq_csv_apply'); ?>
                        <div style="overflow:auto;"><table class="widefat striped"><thead><tr><th>Appliquer</th><th>ID</th><th>État</th><th>Catégorie</th><th>Question FR</th><th>Langues</th><th>Statut source</th></tr></thead><tbody>
                        <?php foreach ((array)$preview['rows'] as $preview_row) : $item = (array)($preview_row['item'] ?? array()); $publishable = !empty($preview_row['publishable']); $change = (string)($preview_row['change'] ?? ''); ?>
                            <tr><td><?php if ($publishable && $change !== 'unchanged') : ?><input type="checkbox" name="selected[]" value="<?php echo esc_attr((string)$preview_row['id']); ?>" checked><?php else : ?>—<?php endif; ?></td><td><code><?php echo esc_html((string)$preview_row['id']); ?></code></td><td><?php echo esc_html(self::change_label($change)); ?></td><td><?php echo esc_html((string)($item['category'] ?? '')); ?></td><td><?php echo esc_html((string)($item['question']['fr'] ?? '')); ?></td><td><?php echo !empty($item['question']['fr']) && !empty($item['answer']['fr']) ? 'FR ' : ''; ?><?php echo !empty($item['question']['en']) && !empty($item['answer']['en']) ? 'EN ' : ''; ?><?php echo !empty($item['question']['de']) && !empty($item['answer']['de']) ? 'DE' : ''; ?></td><td><?php echo esc_html((string)($item['status'] ?? '')); ?></td></tr>
                        <?php endforeach; ?>
                        </tbody></table></div>
                        <p><button type="submit" class="button button-primary">Appliquer les modifications cochées</button> <span class="description">Les lignes absentes du CSV restent inchangées.</span></p>
                    </form>
                </section>
            <?php endif; ?>

            <section class="postbox" style="padding:18px;margin-top:18px;">
                <h2 style="margin-top:0;">Fiches actuellement enregistrées</h2>
                <?php if (!$items) : ?><p>Aucune fiche n’a encore été importée.</p><?php else : ?>
                    <div style="overflow:auto;"><table class="widefat striped"><thead><tr><th>ID</th><th>Priorité</th><th>Catégorie</th><th>Question FR</th><th>FR</th><th>EN</th><th>DE</th><th>Publication</th><th>Vérifié le</th></tr></thead><tbody>
                    <?php foreach ($items as $item) : if (!is_array($item)) continue; ?>
                        <tr><td><code><?php echo esc_html((string)($item['id'] ?? '')); ?></code></td><td><?php echo esc_html((string)($item['priority'] ?? '')); ?></td><td><?php echo esc_html((string)($item['category'] ?? '')); ?></td><td><?php echo esc_html((string)($item['question']['fr'] ?? '')); ?></td><td><?php echo !empty($item['answer']['fr']) ? '✓' : '—'; ?></td><td><?php echo !empty($item['answer']['en']) ? '✓' : '—'; ?></td><td><?php echo !empty($item['answer']['de']) ? '✓' : '—'; ?></td><td><?php echo (string)($item['enabled'] ?? '0') === '1' ? 'Publiable' : 'Interne'; ?></td><td><?php echo esc_html((string)($item['verified'] ?? '')); ?></td></tr>
                    <?php endforeach; ?>
                    </tbody></table></div>
                <?php endif; ?>
            </section>

            <?php if ($revisions) : ?>
                <section class="postbox" style="padding:18px;margin-top:18px;">
                    <h2 style="margin-top:0;">Révisions de sécurité</h2>
                    <p class="description">Les 10 dernières sauvegardes automatiques de la base FAQ sont conservées.</p>
                    <table class="widefat striped"><thead><tr><th>Date</th><th>Motif</th><th>Fiches</th><th></th></tr></thead><tbody>
                    <?php foreach ($revisions as $revision) : if (!is_array($revision)) continue; ?>
                        <tr><td><?php echo esc_html(wp_date('d/m/Y H:i', (int)($revision['created_at'] ?? time()))); ?></td><td><?php echo esc_html((string)($revision['reason'] ?? '')); ?></td><td><?php echo esc_html(count((array)($revision['items'] ?? array()))); ?></td><td><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="parcs_ht_faq_restore_revision"><input type="hidden" name="revision_id" value="<?php echo esc_attr((string)($revision['id'] ?? '')); ?>"><?php wp_nonce_field('parcs_ht_faq_restore_revision'); ?><button type="submit" class="button" onclick="return confirm('Restaurer cette version de la FAQ ? Une sauvegarde de l’état actuel sera créée avant la restauration.');">Restaurer</button></form></td></tr>
                    <?php endforeach; ?>
                    </tbody></table>
                </section>
            <?php endif; ?>
        </div>
        <?php
    }
}
