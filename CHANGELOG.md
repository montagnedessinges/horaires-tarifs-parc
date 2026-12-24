## 1.21.21 — Compatibilité CF7 du grand jeu FDS

- Recontrôle l’acceptation du règlement uniquement pour le formulaire final actif FDS correspondant au shortcode configuré, avec autorisation signée et pendant la période de participation. Une case obligatoire non cochée reste bloquante ; aucune acceptation n’est fabriquée. Les autres formulaires et protections restent inchangés.
- Cause exacte du refus parasite non établie ; correctif de compatibilité ciblé.

## 1.21.20 — Formulaire du grand jeu de l’Avent

- Charge les scripts et styles CF7 sur la page du calendrier avant l’affichage dynamique du formulaire.
- Initialise chaque formulaire CF7 injecté par AJAX une seule fois, sans modifier le formulaire ou les données existantes. En cas d’échec, affiche un message et empêche une navigation vers une page blanche.

## 1.21.19 — Import et export CSV de la FAQ

- Configure une seule fois le code FAQ dans chaque installation WordPress. L’import refuse les fichiers d’un autre site sans imposer de noms de domaines ou de parcs.
- Ajoute l’export des fiches publiables en français, anglais et allemand. Les réglages de connexion, les fiches masquées et les identifiants de connexion ne sont pas exportés.
- Les CSV Google Sheets existants restent compatibles. L’analyse précède l’application ; les fiches absentes restent inchangées et les aperçus périmés sont refusés.
- Ne modifie ni les données publiées, ni les formulaires de contact/devis, ni les horaires et tarifs déjà enregistrés.

## 1.21.18 — Visibilité des saisons et retrait des exports publics statiques

- Les sélecteurs annuels utilisent les modules autorisés par la politique canonique ; tarifs et horaires groupes restent indépendants des horaires visiteurs. Un enregistrement partiel ne remet pas à zéro la date de retrait.
- Les états techniques de devis orphelins et les informations de calendrier d'une saison retirée ne sont plus exposés par le contrôle public de date.
- Les anciens endpoints PDF respectent le millésime public demandé et servent un document généré à la demande sans redirection vers uploads. Une migration limitée aux fichiers de cache identifiés par le nom exact du générateur retire les anciennes copies statiques, y compris les révisions d'une saison encore publiée qui pourraient contenir des informations désormais masquées. Les URL statiques ne constituent plus des liens pérennes ; les endpoints historiques restent disponibles. Les brochures, devis CF7 et exports administratifs restent intacts.
- Programme la prochaine bascule à minuit dans le fuseau du parc et purge le cache LiteSpeed lors des modifications de visibilité et à la bascule. Limite la durée de conservation des nouvelles entrées LiteSpeed jusqu'à la prochaine échéance. WP-Cron dépend du déclenchement effectif des tâches ; caches CDN/hébergeur et anciennes copies indexées restent à vérifier.
- Confirme l'absence du prototype MCP déjà retiré en 1.21.15, sans réintroduire de capacité ni modifier Jetpack, l'IA & Google ou la FAQ.
- Tests ajoutés aux contrats existants ; les contrôles de production et l'indexation restent à valider séparément. Aucune modification des données métier 2026/2027.

## 1.21.17 — Valeurs anglaises du préformulaire groupes

- Accepte les libellés de catégories du CF7 anglais lorsque le navigateur expose le libellé traduit comme valeur d’option, puis restaure la valeur canonique avant préremplissage, conditions et calcul côté serveur.
- Ajoute une vérification de contrat pour ce raccord multilingue. Les règles de minimum et de gratuité restent propres à l’année et aux catégories configurées.

## 1.21.16 — Éligibilité facultative des devis groupes

- Réutilise le sélecteur de date pour vérifier, en option annuelle, le type et les effectifs avant d’afficher et préremplir CF7. Les dates interdites restent prioritaires.
- Ajoute la distinction facultative entre groupes scolaires/extrascolaires et classiques, sans gratuité enfant pour ces derniers. Seuil de première gratuité configurable ; valeur 0 conserve le calcul historique.
- Sous le minimum configuré, le contrôle préalable masque le formulaire et indique le contact e-mail ; les groupes handicap restent exemptés si configurés. Contrôles serveur et navigateur.
- Options désactivées par défaut, données existantes conservées. Adaptation CF7 FR/EN requise avant activation sur FDS : voir `docs/DEVIS-GROUPES-FDS-2027-CF7.md`. Aucun formulaire de production modifié.

## 1.21.15 — Horaires publics et retrait du prototype MCP

- Projection publique des horaires habituels et exceptionnels via le moteur journalier existant : les dates exceptionnelles ne conservent plus d'horaire habituel concurrent. Les exceptions hors saison sont exclues. Les créneaux fractionnés et priorités sont conservés.
- Calendrier sémantique et Schema.org utilisent cette projection ; aucune modification des données enregistrées ou du design du calendrier interactif.
- Retrait du prototype MCP / Abilities et de ses tests dédiés. Les modules IA & Google, FAQ et les autres workflows restent en place.

## 1.21.14 — Boutons partenaires du calendrier de l’Avent

- Sépare les liens Facebook, Instagram et site web en boutons avec pictogrammes, zones tactiles de 44 px, espacement et retour à la ligne. Couleur de la campagne, libellé du site traduit, ouverture dans un nouvel onglet.
- Conserve les URL configurées et leur validation, sans inventer de destination manquante. Aucun changement aux campagnes, lots, résultats, dates, formulaires, imports ni requêtes AJAX.
- Ajoute des contrôles de contrat de rendu dans la CI existante.

## 1.21.13 — Découverte de la capacité IA en lecture seule

- Déclare le prototype existant sur WordPress compatible sans intervention dans wp-config.php, conformément au test autorisé le 9 décembre 2026. La constante explicite false interdit la déclaration et l’exécution. Les autorisations administrateur et Jetpack restent nécessaires ; aucun accès aux brouillons, aux réglages privés ou à l’écriture. Aucun changement de thème, de stockage, de moteur métier ou de rendu public.
- Tests de découverte par défaut, de désactivation et de permissions. La compatibilité avec le connecteur officiel reste à vérifier : ce client filtre les capacités tierces.

## 1.21.12 — Lisibilité sémantique et accessibilité des tarifs

- Associe chaque prix à son canal de vente dans le HTML initial, même lorsque les libellés visuels restent dans les en-têtes. Ajoute les séparations textuelles et distingue ancien tarif et tarif actuel pour les promotions.
- Préserve le moteur canonique, les années, les colonnes, l’ordre Sur place puis En ligne, les liens de billetterie, les cellules vides, les couleurs et les règles de visibilité. Aucun changement de stockage ni nouveau script.
- Étend les tests existants de rendu tarifaire FR/EN/DE ; contrôle du ZIP de recette par la CI existante. Voir `AUDIT-2026-12-09-SEO-GEO-2027.md`.

- Protège le calendrier sémantique, les horaires JSON-LD, le millésime public et les anciens endpoints PDF/impression contre le repli sur une saison retirée. Les moteurs PDF et les données enregistrées sont conservés ; la régénération ne produit pas de document pour un module non publié.
- Ajoute un prototype facultatif WordPress Abilities API, désactivé par défaut, lecture seule et réservé aux administrateurs : années publiques par module. Aucun nouveau formulaire, aucune fonction d’écriture, aucun stockage ni appel externe. Compatibilité avec le connecteur ChatGPT officiel non confirmée.
- Maintient les contrôles historiques de rendu et d’assets en isolant uniquement les ajouts d’accessibilité testés ; complète les tests des saisons et des autorisations sur WordPress réel.

## 1.21.11 — Restauration de l’éditeur Devis groupes et effectif facultatif

- Réexpose les titres, introductions, messages, liens rapides, blocs et accordéons dans l’écran Devis groupes. La sauvegarde ciblée remplace uniquement les champs de contenu, y compris les listes vidées volontairement, sans modifier les shortcodes CF7.
- Contrôle facultatif par saison et par catégorie réellement disponible dans CF7 : groupe standard et handicap. Inactif par défaut. Le seuil compte tous les participants, accompagnateurs inclus.
- Mode automatique : bloque le calcul et l’envoi sous le seuil. Mode manuel : demande sans montant autorisée si activée ; le libellé du bouton est personnalisable. Aucun changement automatique des e-mails ou PDF CF7.
- Rétablit la navigation vers Bons découverte sans changer la gestion de l’offre.
- Ajoute des contrats et tests de régression PHP et JavaScript.

## 1.21.10 — Synchronisation Avent et rétablissement des mises à jour publiques

- Intègre la synchronisation CSV Avent de la PR #137 : médias gérés uniquement dans WordPress, effacement explicite des champs facultatifs et gagnants, confirmation des changements de résultats, import identique sans écriture.
- Consulte les releases publiques sans jeton en priorité ; une ancienne clé invalide ne bloque plus la lecture ni les téléchargements publics. Conserve la compatibilité avec les dépôts privés.
- Rétablit la suppression de la clé enregistrée dans WordPress, avec contrôle des droits et nonce, sans toucher aux données du parc.
- ZIP officiel et fichier SHA-256 ; une installation manuelle peut être nécessaire depuis une version dont le vérificateur renvoie HTTP 401.

