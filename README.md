# Éternelle + Wedding RSVP Pass

Un thème WordPress de mariage animé et un plugin de gestion des invités avec cartons d'invitation à QR code et scanner hors connexion pour le jour J.

```
themes/eternelle/            → le thème
plugins/wedding-rsvp-pass/   → le plugin
dist/*.zip                   → archives prêtes à téléverser (régénérer avec ./build.sh)
```

## Installation

1. **Apparence → Thèmes → Ajouter → Téléverser** : `dist/eternelle.zip`, puis Activer.
2. **Extensions → Ajouter → Téléverser** : `dist/wedding-rsvp-pass.zip`, puis Activer.
3. **Réglages → Permaliens** : choisir « Titre de la publication » puis enregistrer. Les liens `/rsvp/…`, `/invitation/…` et `/wrp-scanner/` en ont besoin.
4. **Utilisateurs → Ajouter** : créer un compte pour chacun des mariés avec le rôle **Marié(e)**.
5. **Invités → Messages & réglages** : associer chaque compte à un prénom, régler la date limite de réponse, les messages et les couleurs du carton.
6. **Apparence → Personnaliser → 💍 Notre mariage** : prénoms, photos, date, lieu, histoire, programme, galerie, musique et effets.
   Les prénoms, la date et le lieu saisis ici servent aussi de valeurs par défaut au plugin, donc pas besoin de les saisir deux fois.

> Le site doit être en **HTTPS** : la caméra du scanner et le mode hors ligne (service worker) l'exigent.

## Le thème « Éternelle »

- **Intro d'entrée au choix** (Customizer → 💍 Notre mariage → Accueil, « Style de l'intro »). Au clic, l'invitation s'ouvre, la musique démarre, puis le site apparaît. L'intro n'est montrée qu'une fois par visite, mais toujours dans l'aperçu du Customizer pour pouvoir comparer les styles. Cinq styles :
  - **Enveloppe & sceau de cire** : le rabat s'ouvre et la carte « Save the date » sort de l'enveloppe ;
  - **Enveloppe plein écran, or & lumière** : une enveloppe sombre occupe tout l'écran, des branches dorées se dessinent puis s'illuminent, un sceau de cire cuivré attend au bout du rabat. Au toucher, le sceau s'éclaircit, le rabat se soulève, une lumière dorée jaillit, puis le site apparaît (aperçu : `docs/intro-enveloppe-luxe.mp4`) ;
  - **Rideaux de satin** : les rideaux se retirent sur les côtés et se nouent d'un cordon doré ;
  - **Portes en arche** : deux portes moulurées s'ouvrent sur une lumière dorée, puis on « entre » dans le site ;
  - **Faire-part à volets** : deux volets en dentelle, noués d'un ruban et d'un sceau de cire, s'ouvrent comme une carte ;
  - **Couronne florale** : une couronne de feuillage et de fleurs se dessine autour du monogramme, puis on la traverse.
