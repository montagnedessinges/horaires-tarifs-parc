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
