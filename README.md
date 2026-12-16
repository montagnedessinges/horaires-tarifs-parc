# Horaires & Tarifs Parc

Extension WordPress commune pour La Montagne des Singes et La Forêt des Singes.

Le dépôt privé contient le code source canonique. Les releases publient un asset `horaires-tarifs-parc.zip` destiné au système natif de mise à jour WordPress.

Les données propres à chaque site restent stockées dans WordPress et ne sont jamais remplacées lors d’une mise à jour du code.

## Travailler avec ChatGPT

Pour reprendre le développement dans une nouvelle conversation, commencer par lire `CHATGPT-CONTEXT.md`. Ce fichier contient les règles de travail, la logique métier des horaires, les précautions de compatibilité entre les deux parcs et le processus de publication des mises à jour GitHub.

## Vérification locale

`composer install` puis `composer lint` pour la sécurité WordPress et la compatibilité PHP.
`pnpm install --frozen-lockfile --ignore-scripts` puis `pnpm test` pour les moteurs JavaScript et les régressions DOM.
`php tests/public-data-regressions.php` pour les protections des devis, colonnes masquées et saisons brouillon.
Le workflow complète ces commandes avec les contrats PHP, la génération PDF et les tests du paquet nettoyé sous PHP 7.4, 8.1, 8.2 et 8.3.

L’audit initial et le détail des correctifs 1.9.19 sont conservés dans `AUDIT-2026-08-31.md`.

## FAQ : import / export CSV

Dans **Gestion du parc → FAQ**, associer une seule fois cette installation au préfixe de ses identifiants stables (par exemple `MDS` ou `FDS`). Le code est stocké dans ce WordPress, jamais déduit du CSV, du domaine ou d’un ancien réglage Google. Un préfixe erroné reste modifiable tant qu’aucune fiche enregistrée ne l’utilise.

- **Télécharger le CSV de la FAQ** exporte les fiches publiables de ce site, avec leurs champs FR/EN/DE, pas les réglages ni les identifiants de connexion. Les fiches inactives, héritées ou d’un autre préfixe sont signalées comme non exportées et restent inchangées.
- Le CSV existant obtenu via **Fichier → Télécharger** dans Google Sheets reste accepté, y compris avec deux lignes de titre avant l'en-tête. Les anciens endpoints Google restent désactivés.
- **Analyser le CSV** ne modifie rien. Les identifiants stables et le code du site sont contrôlés, y compris à l’application. Une prévisualisation dont la base a changé ne peut plus être appliquée.
- **Appliquer les modifications cochées** crée une révision, ne supprime pas les fiches absentes et conserve l’ordre des fiches existantes lors d’un aller-retour du CSV WordPress. Garder les identifiants stables lors de l’édition.

La FAQ est désactivée par défaut. Shortcodes : `[parc_faq]`, `[parc_faq_fr]`, `[parc_faq_en]`, `[parc_faq_de]`. Test ciblé : `php tests/faq-csv-site-roundtrip.php`.