- **Animation des prénoms au choix** : lettres qui apparaissent dans un flou, écriture à la plume, lettres qui tombent une à une, ou reflet doré qui passe sur les prénoms.
- **7 styles de site en un clic** (Customizer → 💍 Notre mariage → Style → « Style du site ») : chaque style change les couleurs, les polices, l'ambiance de l'accueil (sombre ou clair) et des sections, et choisit une mise en page d'accueil adaptée. Les couleurs choisies à la main restent prioritaires. Aperçu : `docs/styles-du-site.jpg`.
  - **Éternelle** : nuit chaude & or (style d'origine) ;
  - **Aquarelle** : rose poudré, tons pastel, accueil clair, photo dans une arche ;
  - **Bohème terracotta** : sable, terre cuite & olivier, accueil en deux colonnes ;
  - **Émeraude Art déco** : vert profond & or, carte encadrée ;
  - **Moderne épuré** : blanc, noir et typographie éditoriale (Bodoni), deux colonnes ;
  - **Wax chic** : indigo, terracotta, bordures en motifs wax ;
  - **Bleu nuit & argent** : ciel étoilé et croissant de lune.
- **Sections « papier aquarelle »** (Style → « Fond des sections ») : grain de papier, lavis de couleurs douces, bouquets peints à l'aquarelle dans les coins et une petite illustration au-dessus de chaque titre (alliances, cœur, coupes de champagne, château, appareil photo, enveloppe, plume). Le programme et le pied de page passent aussi sur papier clair. Activé automatiquement avec le style Aquarelle, ou pour n'importe quel style. Aperçu : `docs/sections-papier-aquarelle.jpg`.
- **8 mises en page de l'accueil** (« Mise en page de l'accueil ») : centrée plein écran, deux colonnes (texte + photo), photo dans une arche, carte encadrée sur la photo, **diaporama** plein écran (jusqu'à 5 photos en fondu enchaîné avec zoom lent), **polaroïds** (3 photos scotchées autour des prénoms), **collage** (prénoms + mosaïque de 3 photos) et **médaillon** (photo ronde entourée de feuillage doré). Par défaut, celle du style choisi. Les photos se choisissent dans la section Accueil (« Photo de couverture » et « Photo d'accueil n° 2 à 5 »). Aperçu : `docs/accueils-photos.jpg`.
- **Barre du haut transparente** (Customizer → Style → « Barre du haut ») : en haut de page, elle laisse voir l'accueil ; la couleur du texte s'adapte automatiquement au fond (blanc sur fond sombre, foncé sur fond clair) et elle devient ivoire dès qu'on fait défiler. Choix possibles : automatique (recommandé), texte blanc, texte foncé, ou toujours pleine.
- **Guirlande lumineuse** (option) : des ampoules qui scintillent en haut de l'accueil.
- **Cadre de feuillage doré** (option) : des branches dorées se dessinent dans les coins de l'accueil et se balancent doucement.
- **Bouton flottant « Répondre à l'invitation »** (activé par défaut) : il apparaît en bas de l'écran quand on fait défiler la page et disparaît une fois sur le formulaire de réponse.
- **Hero animé** :
  - pétales de rose dessinés sur canvas, poussière d'or scintillante et halos de lumière qui suivent la souris ;
  - monogramme doré qui se dessine, prénoms qui apparaissent lettre par lettre, date au reflet doré ;
  - compte à rebours en verre dépoli ;
  - effet Ken Burns et parallaxe sur la photo de couverture.
- Sections : les mariés, notre histoire (frise), programme, lieu (carte + itinéraire), galerie (visionneuse au clavier et au swipe), RSVP (« recevoir à nouveau mon lien »), liste de mariage, pied de page avec cœurs qui montent.
- Petits effets : cœurs au clic, traînée d'étincelles au curseur, lecteur de musique façon vinyle. Chaque effet peut être désactivé, et `prefers-reduced-motion` est respecté.
- Le menu se crée automatiquement à partir des sections. Un menu WordPress classique peut aussi être assigné.

## Le plugin « Wedding RSVP Pass »

### Chaque marié·e gère sa liste
- Le rôle **Marié(e)** ne voit et ne modifie que **ses** invités. L'administrateur (ou le rôle *Organisateur·rice*) voit tout, avec des onglets par liste.
- Tableau de bord : invitations, personnes présentes, en attente, absents, arrivés le jour J, taux de réponse.
- Pour chaque invité : places, groupe, table, régime alimentaire, notes privées. Import et export CSV (compatible Excel).

### Envoi des invitations
- **E-mail** HTML élégant, à l'unité ou en masse.
- **WhatsApp** (lien `wa.me` avec message prérempli et indicatif pays automatique), **SMS** ou **copie du lien**. L'invité est automatiquement marqué « invité ».
- Messages modifiables avec des variables : `{prenom} {maries} {date} {lieu} {places} {date_limite} {lien} {carton} {code} {table}`…

### La page de réponse de l'invité (`/rsvp/{lien-personnel}`)
- Page « papier » avec pétales qui tombent et choix « Avec joie ! » / « À regret ».
- L'invité indique le nombre de personnes, le nom des accompagnants, ses allergies et un petit mot pour les mariés.
- Il peut modifier sa réponse jusqu'à la date limite (option désactivable).