## 1.21.9 — Réimports Avent, partenaires sociaux et validation du règlement

- Utilise les descriptions, hashtags et comptes/liens partenaires pour les publications Facebook/Instagram et affiche logos et liens dans le calendrier, sans inventer de compte social.
- Conserve le schéma 3 et ses 150 colonnes UTF-8 séparées par `;`. Préserve les champs absents/vides, y compris les traductions ; autorise `[VIDER]` uniquement sur une liste de textes et liens.
- Remplace les URL médias non vides uniquement sur option explicite ; aucun effacement média ni modification des statuts de publication par CSV.
- Complète l’analyse par un diff avant/après et une relecture après écriture, avec sauvegarde préalable et refus des rapports périmés.
- **À faire après installation : valider manuellement les règlements existants dans Campagne.** Le règlement complet, son lien et son rappel quotidien restent masqués sans validation applicable, même pour une campagne active. Une modification des textes ou traductions exige une nouvelle validation. Les textes copiés dans des pages indépendantes restent à contrôler séparément.
- Tests MDS/FDS : réimports successifs, isolation 2026/2027, descriptions et hashtags sociaux, médias, statuts, rendu public et absence de brouillons dans le JavaScript ; tests du véritable handler et des sauvegardes sur WordPress.
- Installation via le ZIP `horaires-tarifs-parc.zip`, puis purge du cache et recette décrite dans `docs/calendrier-avent/REFERENTIEL-IMPORT.md`.

## 1.21.8 — Retrait ciblé des boutons publics d’export

