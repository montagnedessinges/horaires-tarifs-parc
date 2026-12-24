=== Gestion du parc ===
Contributors: equipe-parcs
Requires at least: 6.0
Requires PHP: 7.4
Stable tag: 1.21.21

Gestion centralisée et multilingue des horaires, calendriers, tarifs, événements, devis groupes, FAQ et outils du parc.

== Description ==

Depuis la version 1.20.8, la vue d’ensemble contient une interface de sauvegarde/import/export : ZIP global de configuration (JSON réimportable + CSV d'audit par saison) et CSV saisonniers réimportables pour horaires, tarifs visiteurs et tarifs groupes. Une prévisualisation et une sauvegarde de sécurité précèdent chaque import. Le contenu personnalisé et les devis reçus ne sont pas inclus dans les fichiers d’export.


Cette extension gère plusieurs saisons de parc, les horaires habituels et exceptionnels, le calendrier public, les périodes et événements, les tarifs individuels et groupes, les devis, les guides pédagogiques, la FAQ globale et le Calendrier de l’Avent.

Les données saisonnières restent séparées. La bibliothèque de guides pédagogiques et la FAQ sont globales ; l’affichage des guides reste configurable par année. Les mises à jour sont conçues pour conserver les réglages et statistiques déjà enregistrés.

== Mise à jour manuelle ==

Téléversez le ZIP depuis Extensions > Ajouter une extension > Téléverser une extension. WordPress peut proposer de remplacer la version installée ; les réglages sont conservés dans la base de données.

Une sauvegarde du site et de la base de données reste recommandée avant toute mise à jour.

== Changelog ==

= 1.21.21 =
* Correctif de compatibilité CF7 du grand jeu FDS : vérifie le règlement sur le formulaire réellement soumis, après contrôle du mot mystère et de la période. Une case obligatoire non cochée reste bloquante ; les autres validations, l’antispam et les données sont inchangés.

= 1.21.20 =
* Charge les ressources Contact Form 7 sur la page du calendrier et initialise le formulaire du grand jeu après son insertion dynamique. Empêche les soumissions natives vers la page AJAX si CF7 n’est pas initialisé. Aucune donnée de participation modifiée.

= 1.21.19 =
* Import/export CSV de la FAQ par installation, avec validation distincte et protection contre les fichiers d’un autre site.

= 1.21.18 =
* Les sélecteurs annuels, les devis et leurs contrôles de date respectent la visibilité des modules et le retrait global.
* Purge du cache LiteSpeed lors des bascules programmées à minuit dans le fuseau du parc ; durée de cache limitée avant la prochaine bascule.
* Les anciens endpoints PDF restent disponibles pour les années publiques, mais ne redirigent plus vers des PDF statiques. Nettoyage ciblé des seuls fichiers de cache générés par l’extension ; aucune suppression des médias, devis CF7 ni données administratives.
* Vérification de l’absence du prototype MCP déjà retiré en 1.21.15. Aucun changement de Jetpack ou du module IA & Google.

= 1.21.15 =
* Horaires publics effectifs : les exceptions remplacent les horaires habituels aux dates concernées dans le calendrier textuel et les données Schema.org. Les périodes superposées suivent la règle journalière existante ; les exceptions hors saison ne sont plus projetées.
* Retrait du prototype de lecture MCP / Abilities, sans modifier Jetpack ni les fonctions IA & Google.

= 1.21.14 =
* Calendrier de l’Avent : liens partenaires Facebook, Instagram et site web présentés en boutons distincts, accessibles et adaptatifs ; uniquement les destinations renseignées. Aucun changement de données.

= 1.21.13 =
* La fonction expérimentale de lecture des années publiques est déclarée automatiquement sur WordPress compatible, sans modification de wp-config.php. Autorisation administrateur obligatoire ; aucun accès en écriture. Désactivation possible par PARCS_HT_ENABLE_AI_ABILITIES=false ou via les autorisations MCP Jetpack. Disponibilité dans le connecteur officiel non garantie.

= 1.21.12 =
* Clarifie les canaux de vente et les anciens/nouveaux prix dans le HTML accessible des tarifs, sans changer le rendu visuel prévu, les calculs, les liens ou les réglages.
* Complète les tests de non-régression des tarifs FR/EN/DE, cellules vides et promotions.

* Renforce le retrait des saisons dans les projections publiques, les données structurées et les anciens endpoints d’export, sans supprimer les données ni les moteurs PDF.
* Prototype facultatif WordPress Abilities API (WordPress 6.9+), inactif par défaut et limité à la lecture administrateur des années publiées. Aucun changement de l’interface et aucune écriture à distance.

= 1.21.11 =
* Rétablit les contenus personnalisables avant et après le formulaire Devis groupes, avec sauvegarde ciblée et conservation de CF7.
* Effectif minimum annuel facultatif, catégories existantes indépendantes, contrôle navigateur et serveur ; désactivé par défaut.
* Mode de traitement automatique ou manuel et bouton personnalisable ; les e-mails et PDF CF7 restent configurés dans CF7.
* Rétablit l’accès à Bons découverte depuis la navigation Groupes.

= 1.21.10 =
* Calendrier de l’Avent : réimports différentiels, médias préservés, effacement explicite de réponses et gagnants avec confirmation des modifications sensibles.
* Mises à jour : consultation publique sans clé en priorité, téléchargement public et suppression de l’ancienne clé WordPress depuis l’administration.

= 1.21.9 =
* Calendrier de l’Avent : descriptions, hashtags et comptes partenaires intégrés aux publications sociales ; logos et liens affichés sur les journées.
* Réimports CSV schéma 3 (150 colonnes) : champs absents/vides préservés, effacement explicite de textes avec [VIDER], option de remplacement des URL médias non vides, diff avant/après et relecture après sauvegarde.
* Aucun statut de publication modifié par import. Sauvegarde préalable et contrôle parc/campagne conservés.
* IMPORTANT : après installation, valider manuellement les règlements existants dans Campagne. Les textes non validés sont masqués, même dans une campagne active ; toute modification du règlement exige une nouvelle validation.

= 1.21.8 =
* Retire uniquement les boutons publics de téléchargement du planning et d’impression/PDF des tarifs.
* Conserve les fonctions PDF, les accès directs existants, les données et les styles. Aucun nouvel écran back-office.

= 1.21.7 =
* Calendrier de l’Avent : export complet de la campagne actuelle (partenaires, contenus, résultats, textes, traductions et libellés).
* Réimport CSV sécurisé par type de ligne : la fiche partenaire ne modifie plus les liens Facebook du parc ; une journée ne crée plus une fiche partenaire fictive.
* Analyse préalable détaillée et détection des doublons de noms de partenaires ; sauvegarde avant import.
* Les médias choisis dans WordPress et les statuts de publication sont conservés : leur gestion reste manuelle.

= 1.21.6 =
* Le calendrier public respecte les dates automatiques de publication et de retrait des saisons, avec la même règle que l’administration.

= 1.21.5 =
* Restores the complete source behavior of 1.21.1 as a higher-numbered rollback release so WordPress can offer the stable version after 1.21.4.


= 1.20.30 =
* Replaces the CSE referral copy with three clear routes: private visitors, CSE representatives and group outings.
* Makes the public tab label, headings, descriptions and button labels editable in the CSE administration; these settings are global and independent of tariff years.
* Adds styled calls to action, including a button that selects the existing Groupes tab when group rates are available.

= 1.20.29 =
* Adds a fourth public tariff tab, « CSE », beside Individuels, Tarifs réduits and Groupes.
* Shows the existing CSE referral content only inside the CSE tab; the visitor price tables and CSE tariff page remain separate.


= 1.20.28 =
* Places the CSE information block inside the public visitor tariff section, directly below its Tarifs heading.
* Keeps the notice independent from the year tabs and separate from the CSE tariff table.


= 1.20.23 =
* Clarifie le parcours CSE sur les pages Horaires & Tarifs et CSE : espace réservé aux responsables CSE / amicales ; les particuliers passent par leur CSE pour les billets préférentiels.
* Explique que les tarifs CSE s’affichent sur les mêmes billets PrestaShop après activation et connexion du compte professionnel, sans billetterie distincte.
* Propose un kit de communication (photos, vidéos, logos et textes) uniquement sur demande par e-mail, configuré par parc et par année, sans exposer Google Sheet ou dossiers Drive.
* Conserve les 3 tarifs manuels du tableau CSE, les liens de commande historiques et les optimisations mémoire.


= 1.20.22 =
* Rétablit le menu « Tarifs » en limitant le masquage CSS aux anciens raccourcis et non au hub « Tarifs ».
* Conserve le tarif public CSE manuel de 1.20.21 et le correctif mémoire de 1.20.19.


= 1.20.21 =
* Rétablit une troisième colonne « Tarif public » entièrement saisie à la main pour chaque billet CSE, indépendamment des tarifs visiteurs.
* Le tarif public est affiché sur la page CSE et barré uniquement lorsqu'il est supérieur au tarif CSE ; un prix vide affiche un tiret.
* Conserve l'adhésion CSE, les données des autres années, les tarifs visiteurs/groupes et le correctif mémoire PHP 1.20.19.


= 1.20.20 =
* Simplifie le module CSE : nom du billet et prix CSE saisis librement, sans sélection ni comparaison avec les tarifs visiteurs.
* Supprime la colonne de comparaison et son interrupteur dans l'administration et le tableau public. Les anciennes références restent sans effet et les autres fonctionnalités CSE sont conservées.
* Ajoute des tests du rendu public, de l'administration et de la sauvegarde réelle dans WordPress, sans modifier les tarifs visiteurs ou groupes.


= 1.20.19 =
* Enregistre uniquement la rubrique active dans les écrans dédiés des périodes et des tarifs visiteurs/groupes, sans modifier les données des autres écrans ni des autres saisons.
* Réduit les copies complètes inutiles des options WordPress et les recalculs des tarifs lors des sauvegardes ciblées.
* Préserve les sauvegardes, les devis, les préférences de mise à jour et le module CSE. Tests réels WordPress et PHP renforcés.


= 1.20.18 =
* Corrige l’accès aux grilles Tarifs visiteurs et CSE depuis le hub, et charge ses styles de cartes.

= 1.20.17 =
* Regroupe les accès aux tarifs visiteurs et CSE sous « Tarifs » sans mélanger leurs réglages ; conserve les anciennes routes.
* Réserve l’administration et les shortcodes CSE aux pages françaises, masque les variantes EN/DE de l’interface, préserve leurs données historiques et rend l’interrupteur CSE indépendant du calendrier général.
* Retire le raccourci CSE de « Groupes » et conserve le contexte d’année entre les écrans.


= 1.20.15 =
* Rétablit les règles d'accès aux devis groupes sur journées entièrement fermées : choix Oui/Non, plages d'exception, messages FR/EN/DE et blocage Contact Form 7 côté serveur.
* Corrige les identifiants de périodes après une suppression et renforce les contrôles sur les entrées de sauvegarde.
* Préserve intégralement le nouveau module CSE 1.20.14. Tests de sauvegarde admin-post ajoutés, en attente de validation sur WordPress réel avant déploiement.


= 1.20.14 =
* Nouveau module Tarifs CSE indépendant par année, désactivé par défaut, sans modifier les tarifs visiteurs ni groupes.
* Tableau avec Tarif CSE puis Tarif public barré, issu de la ligne de tarif individuel de la même année.
* Shortcodes FR/EN/DE, parcours connexion ou création de compte, commandes en ligne ou formulaire PDF et message de transition numérique.
* Renvoi optionnel depuis le panneau Groupes de la page Horaires et Tarifs ; configuration indépendante pour chaque parc.

= 1.20.13 =
* Correctif d’urgence : restauration du code stable de la 1.20.11 après une erreur critique lors d’enregistrements signalée en production sur la 1.20.12.
* Retire temporairement le nouveau contrôle Oui/Non des devis groupes et ses exceptions ; conserve la fermeture « Fermé », le calendrier et les prochaines ouvertures.
* Conserve les données WordPress et ne supprime aucune option enregistrée ; seule la fonctionnalité de devis groupes introduite par 1.20.12 est suspendue.


= 1.20.12 =
* Devis groupes : bouton Oui/Non pour les journées entièrement fermées et dates ou périodes d’exception qui inversent la règle.
* Date interdite : devis masqué, message personnalisable et validation de sécurité côté serveur.
* Une journée ouverte seulement l’après-midi reste autorisée ; réglages indépendants sur les deux parcs.


= 1.20.11 =
* Nouveau choix « Fermé » dans les exceptions, avec croix sur le calendrier mais sans mention de fermeture exceptionnelle.
* Prochaine ouverture avec jour, date, année et heure dans le détail des journées fermées, y compris à la saison suivante.
* Les anciennes fermetures exceptionnelles sont préservées.


= 1.20.7 =
* Simplifie les bons découverte : un seul jeu de textes en français, sans onglets de langues ni variantes affichées dans la liste des shortcodes.
* Préserve les anciens réglages et les éventuels anciens shortcodes de langues pour compatibilité, mais affiche toujours l'offre en français.


= 1.20.6 =
* Ajoute les bons découverte scolaires paramétrables par parc, avec vérification du code postal, liaison CF7 et shortcode.
* Les textes sont modifiables ; aucune attribution de bon n'est automatique.


= 1.20.5 =
* Corrige le bouton « Ajouter un pop-up » : les nouveaux blocs ne restent plus masqués par la classe réservée au modèle de formulaire.
* Ajoute un test de régression de la création et de la duplication des pop-ups dans l’administration.

= 1.20.4 =
* Ajoute dans chaque événement WordPress des réglages de couleur, visibilité et marqueur (automatique, étoile ou petit point), sans changer les dates ACF ni les pages du thème.
* Affiche les événements de plusieurs jours sous forme de petits points par défaut, avec choix manuel possible.
* Présente jusqu'à trois marqueurs différents par jour et un indicateur pour les événements supplémentaires, sans masquer leurs détails.
* Conserve la séparation entre le calendrier de Gestion du parc et les blocs d'événements déjà intégrés au thème.

= 1.20.3 =
* Lit directement les événements WordPress publiés (date_debut / date_fin), sans saisie manuelle redondante ni anciens déclencheurs de pop-up.

= 1.20.2 =
* Corrige la lecture des horaires groupes multi-années dans le HTML initial : une année publiée pour les groupes peut désormais être comprise sans attendre l’exécution JavaScript, même si cette année n’est pas encore publiée dans le calendrier visiteurs.
* Supprime la seconde implémentation concurrente du portail groupes : le shortcode groupes utilise désormais un seul renderer canonique, sans double logique 2026 / 2027.
* Rend chaque année publique du portail groupes accessible par une vraie URL de repli serveur tout en conservant le changement instantané par JavaScript pour le visiteur.
* Rend les tarifs groupes côté serveur pour l’année publique explicitement sélectionnée et conserve `Parcs_HT_Public_Visibility` comme source de décision des années réellement publiques.
* N’émet plus le faux texte « horaires non disponibles » dans le contenu textuel lorsque les horaires de l’année active existent réellement.
* Réduit le payload JavaScript propre au calendrier groupes à une liste blanche de champs publics et n’y expose jamais les libellés internes.
* Conserve l’apparence du calendrier, des tarifs et du portail groupes ; aucun nouveau stockage ni aucune double saisie n’est ajouté.
* Ajoute des tests 1.20.2 sur le rendu serveur, l’isolation calendrier visiteurs / horaires groupes, les tarifs par année et l’absence de fuite de libellés internes.

= 1.20.1 =
* Ajoute un rendu sémantique du calendrier directement dans le HTML initial afin que Google, les autres moteurs et les assistants IA puissent comprendre les données publiques sans dépendre de l’exécution JavaScript.
* Réutilise exclusivement les saisons, horaires, exceptions, événements, périodes et jours fériés déjà enregistrés dans Gestion du parc : aucune seconde saisie ni nouveau stockage n’est créé.
* Expose dans un accordéon public discret les horaires habituels, horaires exceptionnels, fermetures, événements et périodes réellement publiés, avec dates balisées en HTML sémantique.
* Conserve le calendrier visuel interactif existant et son moteur JavaScript inchangés ; la nouvelle couche sert de représentation serveur complémentaire et progressive.
* Ne transforme pas les périodes ni le calendrier multi-événements en faux schémas Event ; les données structurées horaires existantes restent gérées par le socle IA & Google et sa protection contre les doublons SEOPress PRO.
* Respecte FR / EN / DE sans reprendre automatiquement un titre français lorsqu’une traduction publique manque.
* Ajoute des contrats de régression statiques et d’exécution pour vérifier le HTML initial, l’absence de libellés internes et l’absence de contenu réservé aux robots.

= 1.20.0 =
* Refonte complète des pop-up : ils deviennent autonomes et ne dépendent plus des événements, périodes ou exceptions.
* Remplace le contenu texte/bouton du pop-up par un visuel FR / EN / DE sélectionné dans la médiathèque WordPress, avec lien facultatif et texte alternatif par langue.
* Ajoute les tailles Petit 480 px, Moyen 620 px, Grand 800 px et Personnalisé 320–1200 px ; les visuels restent entiers et responsives sans recadrage.
* Ajoute priorité, dates/heures d’affichage, brouillon/publié, activation, affichage unique ou réapparition après X heures, duplication et aperçu par langue.
* Utilise un moteur public unique via REST avec récupération non mise en cache, afin qu’un pop-up nouvellement activé ne dépende plus du HTML de page mis en cache.
* Étend la langue canonique de l’extension à qTranslate-XT, Polylang, WPML puis au locale WordPress ; le navigateur ne choisit jamais la langue du pop-up.
* Les anciens pop-up sont conservés comme brouillons désactivés à contrôler avant publication ; les anciens réglages Pop-up sont retirés visuellement des écrans Événements et Exceptions.

= 1.19.9 =
* Lit enfin les colonnes multilingues « Lien de redirection FR », « Weiterleitungslink DE » et « Redirect link EN » du CSV FAQ.
* Ajoute les colonnes facultatives « Texte bouton FR », « Button-Text DE » et « Button text EN » pour afficher volontairement un bouton cliquable sous une réponse.
* Le bouton utilise l’URL correspondant à la langue affichée ; une réponse directe sans libellé de bouton ne reçoit pas de bouton supplémentaire.
* Les liens d’action déjà gérés par la FAQ (horaires, tarifs et réponses dynamiques) adoptent le même rendu de bouton.
* Le style des boutons reste transparent et hérite des couleurs du thème.
* Aucun changement sur les saisons, horaires, tarifs, devis, guides ou formulaires de contact.

= 1.19.8 =
* Corrige le périmètre de la catégorie secondaire « Règles du parc » : elle est alimentée uniquement par le CSV normal de l’onglet du parc.
* Supprime l’import séparé « Connaissances singes - IA » ajouté en 1.19.7 ; cet onglet reste une base interne et n’est plus proposé dans WordPress.
* Conserve l’affichage discret « Règles du parc », la présence dans le HTML initial et la recherche interne.
* Les règles sont créées dans l’onglet Montagne des Singes ou Forêt des Singes avec la catégorie « Règles du parc », puis importées par le workflow CSV habituel.
* Aucun changement sur les saisons, horaires, tarifs, devis, guides ou formulaires de contact.

= 1.19.7 =
* Ajoute un affichage secondaire discret pour la catégorie « Règles du parc » : elle n’apparaît pas dans les filtres principaux de la FAQ et reste fermée par défaut.
* Les questions « Règles du parc » restent présentes dans le HTML initial, accessibles volontairement par le visiteur et trouvables via la recherche de la FAQ.
* Une recherche correspondant à une question secondaire ouvre automatiquement le bloc « Règles du parc » afin d’afficher le résultat.
* Les réponses secondaires peuvent afficher un lien « Source » lorsque la source officielle est une URL publique sûre.
* Ajoute dans Gestion du parc > FAQ un import CSV dédié à l’onglet « Connaissances singes - IA » ; les IDs SIN-COM-* validés et destinés à l’IA sont fusionnés dans le stockage FAQ existant sous « Règles du parc ».
* Ne crée aucune seconde base publique : les imports FAQ du parc et connaissances IA alimentent la même option globale, avec révision de sécurité et sans suppression automatique.
* Aucun changement sur les saisons, horaires, tarifs, devis, guides ou formulaires de contact.

= 1.19.6 =
* Ajoute sous les tarifs le même rendu coloré que les messages importants du devis en ligne.
* Les tarifs Individuels et Réduits peuvent recevoir plusieurs blocs d’information, chacun avec activation, ordre, contenu FR / EN / DE et couleur propre.
* Les blocs d’information Groupes existants gagnent eux aussi une couleur individuelle sans perte de contenu.
* La couleur de chaque bloc pilote à la fois le repère latéral et le fond légèrement teinté.
* Le devis en ligne reste inchangé ; aucun contenu n’est dupliqué entre Devis et Tarifs.

= 1.19.5 =
* Renforce le principe « FAQ d’abord, contact en dernier recours » dans le shortcode FAQ + Contact.
* Remplace le bouton générique « Nous écrire » par « Je n’ai pas trouvé ma réponse » avec des équivalents FR / EN / DE.
* Le formulaire Contact Form 7 reste masqué par défaut et ne s’affiche qu’après une action volontaire du visiteur.
* La FAQ reste la source principale : aucune réponse FAQ n’est dupliquée dans le formulaire.
* En cas de recherche sans résultat, le bloc de contact reste disponible mais le formulaire ne s’ouvre jamais automatiquement.
* Aucun changement sur les saisons, horaires, tarifs, devis, guides ou données FAQ.

= 1.19.4 =
* Transforme les guides pédagogiques en bibliothèque permanente commune à toutes les années, avec affichage configurable par année.
* Conserve les identifiants permanents et agrège les anciens identifiants saisonniers afin de préserver l’historique statistique.
* Maintient les statistiques par année ainsi que les vues 7 jours, 30 jours, saison et toutes saisons.
* Supprime l’enregistrement de l’ancien panneau Guides embarqué et les contournements qui pouvaient réafficher l’ancienne interface.
* Remplace les ponts Aperçu et Shortcodes par de vrais écrans dédiés et redirige les anciennes URL vers les écrans métier actuels.
* Aligne la couche de sauvegarde sécurisée sur le stockage v4 de la bibliothèque.

= 1.19.3 =
* Unifie les questions visiteurs et les règles de visite dans la FAQ importée par CSV : l’onglet du parc devient la source publique unique.
* Retire l’ancien accordéon « Règles de visite » ajouté automatiquement sous Horaires & Tarifs afin d’éviter une seconde source de vérité.
* Remplace dans IA & Google l’ancien bloc éditable de règles de visite par une information renvoyant vers Gestion du parc > FAQ.
* Ajoute un bouton « Nous écrire » après la FAQ ; le formulaire Contact Form 7 reste masqué jusqu’au clic et s’ouvre sur la même page.
* Lorsqu’une recherche FAQ ne trouve aucune réponse, le bloc de contact reste immédiatement disponible sous le message d’absence de résultat.
* Conserve Contact Form 7 comme seul moteur d’envoi d’e-mail et ne modifie ni les saisons, ni les horaires, ni les tarifs, ni les devis.

= 1.19.2 =
* Simplifie le rendu public de la FAQ : plus de faux en-tête de page ni de bloc de titre spécifique ; le titre et l’introduction utilisent du texte simple qui hérite du thème.
* Ajoute les shortcodes [parc_faq_contact], [parc_faq_contact_fr], [parc_faq_contact_en] et [parc_faq_contact_de].
* Ajoute dans Gestion du parc > FAQ les champs pour renseigner les shortcodes Contact Form 7 FR / EN / DE.
* Le formulaire reste envoyé par Contact Form 7 selon ses destinataires habituels ; l’extension ne crée pas de second système d’e-mail.
* Les réglages du formulaire FAQ sont stockés séparément dans parcs_ht_faq_contact et ne touchent jamais aux saisons, horaires, tarifs ou devis.

= 1.19.1 =
* Remplace le parcours Google Sheet / Apps Script de la FAQ par un import CSV simple dans Gestion du parc > FAQ.
* Le CSV est d’abord analysé sans écriture : l’extension vérifie le parc, les colonnes, les IDs et les statuts puis affiche les fiches nouvelles, modifiées, identiques, bloquées ou invalides.
* Conserve la validation humaine avant application, l’absence de suppression automatique et la création d’une révision de sécurité avant chaque import.
* Refuse un CSV contenant des IDs d’un autre parc ou des IDs dupliqués et limite les fichiers à 5 Mo / 2 000 lignes.
* Reconnaît directement les colonnes FR / EN / DE utilisées par la base FAQ actuelle, dont les intitulés allemands et anglais déjà présents dans le Google Sheet.
* Désactive les anciens endpoints d’administration Apps Script et retire le parcours Google de l’écran FAQ ; les shortcodes et le rendu public 1.19.0 restent inchangés.
* Le stockage FAQ reste indépendant de parcs_ht_settings : aucun import CSV FAQ ne peut modifier les horaires, tarifs, saisons ou devis.

= 1.19.0 =
* Ajoute un écran global FAQ indépendant des années et des saisons, avec stockage séparé, recherche, filtres et accordéons rendus côté serveur.
* Ajoute les shortcodes [parc_faq], [parc_faq_fr], [parc_faq_en] et [parc_faq_de].
* Ajoute l’aperçu avant import, la sélection manuelle, le blocage des lignes non validées/non publiques, l’absence de suppression automatique et les révisions de sécurité.
* Prévoit les champs FR / EN / DE, les synonymes de recherche, les liens officiels et trois modes de réponse pour les données dynamiques.

= 1.18.0 =
* Ajoute l’écran IA & Google, les données structurées du parc et une première base de connaissances officielle FR / EN / DE.
* Conserve les termes de recherche internes hors du HTML public et évite les doublons potentiels avec SEOPress PRO.

Pour l’historique détaillé des versions antérieures, consultez CHANGELOG.md dans le dépôt GitHub.