### Le carton d'invitation (`/invitation/{lien-personnel}`)
- Généré dès la confirmation, avec une animation de confettis et de cœurs. Il est aussi envoyé par e-mail.
- Carton nominatif : prénoms des mariés, date, lieu, nom de l'invité et des accompagnants, nombre de places, table, **QR code** et code lisible (ex. `7SAS NCCE`).
- **Invités sans smartphone** : chaque invité reçoit son code d'entrée (ex. `6LAE LXJY`) dès sa création, et ce code est ajouté automatiquement à la fin des messages WhatsApp et SMS (invitation, relance, carton), ainsi que dans les e-mails. Le jour J, l'invité donne son code à l'accueil, qui le saisit dans le scanner (« Saisir un code »). Si l'invité répond par téléphone, les mariés le confirment dans l'application, et son code est validé à l'entrée. Option : Réglages → Messages → « Ajouter automatiquement le code d'entrée ».
- **QR vivant anti-capture d'écran** (option, désactivée par défaut : Réglages → Carton d'invitation). Une page web ne peut pas interdire les captures d'écran (c'est le téléphone qui décide), alors le QR du carton change toutes les 20 secondes. Il est signé avec une clé propre à chaque invité, et le carton affiche une horloge en direct. Le scanner vérifie la signature et l'heure, même hors connexion :
  - QR vivant : validé automatiquement ;
  - capture d'écran périmée, ancien carton téléchargé ou imprimé : jamais bloqué, mais signalé en orange (« vérifiez la pièce d'identité ») avec un bouton « Valider l'entrée » ;
  - QR falsifié : refusé.

  Chaque carton ne peut toujours servir qu'une fois (double passage signalé). En mode QR vivant, le téléchargement et l'impression du carton sont désactivés. La page du carton reste disponible sans réseau une fois ouverte (service worker). Aperçu : `docs/qr-vivant.jpg`.