- Retire uniquement les commandes publiques planning PDF, impression et PDF des tarifs.
- Conserve les méthodes appelées par les renderers partagés, les générateurs et les endpoints : les anciennes URL restent utilisables par décision utilisateur (#134).
- Aucun changement CSS/JS, calendrier, grilles, données ou ajout back-office.
- Ajoute une régression sur les appels par réflexion et une comparaison du HTML complet dans WordPress avec la base 1.21.7, hors commandes retirées.

## 1.21.6 — Bascule automatique du calendrier public

- Corrige la projection du calendrier qui pouvait remplacer la visibilité automatique par un ancien interrupteur manuel et conserver la saison précédente.
- Réutilise la règle centrale de publication, conserve les dates de retrait et ne modifie aucune donnée enregistrée.
- Ajoute 69 cas de régression pour les deux parcs, les dates limites, le cache de requête et les données publiques, testés sur PHP 7.4, 8.1, 8.2 et 8.3 et sur le paquet de production.

## 1.21.5 — Retour à la base stable 1.21.1

- Restaure le code source de la version 1.21.1, dernière version antérieure aux changements récents.
- La version 1.21.5 permet à WordPress de proposer ce retour arrière après les versions 1.21.2 à 1.21.4.

## 1.21.4 — Secours et diagnostic du shortcode public

- Protège l’affichage des shortcodes de l’extension contre les erreurs PHP non interceptées afin qu’une erreur d’affichage ne fasse plus tomber toute la page.
- Affiche un message temporaire dans la langue du shortcode et conserve pendant 48 heures le type, le message, le fichier et la ligne de l’erreur dans une notification réservée aux administrateurs WordPress.

## 1.21.3 — Rétablissement des exports publics (base 1.21.1)

- Rétablit sur les pages publiques le téléchargement du planning ainsi que l’impression et le téléchargement PDF des tarifs.
- Retire de l’aperçu d’administration les liens d’export ajoutés en 1.21.2.
- Rétablit le comportement des exports de la version 1.21.1 ; le numéro 1.21.3 permet à WordPress de proposer le retour depuis 1.21.2.

## 1.21.2 — Téléchargements et impressions réservés au back-office

- Retire des pages publiques le lien de téléchargement du planning ainsi que les actions d’impression et de téléchargement PDF des tarifs.
- Ajoute dans l’aperçu de l’administration les exports PDF du planning et des tarifs, ainsi que l’impression des tarifs pour la saison sélectionnée.
- Réserve les points d’accès d’export aux administrateurs et protège les liens avec un nonce.

## 1.21.1 — Textes de la page CSE modifiables et masquables

- Rend modifiables les textes visibles de la page CSE : titre, bandeau réservé, en-têtes du tableau, titres et descriptions des encadrés, libellé du contact, titres du kit et des informations pratiques.
- Ajoute des contrôles de visibilité pour le titre, le bandeau, l’introduction, chaque encadré, le contact, le kit et son bouton, et les informations pratiques. Le tableau et les boutons conservent leurs réglages de visibilité.
- Retire du bandeau de la page CSE la phrase destinée aux particuliers ; le bandeau indique désormais uniquement que l’espace est réservé aux responsables CSE et amicales du personnel.
- Les textes CSE restent réglés séparément pour chaque année et chaque installation WordPress. Les nouveaux champs reprennent les formulations actuelles par défaut ; aucun changement de données CSE ni des textes de l’onglet de renvoi « Horaires et tarifs ».

## 1.21.0 — Synchronisation facultative Google Business Profile (préparation)

- Ajoute un module Google Maps désactivé par défaut dans l’administration du parc.
- Reprend les données du calendrier déjà existant (périodes, jours fermés, exceptions, saisons) sans les dupliquer.
- Ajoute l’autorisation OAuth 2.0, la sélection de la fiche du parc, l’envoi des horaires via l’API Business Information et la fermeture saisonnière.
- Prévoit une vérification nocturne quotidienne décalée par installation, une synchronisation manuelle et des erreurs consultables dans WordPress.
- N’envoie aucune modification à Google avant connexion, sélection de la fiche et activation explicite.
- Tests : projection des horaires, ouvertures exceptionnelles et transitions 2026/2027.

## 1.20.30 — Parcours CSE et groupes clarifié

- Remplace le texte de comparaison ambigu par trois parcours distincts : particuliers, CSE/amicales et sorties de groupe.
- Ajoute un bouton stylé vers l’espace CSE et un bouton qui sélectionne l’onglet Groupes lorsqu’il est disponible.
- Rend le libellé de l’onglet, les titres, les textes et les libellés des boutons modifiables dans l’administration ; ces réglages sont globaux et indépendants des années de tarifs.

## 1.20.27 — Lien CSE rendu avec le tableau visiteurs

- Transmet le renvoi CSE au renderer partagé qui affiche les tarifs visiteurs, afin qu’il apparaisse bien avant le tableau.
- Conserve le rendu classique des trois onglets Individuels, Tarifs réduits et Groupes.
- Aucun réglage annuel ni tarif CSE n’est modifié.

## 1.20.26 — Retour à la grille classique, renvoi CSE séparé

- Rétablit les trois onglets classiques Individuels, Tarifs réduits et Groupes ; le module CSE n’ajoute plus d’onglet ni de contenu dans cette grille.
- Affiche le renvoi vers la page CSE dans un bloc autonome avant les tarifs visiteurs, à partir du lien activé et configuré dans une année.
- Le bloc reste disponible même si l’offre tarifaire CSE de l’année est désactivée ; les tarifs et leur publication restent gérés sur la page CSE.
- La logique d’enregistrement et le schéma des réglages ne sont pas modifiés.

## 1.20.25 — Onglet CSE indépendant de la publication annuelle

- Rend le lien CSE commun aux années de tarifs visiteurs : l’onglet peut s’afficher même si l’offre CSE annuelle n’est pas publiée.
- Utilise le lien CSE activé et configuré, en privilégiant l’année de la grille visiteurs puis en recherchant une configuration valide dans les autres années.
- Les tarifs affichés sur la page CSE restent publiés et gérés séparément par année.

## 1.20.24 — Onglet CSE dans les tarifs visiteurs

- Ajoute un onglet CSE au tableau « Horaires et tarifs » lorsque le renvoi CSE est activé et configuré pour l’année.
- Explique la différence : le tarif groupe, plus bas, concerne une visite collective au même moment ; le tarif CSE concerne des billets achetés par un CSE ou une amicale et revendus aux bénéficiaires pour des visites séparées.
- Oriente les particuliers vers leur CSE et les représentants vers les tarifs et modalités d’achat CSE.
- Le bloc CSE ne s’affiche plus sous l’onglet « Groupes » ; les réglages par année et par parc sont conservés.

## 1.20.23 — Parcours CSE et kit de communication sur demande

- Sur les pages de tarifs visiteurs, le renvoi CSE distingue clairement les responsables CSE/amicales des particuliers ; les particuliers passent par le CSE de leur employeur pour obtenir les billets préférentiels.
- Sur la page CSE, le parcours explique qu'il n'existe pas de catalogue de billets distinct : après création de compte et activation du statut CSE, les prix changent automatiquement sur les billets habituels de PrestaShop à la connexion.
- Ajout d'un kit de communication **sur demande**, sans accès public au Google Sheet interne ni aux dossiers Drive. Activation configurable par année, contact e-mail distinct facultatif avec repli vers l'e-mail d'activation, texte et bouton personnalisables ; aucun envoi automatique.
- Texte par défaut du message complémentaire et libellés d'administration actualisés. Les textes historiques enregistrés dans WordPress ne sont pas écrasés.
- Préserve les trois colonnes manuelles CSE (nom de billet / prix CSE / prix public), les anciennes options de commande, toutes les années et le correctif mémoire 1.20.19.
- Tests du rendu CSE, du parcours de renvoi, de la demande par e-mail et de la sauvegarde isolée dans WordPress.

## 1.20.22 — Sous-menu « Tarifs » de nouveau visible

- Corrige le sélecteur CSS d'administration `page=parcs-ht-tariffs` qui masquait aussi `page=parcs-ht-tariffs-home`.
- Les anciennes routes « Tarifs visiteurs » et « Tarifs CSE » restent enregistrées et accessibles depuis le hub ; seuls leurs raccourcis dans le menu sont masqués.
- Les trois colonnes CSE manuelles (Billet, Tarif CSE, Tarif public), les autres modules, les données et le correctif mémoire sont inchangés.
- Ajoute un test exécutant l'enregistrement et le classement des sous-menus et vérifiant le CSS.

## 1.20.21 — CSE : billet, tarif CSE et tarif public saisis manuellement

- Corrige la suppression excessive de la comparaison dans la version 1.20.20.
- L'administration CSE comporte trois champs indépendants par ligne : nom du billet, tarif CSE et tarif public, tous saisis manuellement.
- Le tableau public montre les trois colonnes. Un tarif public saisi apparaît barré uniquement s'il est supérieur au tarif CSE ; un tarif public absent affiche « — ».
- Aucun sélecteur de billet visiteurs ni liaison automatique aux grilles visiteurs. Les champs historiques `public_row_id` restent ignorés.
- La sauvegarde CSE conserve son option séparée, ses années, l'adhésion, les boutons et toutes les améliorations mémoire de 1.20.19.
- Tests réels WordPress/MySQL et contrats CSE ajoutés pour empêcher toute nouvelle suppression accidentelle de la colonne.

## 1.20.20 — Tarifs CSE manuels, sans comparaison visiteurs

- L'écran de configuration CSE permet de saisir librement le nom du billet et son prix CSE, sans rattachement à une ligne tarifaire visiteurs.
- Retire la sélection du tarif public, le réglage d'affichage comparatif et la troisième colonne du tableau CSE.
- Conserve les données CSE existantes (libellés, tarifs, liens d'adhésion et commande, années, options des deux parcs), les données historiques de comparaison sont simplement ignorées par le rendu et supprimées à la prochaine sauvegarde des lignes concernées.
- Aucun changement des tarifs visiteurs/groupes, du parcours de demande d'adhésion, ni du correctif mémoire 1.20.19.
- Contrôles de régression CSE et test d'enregistrement WordPress complétés.

## 1.20.19 — sauvegardes ciblées, charge PHP réduite

- Les formulaires dédiés Périodes, Tarifs visiteurs et Tarifs groupes n'écrivent que les sous-rubriques concernées ; les autres saisons, les devis et le module CSE restent inchangés.
- Les filtres des tarifs ne recalculent plus les grilles lors des sauvegardes d'horaires/périodes.
- Les historiques complets ne dupliquent plus dix fois la configuration dans une même journée, et les tests de vérification lourds sont évités pour les sauvegardes ciblées.
- Les sauvegardes globales/import/export et le système de restauration existants restent disponibles.
- Les options WordPress historiques restent en place : une répartition physique en plusieurs options pourra nécessiter une migration distincte si les mesures PHP montrent un besoin supplémentaire.
- La cause exacte des dépassements mémoire sur le site Forêt des Singes reste à confirmer avec les journaux PHP et le pic mesuré en préproduction.

## 1.20.18

- Corrige l’accès aux réglages Tarifs visiteurs et CSE en conservant leurs routes enregistrées dans WordPress tout en masquant leurs raccourcis du menu.
- Charge les styles des cartes sur le nouvel écran « Tarifs ».
- Ajoute un test de non-régression sur les accès et l’affichage du hub.

## 1.20.17

- Regroupe les accès aux tarifs visiteurs et CSE sous « Tarifs » sans mélanger leurs réglages ; conserve les anciennes routes et actions.
- Réserve l’administration et le rendu CSE aux pages françaises. Les alias `_fr`, `_en` et `_de` restent enregistrés pour compatibilité, mais n’apparaissent plus dans le catalogue des shortcodes.
- Simplifie l’écran CSE en français uniquement, préserve les champs EN/DE historiques et rend son interrupteur annuel indépendant du calendrier général.
- Retire le raccourci CSE de « Groupes », ajoute les retours vers « Tarifs » et conserve l’année sélectionnée.
- Ajoute des contrats de non-régression sur la navigation, les alias historiques et la conservation des traductions.

## 1.20.16

- Corrige une divergence entre le calendrier et les tarifs visiteurs/groupes : les sélecteurs historiques délèguent à la politique centrale `Parcs_HT_Public_Visibility`.
- Les tarifs groupes, les horaires groupes et leurs onglets publics respectent les dates de bascule d’apparition et de retrait, même lorsque les interrupteurs manuels sont renseignés.
- Conserve le choix explicite d’année dans les onglets et sélectionne la saison commercialement la plus récente parmi les années effectivement visibles.
- Ajoute une non-régression aux dates veille / jour de bascule / lendemain pour les tarifs visiteurs, tarifs groupes, horaires groupes et sélection du shortcode.

## 1.20.15 — Retour contrôlé du blocage des devis sur jours fermés (sur base CSE 1.20.14)

- Réintègre le réglage global Oui/Non pour les devis groupes sur **journées totalement fermées**, avec exceptions de dates et périodes inversant la règle.
- Une journée ouverte seulement l'après-midi continue d'accepter des demandes de devis ; une année sans grille tarifaire reste non chiffrable.
- Affiche un message configurable FR/EN/DE, masque le formulaire sur date interdite et valide à nouveau la date côté serveur dans Contact Form 7.
- Renforce les sauvegardes avec contrôle de type du champ radio ; les plages invalides sont ignorées.
- Corrige les collisions d'index de périodes après suppression/réajout et ajoute tests DOM dédiés.
- Ajoute des tests PHP des **deux chemins d'enregistrement admin-post** (en complément des tests métier et CF7 déjà créés en 1.20.12). Les tests PHP isolés ne remplacent pas le contrôle d'enregistrement en environnement WordPress réel.
- Aucune suppression d'options, aucun changement des tarifs ni des fonctions CSE 1.20.14. Les règles restent propres à chaque installation WordPress.
- Point de vigilance : l'erreur critique de la 1.20.12 n'a pas de trace PHP fournie ; **sa cause précise n'est pas confirmée**. Validation en préproduction nécessaire avant installation sur les parcs.

## 1.20.14 — Module de billetterie et tarifs CSE

- Nouvel écran **Gestion du parc → Tarifs CSE**, accessible également depuis la rubrique Groupes, avec réglages annuels propres à chaque installation WordPress.
- Tableau public : **Billet → Tarif CSE → Tarif public** (ce dernier barré uniquement lorsque la comparaison montre réellement un avantage). Les prix publics sont récupérés par identité stable depuis les tarifs individuels de la même année, sur le canal « sur place » ; aucune valeur future n’est inventée.
- Shortcodes `[parc_tarifs_cse]` (alias `[parcs_tarifs_cse]`) et `[parc_lien_cse]`, y compris versions `_fr`, `_en` et `_de`.
- Parcours de connexion/création de compte, e-mail d’activation CSE, boutons distincts pour la billetterie et le bon de commande PDF, message modifiable de transition vers la dématérialisation (billets PDF ou codes pour billets personnalisés).
- Activation de la publication année par année, masquage du tableau, de la colonne publique, des boutons, du message et du renvoi CSE dans l’onglet Groupes de la page Horaires et Tarifs.
- Module isolé des grilles visiteurs et groupes ; ajout des réglages CSE aux exports/imports d’archive globale. Aucun tarif CSE ni URL de commande propre à un parc n’est prérempli automatiquement.
- Tests CSE de non-régression intégrés au workflow PHP 7.4/8.1/8.2/8.3.

## 1.20.13 — Correctif urgent : rétablissement des enregistrements

- À la suite d’un signalement d’erreur critique de WordPress lors des enregistrements en version 1.20.12, restaure exactement le code applicatif des composants devis groupes de **1.20.11** (administration PHP, formulaire, sélecteur public et styles).
- Suspend l’option Oui/Non sur jours fermés, les exceptions de devis et leurs scripts tant que leur compatibilité avec l’enregistrement en production n’est pas vérifiée.
- Conserve les fonctions « Fermé » et prochaine ouverture du calendrier introduites en 1.20.11.
- Les réglages des parcs et les devis enregistrés restent en base ; aucune migration ni purge des données n’est effectuée.
- Aucun diagnostic certain de la cause de l’erreur critique ne peut être posé sans journal d’erreur PHP/WordPress du site. Il faudra reproduire le scénario d’enregistrement en environnement WordPress avant de republier cette fonctionnalité.

## 1.20.12 — Devis groupes autorisés ou interdits pendant les jours fermés

- Nouveau réglage **Gestion du parc → Devis groupes → Accès au devis** : « Autoriser la création de devis groupes pour les journées entièrement fermées au public ? » Oui/Non.
- Les **exceptions** (journée ou plage inclusive) inversent uniquement cette règle sur les journées complètement fermées : Oui → refus sur l’exception ; Non → autorisation sur l’exception.
- Les journées ouvertes au public, y compris seulement l’après-midi, permettent toujours la préparation d’un devis groupe pour un éventuel accueil le matin.
- Le visiteur choisit sa date ; une date non autorisée masque intégralement le formulaire et affiche un message modifiable en FR/EN/DE. Aucun PDF/devis ne peut être généré : vérification redondante dans Contact Form 7 côté serveur.
- Conservation de l’activation annuelle des devis et du contrôle des grilles tarifaires par année : une exception n’autorise jamais un devis si les tarifs de l’année ne sont pas disponibles.
- Les réglages sont **globaux par installation WordPress** mais indépendants entre La Montagne des Singes et La Forêt des Singes. Ils n’introduisent aucun calendrier parallèle et ne modifient pas les fermetures ou les tarifs existants.
- Compatibilité : la règle par défaut est « Oui » pour conserver le comportement des sites déjà installés. Les exceptions existantes, historiques de devis et autres saisons ne sont pas modifiés.
- Tests automatisés PHP et JavaScript pour les modes Oui et Non, les extrémités de période, les dates invalides, une ouverture l’après-midi, la suppression des exceptions et le blocage serveur.

## 1.20.11 — Fermeture ordinaire et prochaine ouverture dans le calendrier

- Ajoute le troisième choix « Fermé » à l’administration des exceptions, à côté d’« Horaires exceptionnels » et « Fermeture exceptionnelle », sans introduire de nouveau type métier : les dates restent entièrement fermées et la croix du calendrier est conservée.
- Enregistre le sous-type d’affichage `closure_display=plain` pour les nouvelles fermetures ordinaires ; les exceptions existantes restent des fermetures exceptionnelles et les données des deux parcs sont conservées.
- Affiche « Fermé » dans le statut public, le détail du calendrier et les textes accessibles, sans utiliser le libellé « Fermeture exceptionnelle » pour ce nouveau choix. La légende des croix et la rubrique sémantique prennent un intitulé neutre.
- Affiche la **prochaine ouverture effective**, avec jour de semaine, date, année et horaire, lorsqu’un visiteur sélectionne une journée fermée du calendrier, y compris quand elle appartient à l’année suivante (si la saison suivante est publiée).
- Complète l’affichage du prochain jour d’ouverture avec l’année dans le moteur des statuts (FR/EN/DE) et préserve les anciennes fermetures.
- Ajoute des tests de régression JS pour les deux types de fermeture, la croix, le calendrier et le passage de 2026 à 2027. Aucun tarif ni réglage spécifique aux parcs n’est modifié.
- Ne traite **pas** le chantier distinct du contrôle des dates autorisées dans les devis groupes : il reste planifié.

## 1.20.10 — Fermetures exceptionnelles dans les statuts publics

- Affiche clairement la fermeture exceptionnelle du jour sur l'accueil et au-dessus du calendrier, sans modifier les shortcodes HTML ni le calendrier lui-même.
- Distingue la prochaine ouverture prévue du statut actuel ; le contexte public éventuel reste visible sur la page Horaires & Tarifs.
- Les horaires exceptionnels ouverts sont présentés comme des horaires ordinaires dans le bloc Aujourd'hui ; aucun changement des calculs de planning, du thème ou des données WordPress.
- Traductions FR/EN/DE.

## 1.20.9 — Correctif de vérification des mises à jour

- Répare le bouton « Vérifier maintenant » de la Vue d’ensemble : l’action WordPress appelée par le lien est désormais enregistrée, avec vérification du nonce et des droits administrateur.
- Après la vérification, retour à la Vue d’ensemble et message de confirmation, sans page inaccessible ni changement dans les réglages des saisons, horaires ou tarifs.
- Renforce la connexion à **Extensions installées** et **Tableau de bord → Mises à jour** : les nouvelles releases officielles GitHub sont intégrées à la liste standard de WordPress lors des vérifications natives, avec leur vrai ZIP, sans manipuler les autres extensions.
- Conserve le contrôle SHA-256 du ZIP et le paramétrage des mises à jour automatiques ; ajoute des tests de synchronisation WordPress.

## 1.20.8 — Sauvegardes et import/export par saison

- Ajout du panneau « Import / export et sauvegarde » sur la vue d’ensemble.
- Export ZIP global (JSON fidèle des options de configuration autorisées et CSV lisibles pour chaque année), limité au même site à la restauration.
- Export/import CSV de données structurées pour horaires, tarifs visiteurs et tarifs groupes avec préservation des identifiants, colonnes et traductions.
- Aperçu avant import, contrôle du parc et de l'année, révision de sécurité et prévention d’écrasement si les données ont changé pendant l’aperçu.
- Aucune modification automatique des autres saisons lors d'un import CSV ; les données individuelles de devis, statistiques, journaux et secrets ne sont pas exportées.
- Horaires habituels : aucun jour coché signifie tous les jours ; les sept jours apparaissent cochés après sauvegarde ou import CSV. Les jours invalides sont refusés avec une erreur.
- Deux champs indépendants pour les dernières entrées des créneaux 1 et 2 ; préservation des anciens délais et propagation du même réglage dans les exports CSV.
- CSV horaires : deux colonnes facultatives supplémentaires, compatibilité des anciens fichiers, aperçu explicite des jours et heures avant import et validation à deux étapes.

## 1.20.7

- Simplifie la rubrique Bons découverte : seuls les textes français sont modifiables et affichés. Retire les sections de langue de l’administration du module.
- Affiche uniquement le shortcode principal dans le registre ; conserve les anciens shortcodes avec suffixe comme alias techniques afin de ne pas casser les contenus existants.
- Préserve les réglages déjà enregistrés et les fonctions actuelles des autres modules, sans ajout d’un message public sur la disponibilité linguistique.

## 1.20.6

- Ajoute dans Gestion du parc → Groupes une rubrique « Bons découverte » distincte des devis et des guides pédagogiques, désactivée par défaut et configurable indépendamment sur chaque site.
- Ajoute le shortcode `[parc_bon_decouverte]` et ses variantes FR/EN/DE, avec contrôle de code postal avant dévoilement d’un formulaire Contact Form 7 existant.
- Permet de modifier les départements éligibles (liste vide par défaut), les libellés, messages, traductions, date de fin facultative et shortcode CF7 depuis WordPress.
- Revérifie les codes postaux lors de la soumission CF7 et bloque également les envois d’un formulaire cible mal configuré. Aucun bon ni PDF n’est envoyé automatiquement : vérification et attribution manuelles.
- Ajoute une documentation du formulaire et un test de non-régression, sans modifier les systèmes de devis/réservations des deux parcs.

## 1.20.5

- Corrige la création des pop-ups autonomes : retirer `is-template` sur la nouvelle carte empêche son masquage par le CSS de l’administration.
- Ajoute un test de non-régression de la création et de la duplication des cartes dans le navigateur simulé, sans modifier le stockage existant.

## 1.20.4

- Réglages de présentation par événement WordPress : visibilité calendrier, couleur du marqueur et étoile/point/automatique dans une metabox du type de publication configuré.
- Étoile par défaut pour un événement d'une journée, points pour un événement de plusieurs jours ; overrides possibles par article.
- Jusqu'à trois marqueurs de couleurs différentes sur une date, indicateur +N au-delà ; liste détaillée toujours complète.
- Événements masqués absents du calendrier et de la projection sémantique, mais toujours publiés dans WordPress et visibles dans les widgets propres au thème.
- Audit du thème Montagne des Singes et non-régression sur le contrat de données ACF, sans modification du thème.

## 1.20.3

- Lit les événements WordPress publiés depuis le type `evenement` (source configurable par site) : titre, dates ACF brutes `date_debut` / `date_fin` et permalien uniquement.
- Réutilise le calendrier interactif, le HTML serveur et le planning PDF, sans recopier les événements dans les saisons ni importer les articles et blocs ACF.
- Retire la saisie manuelle des événements, leur import CSV et leur affichage ; conserve leurs données historiques, les périodes repères et les règles de visibilité des années visiteurs/groupes ; gère les événements sur plusieurs années, les dates invalides et la fin facultative.
- Supprime les déclencheurs et contrôles historiques de pop-up liés aux événements et exceptions, ainsi que leur migration. Les pop-up autonomes déjà enregistrés sont conservés ; les alertes du calendrier de l’Avent restent indépendantes.
- Invalide le cache des exports et LiteSpeed après modification d’un événement ou de ses dates.
- Ajoute des tests bloquants sur les sources et le paquet nettoyé.

## 1.20.1

- Rend le calendrier public compréhensible directement dans le HTML initial afin d’améliorer son exploration et son indexation par Google, les autres moteurs de recherche et les assistants IA sans dépendre exclusivement du JavaScript.
- Ajoute un renderer serveur `Parcs_HT_Calendar_Semantic` qui lit exclusivement les saisons canoniques existantes : aucun nouveau stockage, aucune seconde saisie et aucune modification du moteur interactif du calendrier.
- Expose dans un accordéon public discret les dates de saison, horaires habituels, horaires exceptionnels, fermetures, événements, périodes repères et jours fériés réellement publiés, avec balises HTML `<time datetime>`.
- Préserve les libellés internes : un `internal_label` n’est jamais utilisé comme repli public ; une traduction d’événement ou de période absente utilise uniquement un type générique localisé au lieu de recopier automatiquement le français.
- Ne génère aucun faux JSON-LD `Event` sur la page calendrier multi-événements et conserve le socle 1.18.0 pour `OpeningHoursSpecification`, `specialOpeningHoursSpecification` et la protection contre les doublons avec SEOPress PRO.
- Ajoute des contrats de régression statiques et d’exécution pour vérifier le HTML serveur, FR / EN / DE, l’absence de contenu réservé aux robots, l’absence de stockage propre et la non-exposition des libellés internes.
- Documente le cadrage, les sources officielles Google / Schema.org / OpenAI, le point de restauration 1.20.0 et les contrôles post-déploiement dans `UPDATE-1.20.1.md`.

## 1.20.0

- Refonte complète du module Pop-up autour d’un stockage autonome, sans dépendance publique aux événements, périodes ou exceptions.
- Remplace les anciens titres, messages et boutons de pop-up par un visuel indépendant FR / EN / DE, choisi dans la médiathèque WordPress, avec lien facultatif et texte alternatif par langue.
- Ajoute les tailles 480, 620 et 800 px ainsi qu’une largeur personnalisée de 320 à 1200 px ; le rendu public conserve toujours l’image entière avec un comportement responsive sans recadrage.
- Ajoute activation, brouillon/publié, dates et heures, priorité, affichage unique ou réapparition après X heures, duplication et prévisualisation par langue.
- Le nouveau moteur public interroge une route REST sans cache et charge son client léger sur les pages publiques afin qu’une activation ultérieure reste indépendante du cache HTML.
- La langue du pop-up suit la langue canonique de la page : qTranslate-XT, Polylang, WPML puis locale WordPress. Aucune détection via la langue du navigateur n’est utilisée.
- Un visuel absent dans la langue courante empêche l’affichage du pop-up dans cette langue au lieu de revenir automatiquement au français.
- Les anciens pop-up sont migrés en brouillons désactivés pour contrôle manuel ; les anciens contrôles Pop-up des écrans Périodes/Événements/Exceptions ne sont plus proposés à l’administrateur.
- Ajoute un contrat de régression 1.20.0 exécuté sur les sources et sur le paquet de production.

## 1.19.9

- Corrige l’import FAQ pour lire réellement les colonnes multilingues de redirection FR / DE / EN déjà présentes dans le Google Sheet.
- Ajoute trois colonnes facultatives de libellé de bouton : `Texte bouton FR`, `Button-Text DE` et `Button text EN`.
- Affiche un bouton cliquable uniquement lorsqu’un libellé explicite est fourni sur une réponse directe ; les comportements dynamiques existants restent compatibles.
- Sélectionne automatiquement l’URL correspondant à la langue affichée, avec repli sécurisé pour les anciennes fiches.
- Transforme les liens d’action FAQ existants en boutons sobres qui héritent des couleurs du thème.
- Ne modifie ni les saisons, ni les horaires, ni les tarifs, ni les devis, ni les guides, ni Contact Form 7.

## 1.19.8

- Corrige la 1.19.7 pour limiter la catégorie secondaire « Règles du parc » aux règles de visite provenant du CSV normal du parc.
- Supprime le formulaire et le code d’import dédiés à l’onglet « Connaissances singes - IA ».
- Conserve l’accordéon secondaire discret, le rendu dans le HTML initial, la recherche interne et l’ouverture automatique lorsqu’une règle correspond à la recherche.
- L’onglet « Connaissances singes - IA » reste une base interne et n’est pas une source d’import WordPress.
- Ne modifie ni les saisons, ni les horaires, ni les tarifs, ni les devis, ni les guides, ni le fonctionnement Contact Form 7.

## 1.19.7

- Ajoute un affichage secondaire discret pour la catégorie « Règles du parc » : elle n’apparaît pas dans les filtres principaux et reste fermée par défaut.
- Conserve les questions secondaires dans le HTML initial et dans la recherche interne ; une recherche correspondante ouvre automatiquement le bloc.
- Affiche un lien « Source » pour les réponses secondaires lorsqu’une URL publique sûre est disponible.
- Ajoute un import CSV dédié à l’onglet « Connaissances singes - IA » et fusionne les IDs `SIN-COM-*` validés dans le stockage FAQ existant.
- Conserve une seule source publique dans WordPress : aucun second stockage FAQ n’est créé et aucune ligne absente du CSV n’est supprimée automatiquement.
- Ne modifie ni les saisons, ni les horaires, ni les tarifs, ni les devis, ni les guides, ni le fonctionnement Contact Form 7.

## 1.19.6

- Réutilise sous les tarifs le rendu « message important » du devis en ligne : repère coloré à gauche et fond légèrement teinté à partir de la même couleur.
- Ajoute des blocs d’information indépendants sous les tarifs Individuels et Tarifs réduits, avec activation, ordre, titre et texte FR / EN / DE, et couleur propre à chaque bloc.
- Étend les blocs d’information Groupes existants avec une couleur individuelle et le même rendu public, sans supprimer ni réécrire leurs contenus.
- Conserve les anciens blocs Groupes compatibles : lorsqu’aucune couleur n’était enregistrée, le vert principal des tarifs est utilisé comme valeur par défaut.
- N’ajoute aucun second moteur de contenu : les blocs restent stockés avec les tarifs de leur année et le devis en ligne demeure inchangé.
- Ajoute un contrat de régression 1.19.6 et l’exécute aussi sur le paquet de production nettoyé.

## 1.19.5

- Renforce le principe « FAQ d’abord, contact en dernier recours » sur le shortcode FAQ + Contact.
- Remplace le bouton générique « Nous écrire » par « Je n’ai pas trouvé ma réponse » avec des libellés adaptés en français, anglais et allemand.
- Maintient le formulaire Contact Form 7 masqué par défaut et ne l’affiche qu’après une action volontaire du visiteur ; aucune réponse de FAQ n’est recopiée dans le formulaire.
- Clarifie l’écran d’administration pour rappeler que la FAQ reste la source principale et que Contact Form 7 conserve exclusivement l’envoi des messages.
- Conserve le comportement de recherche existant : lorsqu’aucun résultat n’est trouvé, le bloc de contact reste disponible sans ouverture automatique du formulaire.
- Ne modifie ni les saisons, ni les horaires, ni les tarifs, ni les devis, ni les guides, ni le contenu des fiches FAQ.

## 1.19.4

- Transforme les guides pédagogiques en bibliothèque permanente commune à toutes les années : le contenu d’un guide n’est plus dupliqué à chaque saison.
- Sépare le contenu permanent de l’état d’affichage annuel et conserve les identifiants statistiques stables lors des changements d’année.
- Migre automatiquement l’ancien stockage saisonnier v3 vers le stockage v4, en conservant les anciens identifiants comme alias pour agréger l’historique statistique sans perte.
- Aligne la couche de sauvegarde sécurisée sur le nouveau stockage et conserve les shortcodes publics ainsi que `parcs_ht_settings` inchangés.
- Désactive l’ancien panneau Guides embarqué, supprime les contournements legacy et empêche les URL historiques de rouvrir l’ancien grand écran à onglets.
- Transforme Aperçu et Shortcodes en écrans dédiés et renforce la déduplication des sous-menus d’administration.
- Ajoute un contrat de régression 1.19.4 pour la bibliothèque permanente, les statistiques et le routage administratif.

## 1.19.0

- Ajoute une FAQ globale FR/EN/DE, désactivée par défaut, avec recherche, filtres et accordéons rendus côté serveur ; shortcodes `[parc_faq]`, `[parc_faq_fr]`, `[parc_faq_en]` et `[parc_faq_de]`.
- Isole les réglages, fiches et révisions FAQ des saisons, horaires, tarifs et devis. Les formulaires de connexion et d’affichage ont leurs propres actions et nonces.
- Intègre le script Google Apps Script, son bouton de copie, le manifeste limité à la lecture seule et le guide d’installation directement dans l’administration et le ZIP distribué.
- Permet de changer de Google Sheet sans redéployer le script : test authentifié du fichier, de l’onglet et des fiches avant validation de la connexion. Un échec conserve la source précédente et la FAQ publique.
- Sécurise les URL et redirections Google, contrôle la réponse et les identifiants, limite les colonnes exportées et invalide les anciens aperçus après un changement de source.
- Préserve l’aperçu avant import, la sélection manuelle, le blocage des lignes non validées/non publiques, l’absence de suppression automatique et les révisions avant import/restauration. Une révision non enregistrée bloque l’opération.
- Ajoute des tests exécutables du pont Google et des handlers WordPress, ainsi que les contrôles FAQ et de sauvegarde annuelle dans la CI ; vérifie aussi le paquet nettoyé.
- Le formulaire Contact Form 7 reste hors périmètre. Le déploiement initial Google et l’activation sur WordPress restent à effectuer depuis les interfaces concernées.

## 1.17.10

- Finalise le nettoyage de l’administration après les refontes 1.17.2 à 1.17.9 : les pages-ponts devenues inutiles ne constituent plus une seconde interface, tandis que les anciennes URLs restent compatibles par redirection.
- Réoriente directement `parcs-ht-periods` vers l’écran métier Périodes & événements 1.17.4 et l’ancienne page d’atterrissage Communication vers l’écran Pop-up 1.17.9.
- Audite les sources de vérité Groupes / Tarifs groupes / Devis groupes : le portail Groupes et le tableau public partagé utilisent la même liste annuelle canonique, tandis que la disponibilité du devis reste indépendante de la disponibilité des tarifs.
- Verrouille l’absence du faux message « Les tarifs groupes ne sont pas disponibles pour cette année. » et de l’ancien marqueur `data-group-tariff-unavailable` lorsque la grille Groupes de l’année est réellement disponible.
- Renforce les contrôles d’isolation annuelle : grilles, liaisons et calculs du devis restent strictement liés à l’année demandée, sans repli vers une autre saison.
- Conserve les renderers, migrations, normaliseurs et shortcodes historiques encore nécessaires ; les couches de compatibilité publiques ne sont pas supprimées tant qu’elles restent la source canonique réellement utilisée.
- Ajoute un garde transversal contre les sauvegardes d’administration tronquées : les formulaires protégés utilisent un snapshot JSON compact qui contourne `max_input_vars`, puis sont reconstruits côté serveur avant les handlers existants.
- Refuse toute requête incomplète avant écriture, tout en conservant les suppressions volontaires et les tableaux explicitement vidés lorsque le formulaire complet a bien été reçu.
- Protège Administration générale, Contenus & traductions, Horaires, Périodes/événements, Tarifs visiteurs, Groupes, Devis groupes, Guides pédagogiques, Pop-up, Calendrier de l’Avent et import CSV contre les pertes de données liées à un POST incomplet.
- Ajoute un audit documenté `AUDIT-1.17.10.md` et des tests bloquants pour le nettoyage final, la source annuelle Groupes, l’indépendance Tarifs/Devis, le transport compact des sauvegardes et le paquet de production.

## 1.17.9

- Sépare la rubrique Communication en deux pages techniques dédiées : Pop-up et Calendrier de l’Avent.
- Simplifie les alertes autonomes : les réglages détaillés restent masqués tant que le pop-up n’est pas activé, avec contenus FR / EN / DE, bouton facultatif et prévisualisation locale.
- Laisse les pop-up d’événements et d’horaires exceptionnels dans leur module d’origine afin d’éviter les contenus dupliqués, tout en conservant le moteur public commun.
- Conserve les réglages d’apparence historiques des pop-up et replie les options avancées sans forcer de raccordement au socle d’apparence globale.
- Donne au Calendrier de l’Avent sa propre page sans contexte d’année de saison ; campagnes, contenus, partenaires, résultats, import CSV et apparence par campagne restent inchangés.
- Affiche les shortcodes spécifiques de chaque campagne Avent avec l’attribut `campagne` et conserve tous les shortcodes publics historiques.
- Charge les nouveaux assets d’administration uniquement sur les pages Communication concernées et préserve le chargement conditionnel des assets publics.

## 1.17.8

- Remplace l’ancien accès aux Guides pédagogiques par un écran métier annuel dédié, plus lisible et repliable.
- Regroupe documents, cycles/niveaux, langues, badges, titres, descriptions, PDF et couvertures sans créer de nouveau stockage.
- Conserve les identifiants permanents des guides, les statistiques anonymes, les mécanismes Consulter/Télécharger et les shortcodes publics existants.
- Renvoie les libellés publics des guides, cycles/niveaux et langues vers Contenus & traductions FR / EN / DE tout en gardant les codes internes stables.
- Conserve les réglages visuels historiques des guides et replie les options avancées ; aucun raccordement forcé à l’apparence globale n’est introduit.
- Charge les nouveaux assets d’administration uniquement sur l’écran Guides pédagogiques.

## 1.17.7

- Ajoute un écran métier annuel « Devis groupes » séparé des Tarifs groupes et des Guides pédagogiques.
- Fiabilise le contexte d’année des écrans Groupes et des écritures admin/AJAX afin qu’aucune grille tarifaire d’une autre année ne puisse être utilisée.
- Réconcilie l’activation annuelle canonique des devis avec l’ancien stockage technique sans fallback inter-années.
- Conserve le recalcul serveur et lie chaque devis uniquement aux identifiants permanents de la grille Groupes de l’année sélectionnée.
- Supprime définitivement du renderer du portail Groupes la phrase parasite « Les tarifs groupes ne sont pas disponibles pour cette année. » et son ancien nœud d’affichage.
- Purge le cache LiteSpeed lors de la mise à jour de l’extension afin d’éviter qu’un ancien HTML public conserve ce message après installation.
- Regroupe les formulaires Contact Form 7 FR / EN / DE, l’accès au devis et les champs techniques ; les options avancées restent repliées.

## 1.17.6

- Remplace l’ancien passage par l’onglet historique des tarifs groupes par un écran métier annuel « Groupes » directement accessible depuis le sous-menu WordPress.
- Conserve une seule grille tarifaire Groupes canonique : le portail Groupes et le tableau public partagé continuent d’utiliser les mêmes prix et le même renderer existant.
- Isole strictement la sauvegarde Groupes : Individuels, Tarifs réduits, moyens de paiement visiteurs, impression/PDF et autres réglages tarifaires sont restaurés avant enregistrement et ne peuvent pas être écrasés par cet écran.
- Regroupe sur la page Groupes le titre, l’introduction, les moyens de paiement, les informations pratiques, le bouton de devis, le message d’année future et l’apparence propres au bloc public Groupes.
- Affiche l’état effectif de publication, l’état de préparation de la grille et la validité de la liaison avec le devis sans créer de second interrupteur annuel ; l’activation reste pilotée par les clés canoniques de la Vue d’ensemble / Administration générale.
- Maintient « Devis groupes » et « Guides pédagogiques » dans la famille Groupes tout en conservant des pages techniques séparées afin de ne charger que les outils nécessaires.
- Préserve le calendrier canonique Groupes, le moteur de devis et le comportement 1.16.8 lorsqu’une année Groupes est publiée avant les tarifs visiteurs.
- Ajoute un contrat de non-régression 1.17.6 exécuté sur les sources et sur le paquet de production.

## 1.17.5

- Remplace l’ancien pont « Tarifs visiteurs » par une page métier dédiée aux catégories Individuels et Tarifs réduits.
- Conserve les colonnes, lignes, identifiants permanents, offres spéciales, périodes de validité et canaux de vente déjà utilisés par le moteur public.
- Conserve les moyens de paiement visiteurs avec les canaux indépendants Sur place / En ligne ; l’achat en ligne reste réservé à Individuels.
- Isole strictement l’enregistrement des tarifs visiteurs : les prix, colonnes et réglages Groupes de la même année sont restaurés avant sauvegarde et ne sont jamais écrasés par cette page.
- Réutilise les enrichissements existants des offres, des colonnes visibles et des moyens de paiement sans créer de second moteur tarifaire.
- Ajoute le contexte d’année commun et un accès vers Contenus & traductions pour les textes éditoriaux FR / EN / DE.
- Replie les réglages avancés d’apparence et d’impression tout en conservant les réglages historiques pour compatibilité.

## 1.17.4

- Remplace l’ancien écran-pont Périodes & événements par un espace métier annuel dédié réunissant périodes repères, événements, exceptions et accès temporairement limité.
- Sépare visuellement les périodes de contexte et les événements sans fusionner leurs règles métier ni leurs données.
- Chaque événement peut conserver sa propre couleur et son propre pictogramme parmi les marqueurs déjà pris en charge par le calendrier public.
- Les horaires exceptionnels conservent la priorité sur les horaires habituels, avec un ou deux créneaux et retour automatique au planning normal à la fin de l’exception.
- Les pop-up d’exception réutilisent le contexte, le titre public et le message public comme source unique ; les dates et horaires peuvent être affichés indépendamment.
- Les réglages d’un pop-up restent masqués tant que « Activer le pop-up » n’est pas coché.
- Le module Accès temporairement limité et ses textes FR / EN / DE sont conservés, ainsi que le moteur CSV commun.
- Les anciens liens Horaires → Périodes, Exceptions et Accès limité redirigent vers le nouvel espace sans modifier les shortcodes publics ni le moteur calendrier canonique.

## 1.17.3

- Remplace le pont historique « Horaires & calendrier » par un écran métier dédié, léger et directement accessible depuis le sous-menu WordPress.
- Réorganise les horaires habituels autour d’un ou deux créneaux par période ; le second reste facultatif et les options avancées sont repliées.
- Ajoute le sélecteur d’année commun directement sur l’écran et redirige les anciens liens `htp-regular` vers le nouvel écran sans casser les liens existants.
- Réutilise exactement les données `regular_periods`, le moteur calendrier public canonique et le moteur CSV existant ; événements, exceptions et accès limité restent inchangés.
- Conserve tous les réglages visuels historiques propres aux horaires et au calendrier, notamment les couleurs fonctionnelles des états et des cases, sans raccordement global imposé.
- Renvoie les textes éditoriaux FR / EN / DE vers « Contenus & traductions » au lieu de les dupliquer dans le module.
- Préserve les shortcodes et toutes les données historiques ; aucun second moteur de calendrier n’est introduit.

## 1.17.2

- Fait de « Vue d’ensemble » l’entrée principale de « Gestion du parc » et stabilise l’ordre des sous-menus WordPress.
- Ajoute une navigation directe vers Horaires & calendrier, Périodes & événements, Tarifs visiteurs, Groupes, Communication, Aperçu, Mises à jour et Shortcodes, sans obliger à revenir par le tableau de bord.
- Regroupe visuellement « Tarifs groupes », « Devis groupes » et « Guides pédagogiques » sous la rubrique « Groupes », tout en conservant leurs moteurs et écrans techniques séparés.
- Regroupe visuellement « Pop-up » et « Calendrier de l’Avent » sous « Communication » ; chaque campagne du Calendrier de l’Avent reste indépendante avec ses propres données et son propre shortcode.
- Enrichit la Vue d’ensemble avec l’année administrée, les cinq activations annuelles, les dates automatiques, l’état effectif des modules, la version installée/disponible et les actions de mise à jour.
- Permet de modifier les activations annuelles depuis la Vue d’ensemble en réutilisant la même action et les mêmes clés canoniques que l’Administration générale, sans second stockage.
- Adapte l’updater au dépôt GitHub public : détection et téléchargement sans clé, mise à jour automatique sans token, vérification manuelle forcée et contrôle SHA-256 conservé ; une clé reste facultativement compatible si le dépôt redevient privé.
- Rend les libellés de l’Apparence globale explicitement visibles sans brancher prématurément tous les modules sur le nouveau socle visuel.
- Ne réécrit aucun moteur métier : la refonte interne des écrans Horaires, Tarifs, Groupes, Devis, Guides et Communication continue progressivement dans les versions 1.17.3 et suivantes.

## 1.17.1

- Ajoute une nouvelle « Administration générale » comme entrée principale de l’extension, tout en conservant l’ancienne vue détaillée comme filet de sécurité pendant la refonte.
- Regroupe les informations globales du parc, la gestion des saisons et la publication annuelle avec les cinq activations existantes et les dates automatiques d’activation / désactivation.
- Introduit un référentiel d’apparence globale non destructif pour les couleurs, textes, bordures, liens, focus, boutons, cartes, onglets, badges et espacements communs.
- Prépare la cascade future « apparence globale → personnalisation du module → personnalisation d’un élément », sans brancher encore les modules métier sur ces nouveaux jetons afin d’éviter tout changement visuel involontaire.
- Supprime le message public global « Les tarifs groupes ne sont pas disponibles pour cette année » du portail Groupes et ajoute un test de non-régression dédié.
- Ne supprime aucune clé historique, conserve les données et moteurs existants, et reste compatible avec PHP 7.4 / 8.1 / 8.2 / 8.3.

## 1.17.0

- Ajoute une vue d’ensemble légère dans l’administration pour accéder rapidement aux réglages canoniques sans dupliquer les données ni les moteurs existants.
- Ajoute un espace « Contenus & traductions » centralisant les principaux textes publics FR / EN / DE : tarifs, boutons, calendrier, statuts d’ouverture, messages Groupes et libellés génériques des guides pédagogiques.
- Permet de personnaliser par langue le lien de renvoi vers l’espace Groupes, tout en conservant la détection automatique et les réglages historiques comme repli.
- Corrige le message parasite « Les tarifs groupes ne sont pas disponibles pour cette année » lorsqu’un panneau tarifaire existe réellement pour l’année sélectionnée.
- Conserve les moteurs horaires, calendrier, tarifs, devis, guides, exports, Calendrier de l’Avent, migrations et données annuelles existants.
- Préserve la compatibilité PHP 7.4 / 8.1 / 8.2 / 8.3 et renforce les contrats de non-régression des versions 1.16.7 et 1.16.8 pour les versions ultérieures.

## 1.16.8

- Réutilise le même renderer canonique des tarifs groupes dans le portail Groupes et dans l’onglet Groupes du tableau public lorsque les tarifs visiteurs de l’année sont publiés.
- Les moyens de paiement, informations pratiques, styles et bouton de devis des groupes restent ceux de la configuration Groupes, sans fuite des moyens visiteurs ni bouton « Acheter vos billets ».
- Lorsqu’une année est déjà publiée pour les groupes mais pas encore pour les visiteurs, le tableau public n’expose aucun prix : l’onglet Groupes affiche un message dédié et un lien vers l’espace Groupes.
- Indique explicitement que les tarifs Individuels et Réduits de cette année ne sont pas encore disponibles.
- Détecte la page contenant le portail Groupes sans figer de slug ; le lien Groupes historique reste utilisé en secours.
- Conserve le sélecteur annuel Groupes, le calendrier canonique existant, la logique des dates automatiques et le moteur de devis sans changement.

## 1.16.7

- Ajoute deux canaux indépendants et cumulables pour chaque moyen de paiement visiteurs : Sur place et En ligne.
- Place les moyens de paiement juste sous l’onglet tarifaire actif, avec rappel de la catégorie affichée.
- Limite les tarifs réduits aux moyens de paiement Sur place et retire tout achat en ligne de cet onglet.
- Affiche le bouton « Acheter vos billets » uniquement dans l’onglet Individuels.
- Conserve la compatibilité des moyens historiques : carte bancaire Sur place + En ligne, autres moyens Sur place tant que l’administration n’est pas modifiée.
- Ne modifie pas le moteur du portail Groupes, le calendrier Groupes ni le moteur des devis.

## 1.16.6

- Gratuité des enfants de moins de 5 ans affichée uniquement sur place, sans lien d’achat ni doublon en ligne.
- Encadré unique utilisant la même présentation que les tarifs réduits.
- Correction du rendu des anciennes données sans migration ni modification des autres tarifs.
- Test de rendu couvrant 48 variantes de données et trois exclusions.

## 1.16.0

- Refonte complète du rendu public des tarifs sans modifier le moteur des horaires ni le calendrier existant.
- Nouveau composant compact et responsive pour les tarifs individuels, réduits et groupes, avec fond transparent conçu pour une section de page blanche.
- Onglets, années et moyens de paiement restent sur une ligne avec défilement horizontal local sur les petits écrans, sans débordement global de la page.
- Les cellules tarifaires vides ne sont plus rendues ; le canal Sur place reste neutre et le canal En ligne est visuellement distinct et cliquable lorsqu’un lien d’achat est disponible.
- Le shortcode Groupes affiche les tarifs avant les horaires, tout en conservant des moyens de paiement et des réglages distincts entre visiteurs et groupes.
- La charte graphique du parc fournit les valeurs par défaut ; les titres sont noirs sur les blocs transparents et les réglages de couleurs existants restent personnalisables.
- La version 1.15.18 et son correctif du moteur annuel des devis groupes sont conservés intégralement comme base de cette mise à jour.

## 1.15.18

- Refonte complète du moteur des devis groupes autour d’un état d’activation strictement indépendant pour chaque année.
- Une date de visite utilise exclusivement la grille tarifaire de son année : aucune liaison, colonne, ligne ou activation ne peut être héritée d’une année précédente ou future.
- Les tarifs 2026 et 2027 peuvent être actifs simultanément avec des prix et des identifiants différents sans conflit.
- Les données historiques servent uniquement à initialiser une fois les saisons déjà utilisées ; les saisons futures ne sont jamais activées automatiquement.
- Une migration d’administration aligne les anciens champs annuels avec le nouvel état afin que le bouton affiché et le moteur utilisent la même valeur.
- Le calcul des devis reste recalculé côté serveur et les effectifs sont validés comme entiers.
- Les tests couvrent les combinaisons 2026/2027 ON/OFF, les changements de grille et l’absence de tout fallback inter-années.

## 1.15.12

- Restaure les montants visiteurs des anciennes colonnes sans écraser les cellules existantes.
- Sur place en premier ; En ligne uniquement si des prix existent (2026 : Sur place seul).
- Quatre commandes annuelles visibles et indépendantes pour calendrier, visiteurs, devis groupes et groupes publics.
- Devis 2027 autorisé indépendamment du brouillon de la saison ; sauvegardes partielles préservées.
- Navigation visiteurs entre années en mémoire, sans requête ni rechargement, avec clavier et instances isolées.
- Tests de comportement PHP/DOM bloquants ajoutés à la CI.

## 1.15.9

- Harmonise le nom de l’extension affiché par le système de mise à jour privé avec le nom WordPress « Gestion du parc ».
- Synchronise le numéro de version de l’en-tête, de la constante interne et du fichier d’information de l’extension.
- Ajoute un contrat de non-régression exécuté sur les sources et sur le ZIP de production afin de bloquer toute divergence future des métadonnées de mise à jour.
- Corrige le contrat du Calendrier de l’Avent qui était figé sur la version 1.15.8, afin qu’il protège le correctif à partir de cette version sans bloquer les versions suivantes.
- Documente la règle de travail : une demande limitée au développement et à la publication reste entièrement dans GitHub ; les sites WordPress ne sont consultés que sur demande explicite.
- Aucun horaire, tarif, saison, événement, formulaire, contenu public ou réglage propre aux deux parcs n’est modifié.

## 1.15.6

- Clarifie le détail d’une journée du calendrier : la date reste en premier, suivie d’un titre « Horaires du parc », des horaires et de la dernière entrée.
- Distingue visuellement l’accès temporairement limité dans un bloc teinté sans le présenter comme une fermeture du parc.
- Rend modifiables le titre des horaires du parc, la couleur du bloc d’accès et les deux phrases automatiques de la règle d’accès.
- Les heures restent entièrement issues des champs existants (interruption, reprise, dernière entrée) et ne sont jamais figées dans le rendu.
- Conserve sans modification les textes complémentaires et l’infobulle déjà configurés sur la règle d’accès.
- Migration non destructive : les données existantes sont conservées ; seuls les nouveaux champs absents reçoivent des valeurs initiales modifiables.

# Historique des versions

## 1.15.3
- Le Calendrier de l’Avent est désormais intégré directement dans « Horaires du parc » comme un véritable onglet principal de l’extension ; le menu WordPress séparé est supprimé.
- L’entrée dans l’Avent ne change plus de page WordPress : le moteur d’onglets principal affiche l’espace Avent dans la même administration et masque proprement les réglages de saison qui ne le concernent pas.
- Les sous-sections Campagne, Teasings sociaux, Calendrier, Grand jeu, Partenaires, Résultats et Import / export restent chargées à la demande dans ce même onglet grâce à un fragment serveur dédié.
- La grille responsive des 24 jours introduite en 1.15.2 est conservée et l’espace Avent utilise désormais toute la largeur utile de l’administration.
- Les campagnes et données existantes sont conservées sans migration ni réinitialisation ; aucun contenu, partenaire, lot ou date MDS/FDS n’est ajouté en dur.

## 1.15.2
- Les onglets du Calendrier de l’Avent se chargent désormais dans la même interface sans rechargement complet de la page WordPress ; le serveur continue à ne rendre qu’une vue à la fois.
- Les clics sur un jour, un teasing, un partenaire ou un résultat utilisent le même moteur de navigation interne, avec conservation de l’historique précédent/suivant du navigateur et repli vers la navigation WordPress normale si JavaScript échoue.
- Le sélecteur de campagne utilise également cette navigation interne ; aucun éditeur des 24 jours ni aucune donnée sensible n’est préchargé dans le navigateur.
- Correction de l’incohérence entre le HTML et la feuille de style du calendrier d’administration : les 24 jours s’affichent désormais en vraie grille responsive de cartes au lieu d’une longue ligne de liens.
- Aucun contenu annuel, partenaire, date, lot ou donnée spécifique MDS/FDS n’est ajouté en dur.
- Ajout de tests de non-régression dédiés à la navigation interne et à la grille du calendrier.

## 1.15.1
- Refonte structurelle de l’accès au Calendrier de l’Avent dans l’administration : le module dispose désormais de son propre menu WordPress de premier niveau et d’un accès natif depuis la navigation de « Horaires du parc ».
- Suppression de l’injection JavaScript qui ajoutait après coup les shortcodes Avent à la table d’administration. La page Shortcodes est désormais alimentée directement par le registre central, source unique de vérité.
- Renommage du contrôleur admin Avent vers le fichier canonique `class-parcs-ht-advent-admin.php` ; l’ancien nom technique `-v2` est supprimé.
- Conservation du moteur Avent `schema_version = 3`, des données existantes, des shortcodes publics, de la sécurité serveur et de l’isolation MDS/FDS sans réinitialisation de campagne.
- Renforcement du test de contrat pour bloquer toute régression vers un sous-menu seul ou une surcouche DOM JavaScript.

## 1.15.0
- Premier prototype fonctionnel du Calendrier de l’Avent selon le cadrage 0.7 / `schema_version = 3` : campagnes, 24 journées, teasings sociaux, partenaires, résultats, grand jeu, règlement dynamique et import CSV de test.
- Ajout des shortcodes `[parc_calendrier_avent]` et `[parc_reglement_avent]` avec variantes FR / EN / DE et aperçu date + heure.
- Validation serveur des ouvertures, résultats, indices et mot mystère ; le formulaire final n’est rendu qu’après autorisation serveur.
## 1.13.8
- Séparation complète de l’apparence entre `[parc_tableau_tarifs]` et `[parc_tarifs_groupes]` : les deux shortcodes continuent de lire les mêmes données tarifaires, mais leurs couleurs sont désormais indépendantes.
- Ajout dans Groupes → Tarifs d’un bloc « Apparence du shortcode Tarifs groupes » reprenant le même modèle de couleurs utile au visuel tarifaire : titre, moyens de paiement, panneau, prix, message groupes et bouton de devis.
- Les couleurs de chaque ligne groupe sont également enregistrées séparément par identifiant permanent pour éviter qu’une couleur de ligne du tableau général ne modifie le shortcode groupes.
- Migration sans rupture visuelle : lors du passage en 1.13.8, la palette actuelle du tableau général et les couleurs actuelles des lignes groupes sont copiées une seule fois dans les réglages propres au shortcode groupes. Les modifications ultérieures sont indépendantes.
- Aucun tarif, libellé, colonne, règle de devis, moyen de paiement ou contenu public n’est dupliqué : seule la présentation est séparée.
- Ajout de tests vérifiant qu’une palette violette du tableau général peut coexister avec une palette rose du shortcode groupes, tout en partageant immédiatement le même prix canonique.
## 1.13.7
- Généralisation complète du contenu public du shortcode `[parc_tarifs_groupes]` : les moyens de paiement et les blocs d’information ne dépendent plus de `site_type` dans le rendu.
- Ajout dans Groupes → Tarifs de réglages modifiables par saison et par installation pour activer/masquer les moyens de paiement, modifier leur titre, ajouter/supprimer/réordonner les moyens, choisir une icône et saisir les libellés FR/EN/DE.
- Ajout d’une liste libre de blocs d’information sous les tarifs, chacun activable, supprimable, réordonnable et entièrement éditable en FR/EN/DE.
- Le titre, l’introduction et le bouton de devis du shortcode utilisent désormais réellement les réglages d’affichage groupes existants, sans créer de deuxième source de tarifs.
- Migration automatique du contenu MDS introduit en 1.13.6 vers les nouveaux réglages éditables afin de conserver l’affichage actuel après mise à jour.
- Les installations FDS et les autres sites ne reçoivent aucune condition MDS par défaut ; ils peuvent définir leurs propres moyens de paiement et informations.
- Les prix restent exclusivement issus de la grille canonique `tariffs.groups` de la saison publique ; les réglages d’affichage ne contiennent aucun prix.
- Ajout de tests couvrant la migration MDS, l’absence de fuite vers FDS, la personnalisation d’un autre site, l’ordre d’affichage et la source tarifaire unique.
## 1.13.6
- Amélioration du shortcode `[parc_tarifs_groupes]` pour la Montagne des Singes 2026 : le bloc reprend désormais la même hiérarchie visuelle que les tarifs classiques, avec les moyens de paiement placés sous le titre et avant les prix.
- Ajout des moyens de paiement groupes confirmés pour la Montagne des Singes : carte bancaire, espèces, chèque, bon de commande / voucher et Chorus Pro. Les ANCV individuels ne sont pas réutilisés automatiquement pour les groupes.
- Ajout après le tableau d'un rappel compact « Paiement et facturation » : règlement sur place, conditions du règlement différé, informations Chorus Pro, facturation selon le nombre réel de participants présents et absence de paiement avant la visite.
- Ajout d'un rappel « Devis et réservation » : réservation obligatoire, devis généré automatiquement et envoyé par e-mail, retour signé avec la mention « Bon pour accord » et présentation du devis imprimé le jour de la visite.
- Les informations spécifiques à la Montagne des Singes sont conditionnées au `site_type=mds` et ne sont pas appliquées automatiquement à la Forêt des Singes.
- Les tarifs restent lus exclusivement depuis la grille Groupes canonique de la saison publique ; aucun tarif ni moyen de paiement individuel n'est copié dans une seconde grille.
- Extension du test d’exécution du shortcode pour vérifier l’ordre moyens de paiement → tarifs → informations → bouton, ainsi que l’absence de fuite des règles MDS vers FDS.
## 1.13.5