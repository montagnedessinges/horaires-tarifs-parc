# Forêt des Singes — adaptation CF7 avant activation (2027)

Ne pas appliquer à la Montagne des Singes. Ce guide prépare l'adaptation des formulaires existants ; il ne remplace pas un export réel des formulaires, des conditions et des mails.

## 1. Sauvegarder les formulaires

Exporter ou recopier les formulaires FR et EN, leurs réglages conditionnels, messages, mails, pièces jointes et éventuels modèles PDF. Garder les identifiants CF7, noms de champs, shortcodes et destinataires existants. Aucun changement de formulaire automatique par la mise à jour.

## 2. Trois types de groupe

Le champ CF7 de type doit être une liste déroulante obligatoire (nom historique : `groupedevis`). Exemple de bloc FR, à adapter après contrôle du formulaire réel :

```
[select* groupedevis first_as_label "Sélectionnez votre type de groupe" "Groupe scolaire / extrascolaire" "Groupe classique" "Groupe en situation de handicap"]
```

Dans les options techniques de Gestion du parc, renseigner la valeur scolaire `Groupe scolaire / extrascolaire` et la valeur handicap `Groupe en situation de handicap`. Dans Conditions d'effectif 2027, valeur classique `Groupe classique`. Les valeurs HTML réellement soumises doivent correspondre aux valeurs configurées, y compris dans le formulaire anglais : ne pas supposer que les pipes CF7 traduisent la valeur envoyée. Tester l'anglais et adapter les valeurs ou la présentation avant activation.

- Les deux groupes non handicap partagent les mêmes champs et classes : `nbrenfants`, `nbradultes`. Utiliser une condition OU pour afficher le bloc existant dans les deux cas, sans dupliquer les noms des champs.
- Handicap : conserver `nbrpersohandicape`, `nbraccompa`. Ne pas afficher le bloc enfants/adultes dans ce cas.
- Date : conserver `visite` et son type date.
- Les effectifs doivent accepter 0 pour une catégorie d'effectif vide (par exemple aucun enfant pour un groupe adulte).
- Conserver les champs calculés historiques, notamment `nbradultgratuit`, `nbradultpayant`, `nbrprixenfants`, `nbrprixadultes`, `totalprixscolaire`, `totalprixhandicape`. Le nom technique `totalprixscolaire` sert aux deux groupes non handicap ; son libellé public peut être « Total du groupe ».
- Adapter les conditions d'affichage du résultat, les mails et PDF éventuels ; aucune gratuité accompagnateur scolaire pour le groupe classique. La gratuité chauffeur est gérée séparément par l'équipe, pas par ce calcul.
- Le mode manuel doit rester une demande envoyée à l'équipe, sans envoi automatique d'un devis définitif.

## 3. Paramétrage annuel

Sur FDS 2027 uniquement : activer choix préalable et distinction des groupes ; minimum 20, actif pour scolaires/classiques et inactif pour handicap ; mode manuel ; contact sous le minimum = adresse e-mail validée par l'équipe ; première gratuité 10, ratio 10, arrondi 5 (à confirmer si nécessaire). Préserver les règles de dates fermées et exceptions existantes. Sur MDS, laisser les nouvelles options désactivées et première gratuité 0 pour conserver le calcul antérieur.

## 4. Recette obligatoire

FR et EN : vérifier date non autorisée, date sans tarifs, 19/20 participants, groupe handicap avec 5 personnes et 2 accompagnateurs, 7/10/17 enfants scolaires avec assez d'adultes et total éligible, groupe classique 15 enfants et 20 adultes, retour à une ancienne saison, modification des effectifs après ouverture, formulaire réinitialisé, copie mail à l'équipe. Vérifier la concordance des valeurs envoyées avec les champs CF7, les conditions, les mails et les totaux serveur. Ne pas activer en production si l'un des formulaires ne propose pas les trois valeurs correspondantes.

## 5. Contrôle du thème FDS (10/12/2026)

Archive analysée : `theme-FDS-liens-horaires-corriges.zip` du 09/12/2026. Le dossier du thème porte le nom `montagnedessinges` dans cette archive FDS. Le fichier `assets/js/script.js`, lignes 512–572, contient un ancien moteur déclenché par la présence de `#wpcf7-f806-o1` : calcul de gratuité par floor(enfants/10), tarifs codés en dur 7 / 9,50 / 6 €, et ancien bloc moins de 14 ans. Les sélecteurs de calcul sont globaux. Le CSS lignes 80–82 désactive les interactions avec les champs calculés ; cela ne calcule aucun montant.

Avant activation, vérifier l'identifiant réel des formulaires et le chargement effectif du script. Si ce moteur historique s'exécute sur un formulaire géré par Gestion du parc, neutraliser uniquement son calcul sur ce formulaire (scoper les anciens sélecteurs aux formulaires non gérés), après sauvegarde du code d'origine. Ne pas supprimer aveuglément tout le bloc ni les éventuels usages historiques d'autres formulaires. Le moteur de l'extension doit être l'unique source de calcul. Ne pas modifier le thème MDS pour cette évolution. Archive vérifiée, installation effective du thème non confirmée. Aucun thème WordPress modifié à ce stade.

## 6. Déploiement du 10/12/2026

- Version 1.21.16 : PR #145 fusionnée, commit `d9028f980ceb86afc869c2766d213ff5d0f0bc8f`. Tests de recette PHP 7.4/8.1/8.2/8.3, tests DOM, intégration WordPress et Plugin Check réussis. Release publiée et ZIP validé : https://github.com/montagnedessinges/horaires-tarifs-parc/releases/tag/v1.21.16 ; workflow de publication 48572559067.
- FDS : WordPress a confirmé l'installation et l'activation du thème corrigé, puis du ZIP officiel 1.21.16. Relecture de la liste des extensions : Gestion du parc 1.21.16 active. MDS non modifiée.
- Thème : base `theme-FDS-liens-horaires-corriges.zip` (SHA-256 `8f0048c087d328c5789d8b948a6015996383ed8702a2c5249c726591b4929f9b`), installation rapportée le 09/12/2026 ; archive corrigée `theme-FDS-devis-groupes-2027.zip` (SHA-256 `9093a339dc519945550da56542cccc1cc6455767e1994e2c87d67b85ebea3e64`). Seuls `assets/js/script.js` et `footer.php` changent. Dans le bloc historique f806 : déclarer `var $legacyQuote = $('#wpcf7-f806-o1');`, exécuter uniquement si `$legacyQuote.length && !$legacyQuote.closest('.parcs-ht-quote').length`, remplacer les sélecteurs globaux du bloc par `$legacyQuote.find(...)`. Dans footer, charger le même script avec `esc_url(add_query_arg('ver', (string) filemtime(get_template_directory() . '/assets/js/script.js'), get_template_directory_uri() . '/assets/js/script.js'))`. ZIP intègre les fichiers inchangés à l'identique ; tests ZIP, node --check et php -l réussis. Archive précédente conservée ; impossibilité de confirmer un backup Jetpack complet ou de comparer les fichiers installés avant remplacement.
- CF7 FR/EN et paramètres métier 2027 non modifiés : les outils WordPress disponibles n'exposent pas le type de contenu CF7 ni les options de l'extension. Ne pas annoncer la nouvelle procédure publique opérationnelle sans adaptation CF7, configuration et recette sur les deux formulaires réels. Pas d'envoi de demande de test en production.