- **Deux lieux : cérémonie et réception** (Réglages → Le grand jour) : pour chaque lieu, un intitulé (Cérémonie religieuse, Mairie, Réception…), le nom, l'heure, l'adresse et le lien Google Maps / Waze. Ils s'affichent en cartes avec un bouton « Itinéraire » sur la page de réponse, sur le carton (écran et image téléchargée), dans la section « Le lieu » du site, et dans les messages grâce à la variable `{lieux}`. Les heures s'écrivent à la française (15h, 19h30). Aperçu : `docs/lieux-ceremonie-reception.jpg`.
- **Animation d'entrée de la page de réponse** (Réglages du plugin → Carton d'invitation) : l'invité ouvre d'abord son invitation, personnalisée à son prénom (« Karim, vous avez reçu une invitation »), avant de voir le formulaire. Au choix : enveloppe plein écran or & lumière, enveloppe & sceau de cire, ou aucune. Fonctionne aussi en formule « application seule », sans site. Aperçu : `docs/intro-page-reponse.jpg`.
- **8 modèles au choix** (Réglages du plugin → Carton d'invitation → « Modèle du carton ») : Classique ivoire & or (couleurs personnalisables), Nuit & or, Arche poudrée, Jardin d'eucalyptus, Émeraude Art déco, Moderne épuré, Wax (bordures en tissu wax aux couleurs vives) et Bleu nuit & argent (ciel étoilé, lune et feuillage argenté). L'image téléchargée par l'invité reprend exactement le modèle choisi (aperçu : `docs/cartons-modeles.jpg`).
- Boutons : **Télécharger en image PNG** (dessinée en haute définition), **Imprimer / PDF** (format A5), **Ajouter au calendrier** (.ics), **Itinéraire**.

### Le jour J : scanner hors connexion (`/wrp-scanner/`)
1. Dans **Invités → Jour J – Scanner**, scannez le premier QR code avec le téléphone d'accueil, puis « Ajouter à l'écran d'accueil ».
2. Activez l'application en scannant le **QR d'activation** (ou en tapant la clé). La liste est alors téléchargée dans le téléphone.
3. Ensuite, **tout fonctionne sans réseau**, même en mode avion :
   - 🟢 **Bienvenue** : nom, accompagnants, nombre de places, table, régime alimentaire ;
   - 🟠 **Déjà validé** : heure du passage, et si c'était ce téléphone ou un autre ;
   - 🔴 **Carton inconnu** ou invité ayant décliné.
4. Un bip et une vibration accompagnent chaque résultat. Le scanner propose aussi une **recherche par nom** (pour l'invité sans téléphone), un historique et un compteur de personnes arrivées.
5. Dès que le réseau revient, les validations sont envoyées au serveur. L'envoi peut être répété sans risque de doublon, et les doubles passages entre plusieurs téléphones sont signalés. Les arrivées s'affichent en direct dans l'admin.

**Sécurité**
- Le téléphone ne stocke que des empreintes SHA-256 des codes, jamais les codes eux-mêmes.
- L'API est protégée par la clé du scanner, avec une limite contre les essais en série. La clé peut être régénérée.
- Les liens personnels sont aléatoires (128 bits) et exclus des moteurs de recherche.

## Livre d'or

- **Page « Livre d'or »** : elle est créée automatiquement (`/livre-d-or/`) et ajoutée au menu automatique.
  - Les invités y signent avec leur nom, leur lien (famille, ami·e…) et leur message.
  - Les vœux validés s'affichent en mur de cartes, avec un bouton « Voir plus ».
- **Carrousel des derniers vœux en bas de l'accueil** :
  - il apparaît dans tous les modes de page d'accueil, Elementor compris ;
  - défilement automatique, flèches, points et glisser au doigt sur mobile ;
  - réglages dans Personnaliser → Notre mariage → « Réponses, livre d'or & liste » (titre, nombre de vœux, afficher ou masquer).
- **Petits mots de la réponse RSVP** : ils sont ajoutés automatiquement au livre d'or (option désactivable).
- **Validation** : par défaut, un message n'apparaît qu'après la validation des mariés. On valide depuis l'application (accueil → « Livre d'or », avec un badge du nombre de messages en attente) ou depuis Invités → Livre d'or dans l'administration. On peut aussi publier directement : Messages & réglages → Livre d'or.
- **Anti-spam** : champ piège invisible pour les robots, délai minimum de saisie, et 5 messages au maximum par heure et par connexion.
- **Shortcodes** : `[wrp_guestbook]` et `[wrp_wishes_carousel count="12"]`.
- **Widgets Elementor** : « Carrousel des vœux (livre d'or) » et « Livre d'or (formulaire + messages) ».

## Application « Espace mariés » (installable sur téléphone)

> Les comptes **Marié(e)** n'ont accès qu'à l'application : l'administration WordPress (`/wp-admin`) les renvoie vers `/espace-maries/`, et la barre d'administration est masquée. L'administrateur garde la main sur l'import CSV, les messages et les réglages.

L'application s'ouvre à l'adresse **`votresite.com/espace-maries/`**. C'est une PWA : elle s'installe sur l'écran d'accueil depuis le navigateur, sans passer par un store.

- **Page de connexion** : avec l'e-mail ou l'identifiant WordPress. On reste connecté sur le téléphone.
- **Mariés** (rôle « Marié(e) »), et aussi l'organisateur·rice et l'administrateur :
  - tableau de bord : compte à rebours, présents, en attente, absents, taux de réponse, derniers petits mots ;
  - liste des invités : recherche, filtres (à inviter, sans réponse, présents, absents, arrivés), onglets par liste pour l'administrateur ;
  - fiche invité : WhatsApp, SMS, e-mail, partager, copier le lien, voir le carton, modifier, supprimer, annuler un passage ;
  - ajout et modification d'invités ;
  - onglet **Équipe** : création d'un accès « Agent d'accueil » en un clic. L'identifiant et le mot de passe s'affichent une fois, avec un message prêt à envoyer par WhatsApp.
- **Équipe d'accueil** (rôle « Agent d'accueil (scan) ») :
  - après connexion, la personne arrive directement sur le scanner, **déjà configuré** (aucune clé à saisir) ;
  - elle n'a aucun accès à la liste des invités ni à l'administration WordPress.
  - chaque personne a **sa propre clé de scanner**. La retirer dans l'onglet Équipe coupe son accès : à la synchronisation suivante, son téléphone est déconnecté et la liste en est effacée ;
  - « Se déconnecter » dans le scanner ferme aussi la session WordPress : le téléphone ne se reconnecte pas tout seul.
- **Installation** :
  - Android / Chrome : bouton « Installer l'application » ;
  - iPhone : Safari → Partager → « Sur l'écran d'accueil » (instructions dans l'application).
- **Hors connexion** : l'application s'ouvre avec la dernière liste enregistrée, en lecture seule, et le scanner fonctionne entièrement.
  - Conseil : ouvrez le scanner une fois avec du réseau avant le jour J pour télécharger la liste.
- L'ancienne adresse du scanner (`/wrp-scanner/`) redirige vers `/espace-maries/scanner/`.
- **Actualisation** :
  - glisser l'écran vers le bas recharge les données ;
  - les données se rafraîchissent aussi automatiquement à chaque retour dans l'application.
- **Mises à jour** :
  - après une mise à jour du plugin, l'application installée détecte la nouvelle version et s'actualise toute seule. Le scanner affiche un bandeau « Nouvelle version ».
  - en secours : Compte → « Actualiser l'application ».
  - les pages de l'application sont exclues des extensions de cache (WP Rocket, LiteSpeed, W3TC, WP Super Cache…).

## Relances des invités sans réponse

- **Message de relance** : à régler dans Messages & réglages, avec un objet d'e-mail, un e-mail et un texte WhatsApp/SMS. Les mêmes variables que l'invitation sont disponibles : `{prenom}`, `{date_limite}`, `{lien}`…
- **Pour un invité** : dans sa fiche, s'il n'a pas répondu, des boutons « Relance WhatsApp », « Relance SMS » et « Relance par e-mail ».
- **Pour tous** : dans l'application, filtre « Sans réponse » → bouton « Relancer les N invités sans réponse ». Il permet d'envoyer :
  - un e-mail groupé à ceux qui ont une adresse ;
  - un WhatsApp ou un SMS, un par un, pour les autres.
- **Dans l'administration** : action groupée « Relancer par e-mail (sans réponse) ».
- **Relance automatique** (facultative) : « nombre de jours avant la date limite ». Un seul e-mail par invité, envoyé automatiquement par WordPress deux fois par jour.
- Chaque relance apparaît dans l'historique de l'invité (🔔).

## Historique des envois

Chaque invité a son historique, visible dans sa fiche (application et administration). On y trouve :
- les invitations envoyées par e-mail (avec échec éventuel) ;
- les messages WhatsApp ou SMS préparés, les liens copiés ou partagés : l'application sait que le message a été ouvert dans WhatsApp ou les SMS, mais ne peut pas confirmer qu'il est réellement parti ;
- le carton envoyé par e-mail ;
- l'ouverture du lien par l'invité (une fois toutes les 6 heures au maximum, sans compter les ouvertures par les mariés) ;
- la réponse présent ou absent ;
- l'arrivée le jour J, avec le nom du scanner.

Chaque événement indique la date et l'auteur : nom du marié, « l'invité » ou « automatique ».

Dans les listes, chaque invité affiche son dernier envoi (« ✉ WhatsApp 2 déc. (×3) ») ou « jamais envoyé ». Pour les envois faits avant la version 1.5, seule la date du premier envoi est connue.

## Capacité du mariage (ex. 300 invités répartis entre les mariés)

Réglages : **Invités → Messages & réglages → Capacité du mariage**.

- **Nombre total d'invités** : par exemple 300. Mettre 0 retire la limite.
- **Ce nombre compte** (des personnes ou des invitations) :
  - les *personnes* (places), où un couple compte pour 2 : c'est le réglage recommandé ;
  - ou les *invitations*, où une fiche compte pour 1.
- **Part de chaque marié** :
  - les deux parts à 0 : partage égal, 150 / 150 ;
  - une seule part remplie : l'autre reçoit le reste, par exemple 180 → 180 / 120.
- **Les invités qui déclinent libèrent leurs places** (option) : le marié peut alors inviter quelqu'un d'autre.

La limite est appliquée partout où les mariés ajoutent ou modifient des invités : dans l'application, dans l'administration et à l'import CSV, où les lignes en trop ne sont pas importées et sont comptées dans le message. On peut toujours réduire des places ou supprimer un invité.

Un invité qui répond lui-même n'est jamais bloqué. Par exemple, s'il avait décliné puis change d'avis, il peut dépasser la limite, et les jauges affichent alors « Dépassé de N ».

Les jauges de remplissage apparaissent :
- dans l'administration, en haut de la liste : total et liste de chaque marié ;
- dans l'application, sur l'accueil ;
- dans le formulaire d'ajout, qui indique les places restantes.

## Formule « application seule » (sans site de mariage)

Cette formule sert aux clients qui ont seulement besoin de gérer leurs invités.

1. Installez WordPress (un sous-domaine suffit, par ex. `client.votredomaine.com`) et le plugin **Wedding RSVP Pass**. Le thème Éternelle n'est pas nécessaire, n'importe quel thème convient.
2. Réglez les permaliens : Réglages → Permaliens → « Titre de la publication ».
3. Dans **Invités → Messages & réglages** :
   - section **Mode du site** : cochez « Application seule » ;
   - section **Livre d'or** : décochez « Activer le livre d'or » ;
   - section **Les mariés** : renseignez les prénoms, la date et le lieu, qui apparaissent dans l'application, les messages et les cartons.
4. Créez les comptes des mariés : Utilisateurs → Ajouter, rôle « Marié(e) ».
5. Envoyez-leur le lien `…/espace-maries/`.

Ce que ça donne :
- toute visite du site renvoie vers l'Espace mariés ;
- les liens de réponse des invités, les cartons QR, le scanner et l'administration continuent de fonctionner ;
- le site n'est plus indexé par les moteurs de recherche et le plan du site est désactivé ;
- le livre d'or disparaît partout : onglet, bandeau et menu de l'application, menu de l'administration, page, carrousel, petits mots RSVP.

## Elementor

Le thème est compatible avec Elementor (gratuit) et Elementor Pro.

- **Pages faites avec Elementor** : elles s'affichent en pleine largeur, sans le titre du thème. Elementor contrôle toute la mise en page. Les modèles « Elementor Canvas » et « Elementor pleine largeur » fonctionnent aussi.
- **Elementor Pro, Theme Builder** : les emplacements En-tête, Pied de page, Article et Archive sont déclarés. Un en-tête ou un pied de page créé dans Elementor remplace celui du thème.
- **Page d'accueil** (Personnaliser → Notre mariage → Couleurs & sections → « Page d'accueil ») :
  - *Automatique* : contenu Elementor si la page d'accueil est faite avec Elementor, sinon les sections du thème ;
  - *Hero animé du thème + contenu Elementor* ;
  - *Sections du thème + contenu Elementor en dessous* ;
  - *Sections du thème uniquement* ou *Elementor uniquement*.
- **Widgets « Éternelle – Mariage »** dans le panneau Elementor :
  - Hero animé (pétales, poussière d'or, monogramme, prénoms animés, compte à rebours) ;
  - Compte à rebours (style clair ou verre) ;
  - Titre décoré (police manuscrite + ornement doré) ;
  - Les mariés, Notre histoire, Programme, Lieu, Galerie, RSVP, Liste de mariage ;
  - Retrouver mon invitation (plugin RSVP).

  Leur contenu vient du Customizer : les prénoms, la date et le lieu sont donc les mêmes partout (site, cartons, e-mails).
- **Couleurs et polices** : le thème désactive les couleurs et polices par défaut d'Elementor (bleu, Roboto) pour que les widgets standard prennent celles du thème. Vous pouvez les réactiver dans Elementor → Réglages.
- **Plugin RSVP** : la page de réponse, le carton et le scanner sont des pages autonomes. Elles fonctionnent pareil avec ou sans Elementor.

## Personnalisation avancée
- Pour remplacer les gabarits du plugin, copiez `templates/rsvp.php`, `invitation.php` ou `scanner.php` dans `votre-theme/wedding-rsvp-pass/`.
- Filtres disponibles : `wrp_settings_defaults`, `wrp_slugs` (changer `/rsvp/`, `/invitation/`…), `wrp_fonts_url`, `eternelle_fonts_url`, `eternelle_sections`.
- Shortcodes : `[wrp_find_invitation]`, `[wrp_countdown]`.

## Bibliothèques incluses
- [qrcode-generator](https://github.com/kazuhikoarase/qrcode-generator) (MIT) : génération des QR codes.
- [jsQR](https://github.com/cozmo/jsQR) (Apache-2.0) : lecture des QR codes quand le navigateur ne propose pas `BarcodeDetector`.
