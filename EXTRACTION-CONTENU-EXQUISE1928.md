# Extraction complète du contenu — L'EXQUISE 1928 (https://exquise1928.com)

Date d'extraction : 2026-12-29  
Source : site public `https://exquise1928.com/` (pages crawlées : accueil, présentation, catalogue/catégories, fiches produits, actualités + détails, galerie, qualité, recrutement, contact)

> Note : cette extraction reprend le contenu **réel** publié sur le site. Aucun produit, parfum, certification ou chiffre n'a été inventé. Les assets clés ont été téléchargés localement dans `assets/images/` et `assets/produits/`.

---

## 1. Identité & coordonnées (footer / contact)

- **Marque** : L'Exquise / EXQUISE 1928
- **Slogan / accroches hero** :
  - « FAITES LE PLEIN DE SAVEURS — Authentique, Naturelle … EXQUISE »
  - « L'INSTANT FRAICHEUR — Pétillante, Saine ... EXQUISE »
  - « SUBMERGEZ VOS SENS »
  - « DEPUIS 90 ANS, QUE DU BONHEUR ! — Douce, Aimante »
- **Adresse** : Desserte n°05 – BP N°959, Zone Industrielle de Chetouane, 13000, Tlemcen – Algérie
- **Téléphone** : +213 (0)43 27 65 21 / 22 / 23 / 24
- **Fax** : +213 (0)43 27 48 85
- **Email** : contact@exquise1928.com
- **Réseaux sociaux** :
  - Facebook : https://www.facebook.com/Lexquise-426333004399846/
  - Twitter/X : https://twitter.com/exquise1928
- **Mention pied de page** : ©2018-2026 L'Exquise (signature agence Naltis présente sur le site actuel)

### Logos / éléments de marque (téléchargés)
- `assets/images/logo.png`
- `assets/images/logo-white2.png`
- `assets/images/logo@2x1.png`
- `assets/images/logo-26.png`
- `assets/images/signature.png` (signature agence, site actuel)
- `assets/images/signature-dark.png` (signature DG sur page présentation)

---

## 2. Navigation / arborescence du site actuel

- Accueil (`index.php`)
- L'exquise (`presentation.php`)
  - Présentation (`presentation.php`)
  - Mot du PDG (`presentation.php#motpdg`)
  - Historique (`presentation.php#historique`)
- Catalogue (`categorie.php`)
  - Sodas (`catalogue.php?id=15`)
  - Sirops (`catalogue.php?id=22`)
  - Fiches produit (`detail_produit.php?id=...`)
- Actualités (`actualites.php`) + détails (`detail_actualite.php?id=...`)
- Divers
  - Galerie (`galerie.php`)
  - Qualité (`qualite.php`)
  - Recrutement (`recrutement.php`)
- Contact (`contact.php`)

---

## 3. Accueil (`index.php`)

### Slider / bannières
1. Image : `ressources/fichiers_produits/fichier_produit_387.jpg` (local: `assets/images/fichier_produit_387.jpg`)  
   Titre : « FAITES LE PLEIN DE SAVEURS »  
   Sous-titre : « Authentique, Naturelle … EXQUISE »
2. Image : `ressources/fichiers_produits/fichier_produit_386.jpg` (local: `assets/images/fichier_produit_386.jpg`)  
   Titre : « L'INSTANT FRAICHEUR »  
   Sous-titre : « Pétillante, Saine ... EXQUISE »
3. Image : `ressources/fichiers_produits/fichier_produit_384.jpg` (local: `assets/images/fichier_produit_384.jpg`)  
   Titre : « SUBMERGEZ VOS SENS »
4. Image : `ressources/fichiers_produits/fichier_produit_388.jpg` (local: `assets/images/fichier_produit_388.jpg`)  
   Titre : « DEPUIS 90 ANS, QUE DU BONHEUR ! »  
   Sous-titre : « Douce, Aimante »

### Bloc « Qui Sommes-nous »
> « C'est depuis presque un siècle que l'entreprise familiale l’EXQUISE se passionne sans limites pour les procédés de fabrication des boissons rafraîchissantes, parvenant ainsi à élaborer des produits d'une grande qualité.
> 
> Ayant débuté avec le volet des boissons gazeuses, l'éventail des produits l'EXQUISE n'a cessé de croitre et s'est enrichi de nouvelles gammes, comme celle des sirops à titre d'exemple.
> 
> Surveillant avec une grande attention l'ensemble du process de fabrication, depuis l'approvisionnement en matières premières jusqu'à la commercialisation des produits finis, le personnel de l'entreprise l'EXQUISE se forme de manière continuelle pour être au diapason des normes internationales actuellement en vigueur.
> 
> A titre indicatif, la qualité de l'eau utilisée constitue une note d'honneur dans la démarche qualité de l'entreprise et est améliorée de façon permanente afin de respecter, au mieux, la santé du consommateur. »

CTA : « Lire plus + » → `presentation.php`

### Bloc « Catalogue »
- Catégorie **Sodas** (`catalogue.php?id=15`) — image `fichier_produit_72.jpg` (local: `assets/images/fichier_produit_72.jpg`)
- Catégorie **Sirops** (`catalogue.php?id=22`) — image `fichier_produit_360.jpg` (local: `assets/images/fichier_produit_360.jpg`)

### Bloc « Actualités » (aperçu accueil)
- 01/01/2023 — « Bonne année 2023 » — « A l'occasion de la nouvelle année, nous vous présentons nos meilleurs voeux de bonheur, santé et réussite »
- 02/12/2018 — « Lancement du nouveau site » — « Désireux de renforcer notre politique de communication, nous renouvellons aujourd'hui notre site Web afin d'être en adéquation avec les nouvelles tendances de la toile... »
- 09/04/2017 — « Participation au salon "Djazagro 2017" » — « Comme chaque année, l'entreprise l'EXQUISE expose ses gammes de produits au salon Djazagro, importante manifestation de .... »
- 05/05/2015 — « Prix du meilleur produit local » — « Très belle journée aujourd'hui consacrant plusieurs années d'effort. Toute l'équipe l'EXQUISE est fière d'avoir hissé ses produits tout en haut de l'échelle nationale de la qualité... »

### Bloc « Qualité » (aperçu accueil)
- **Monitoring du Process** : « Une des forces de la marque l'EXQUISE réside dans le contrôle continu de la production, afin d'être toujours en adéquation avec son label qualité. »
- **Recherche & Développement** : « Toujours en quête d'innovation, l'EXQUISE enrichit constamment sa gamme de produits et développe de nouvelles saveurs pour sa clientèle. »
- **Charte Qualité** : « Afin de se conformer aux exigences internationales de qualité, l'EXQUISE s'est dotée d'une Charte Qualité impliquant tous les départements de l'entreprise. »
- **Satisfaction de la Clientèle** : « Notre leitmotiv est la satisfaction intégrale du Consommateur. À ce titre, l'EXQUISE s'aligne en permanence sur les exigences les plus pointues... »
CTA : « Lire plus + » → `qualite.php`

---

## 4. Présentation (`presentation.php`)

### Titre de page
- « Présentation » / H1 : « Qui Sommes-nous »

### Bloc Présentation (4 piliers)
1. **01. Une marque ...**  
   « Des premiers ateliers de fabrication aux chaînes de production ultra-modernes, l'EXQUISE a eu le temps de devenir une marque à part entière en assimilant tous les progrès enregistrés dans l'élaboration et le conditionnement des boissons rafraîchissantes. »
2. **02. Centenaire...**  
   « C'est depuis presque un siècle, en 1928 précisément, que l'entreprise familiale l’EXQUISE cultive, méthodiquement et sans limites, sa passion pour les procédés de fabrication des boissons rafraîchissantes, qu'elles soient naturelles ou gazeuses. »
3. **03. Authentique...**  
   « L'EXQUISE a toujours été fidèle aux principes sur la base desquels cette marque a été créée : la sélection minutieuse des ingrédients de départ, l'upgrade régulier des technologies de fabrication, la poursuite permanente des objectifs de qualité et enfin le respect scrupuleux des normes sanitaires. »
4. **04. Dynamique !**  
   « Avec pas moins de quatre catégories de boissons et une expérience de fabrication cultivée depuis trois générations, l’EXQUISE s’octroie aujourd'hui une position "patrimoniale" dans le cœur des algériens. Fêtes, évènements, rencontres; cette marque subsiste et égaye toujours notre quotidien. »

### Chiffres clés affichés (tels que publiés sur le site)
- **155** Employés
- **50** Représentants commerciaux
- **90** Années d'expérience
- **2** Gammes de produits
> ⚠️ À vérifier avec l'entreprise avant réutilisation en refonte (le texte mentionne aussi « quatre catégories de boissons » alors que le compteur affiche « 2 Gammes de produits » / le catalogue public montre 2 catégories).

### Mot du PDG
> « Il existe des noms qui marquent l'histoire... Feu Larbi RAHMOUN en fait partie. Parti jeune à l'aventure, sur les terres ibériques, son dévolu se porta sur les boissons gazeuses. Il décida alors de travailler dans ce secteur de l'industrie et fût très attentif aux procédés de fabrication et de gestion alors appliqués.
> 
> Il put ainsi, dès son retour d’Espagne, créer la première limonaderie d’Algérie, et ce, en mars 1928; avec l'aide de son associé, M. Djillali KHEDIM, il développa graduellement des processus industriels ingénieux et très efficaces.
> 
> En 1951, Feu Larbi RAHMOUN, dépose la marque L’EXQUISE. ce qui annonce un nouvel élan pour la société RAHMOUN & Fils. Cette entreprise va alors connaître plusieurs générations de dirigeants qui resteront tous fidèles aux principes et aux valeurs légués par Feu Larbi RAHMOUN : Sérieux, Savoir-faire et Innovation; en ligne de mire, une qualité optimale pour la plus grande satisfaction des consommateurs. »

Signature : « Directeur général » (image signature : `images/signature-dark.png`)

### Historique
1. **01. Origines ...**  
   « De retour d'Espagne où il a acquis une grande expérience en tant que responsable dans une fabrique de boissons, Larbi Rahmoun crée avec Djilali Khédim en mars 1928 la première fabrique algérienne de boissons. A partir des fruits provenant des vergers de leur région, celle de Tlemcen, ils mettent au point des boissons et des liqueurs qu'ils distribuent à l'occasion des fêtes organisées par leurs connaissances qui vont montrer un engouement de plus en plus prononcé pour ces boissons. »
2. **02. Une marque naît ...**  
   « Fort de ce premier "succès", M. Larbi Rahmoun, en autodidacte avéré, développe un ingénieux système dit « de la cloche » qui lui permet, à partir de carbure, de fabriquer du gaz dioxyde de carbone. Ainsi, démarre la fabrication des boissons gazeuses "l'EXQUISE".  
   Après des années de production, M. Larbi Rahmoun crée en 1951 la société Larbi Rahmoun et fils, laquelle se doter dès 1956 d'une première ligne de production automatisée. La marque "L'EXQUISE" est ensuite déposée. »
3. **03. Difficultés du parcours ...**  
   « Même si l'une des plus grandes difficultés de l'entreprise a été de se retrouver seule au début sur un marché colonial dictatorial, d'autres obstacles l'attendaient. Ainsi, dans les années 70, la période de monopole qui caractérise l'économie du pays freine l'essor de l'entreprise et lui fait vivre une des périodes les plus difficiles de son existence.  
   Plusieurs de ses associés, notamment Abdelkrim et Mustapha Rahmoun, ont du partir. Le dernier fils Rahmoun, Djilali, racheta leurs parts et créa la nouvelle société Djilali Rahmoun & fils en confiant à ses enfants Otmane la gérance, Réda le département "process" et Amine le département "commercial". »
4. **04. Croissance & Développement ...**  
   « Cette jeune et nouvelle équipe innove, notamment par un emballage new look. Sur ce point, elle assure son indépendance en important elle même ses emballages.  
   Par la suite, la société s'installe au niveau de la zone industrielle et décuple ses effectifs, lesquels passent de 11 à 150 employés. Elle investit également dans des procédés technologiques modernes.  
   Aujourd'hui encore, les dirigeants comme les employés de cette entreprise livrent une lutte sans merci pour sauvegarder cette identité qui fait partie intégrante du patrimoine culturel algérien : "L'EXQUISE". »

---

## 5. Catalogue / Produits

### Catégories (confirmées sur le site)
- **Sodas** (`catalogue.php?id=15`) — image catégorie : `fichier_produit_72.jpg`
- **Sirops** (`catalogue.php?id=22`) — image catégorie : `fichier_produit_360.jpg`

### 5.1 Sodas (9 produits)

| Produit | ID | Description (site) | Formats / conditionnements (fiche) | Images format (local) | Texte/poème fiche |
|---|---:|---|---|---|---|
| Soda Ananas | 27 | « Exotique, fruitée et intense, l'EXQUISE Ananas vous procurera une sentation inoubliable à l'image de celles d'un voyage, à la découverte des merveilles des tropiques. Grâce à un mélange d’eau pétillante et de concentré d'ananas, cette boisson vous procurera un moment de douceur inoubliable et egayera vos évènements festifs. » | Bouteille PET 33cl; Bouteille PET 1L; Bouteille PET 2L | `fichier_produit_394.jpg`, `fichier_produit_389.jpg`, `fichier_produit_393.png` | « Une Saveur / Même si l'ananas ne pousse pas sur des arbres... » |
| Soda Fraise | 28 | « D'un goût succulent, cette limonade rappelera à vos papilles la douceur des fruits rouges et vous fera vivre le bonheur de retrouver le printemps après un hiver froid. Savourer bien frais !  » | Bouteille PET 33cl; Bouteille PET 1L; Bouteille PET 2L | `fichier_produit_285.jpg`, `fichier_produit_259.jpg`, `fichier_produit_260.jpg` | « C'est le Printemps ! » |
| Soda Bitter | 33 | « Cette concoction à base d’armoise s’est vue transformée au fil du temps grâce au savoir-faire de la maison et constitue aujourd'hui un incontournable pour les amateurs d’amertume. S'hydrater devient un réel plaisir ! » | Bouteille PET 33cl; Bouteille PET 1L; Bouteille PET 2L | `fichier_produit_267.jpg`, `fichier_produit_268.jpg`, `fichier_produit_244.png` | « Amertume...Quand tu nous tiens ! » |
| Soda Cassis | 91 | « Vu sa teneur en vitamines, le cassis est excellent pour la santé ! Grâce à un mélange ingénieux d'eau gazeuze et de cassis, l'EXQUISE Cassis vous offrira un moment unique de détente. » | Bouteille PET 33cl; Bouteille PET 1L; Bouteille PET 2L | `fichier_produit_270.jpg`, `fichier_produit_271.jpg`, `fichier_produit_286.png` | « Le Cassis en Fête ! » |
| Soda Orange | 31 | « Classique et indémodable, méditerranéenne de surcroît, cette boisson est intimement lié à l’identité gustative de l’EXQUISE. Désaltérante et intense, elle repose sur un mélange unique d'agrumes et d'eau pétillante. A savourer très frais ! » | Bouteille PET 33cl; Bouteille PET 1L; Bouteille PET 2L | `fichier_produit_273.jpg`, `fichier_produit_274.jpg`, `fichier_produit_275.png` | « L'Orange de mon Enfance ! » |
| Soda Citron | 29 | « Une boisson pétillante, idéale pour se désaltérer à tout moment de la journée. De l'eau gazéifiée, un arôme unique de citron et c'est parti pour une expérience gustative unique et intense.  » | Bouteille PET 33cl; Bouteille PET 1L; Bouteille PET 2L | `fichier_produit_276.jpg`, `fichier_produit_277.jpg`, `fichier_produit_278.png` | « Des Rayons de Citron ! » |
| Soda Nature | 30 | « Artisanal, concocté à base d’extrait naturel de citron et d'eau pétillante, ce soda regagne son titre de noblesse à chaque fois qu'il est servi bien frais.  » | Bouteille PET 33cl; Bouteille PET 1L; Bouteille PET 2L | `fichier_produit_279.jpg`, `fichier_produit_280.jpg`, `fichier_produit_281.png` | « La Nature dans tous ses Etats » |
| Soda Pomme Rouge | 32 | « Tirant ses origines du cidre, cette boisson gazéifiée à base d’extraits naturels de pomme fait les beaux jours des foyers algériens. A consommer très frais ! » | Bouteille PET 33cl; Bouteille PET 1L; Bouteille PET 2L | `fichier_produit_261.jpg`, `fichier_produit_262.jpg`, `fichier_produit_263.jpg` | « Hymne à la Pomme Rouge » |
| Soda Pomme Verte | 34 | « Avec un arôme issu d’une sélection de belles pommes vertes, ce soda, léger et goûteux, vous offrira des sensations intemporelles et apportera un juste équilibre alliant fraîcheur et hydratation. » | Bouteille PET 33cl; Bouteille PET 1L; Bouteille PET 2L | `fichier_produit_282.jpg`, `fichier_produit_283.jpg`, `fichier_produit_287.jpg` | « Aux Délices de l'Automne ! » |

### 5.2 Sirops (11 produits)

| Produit | ID | Description (site) | Formats / conditionnements (fiche) | Images format (local) | Texte/poème fiche |
|---|---:|---|---|---|---|
| Sirop Anis | 38 | « Connue pour ses vertus stimulantes, cette plante s’est vue transformée, au fil des ans et sous l'exercice du savoir-faire l’EXQUISE, en un nectar subtil et désaltérant. » | Bouteille en verre 75cl; Bouteille en plastique 0,9L | `fichier_produit_329.jpg`, `fichier_produit_330.jpg` | « Un Fruit venu de Chine » |
| Sirop Cassis | 39 | « Le cassis est un aromate prisé et un allié phytothérapeutique. Ses magnifiques baies, méticuleusement sélectionnées, servent les extraits naturels utilisés dans la boisson Cassis de l’EXQUISE. » | Bouteille en verre 1L; Bouteille en plastique 0,9L | `fichier_produit_331.jpg`, `fichier_produit_332.jpg` | « Le Cassis en Fête ! » |
| Sirop Citron | 40 | « A la base d'une citronnade idéale pour se désaltérer pendant les longues journées de l’été, ce sirop est un porte étendard de la marque l'EXQUISE et a pu pérenniser son identité gustative.  » | Bouteille en verre 1L; Bouteille en plastique 0,9L | `fichier_produit_333.jpg`, `fichier_produit_334.jpg` | « Des Rayons de Citron ! » |
| Sirop Fraise | 41 | « Goût fruité exclusivement à la fraise, ce sirop vous rappellera la douceur des fruits rouges grâce à sa combinaison d'ingrédients finement préparée. À savourer bien frais ! » | Bouteille en verre 1L; Bouteille en plastique 0,9L | `fichier_produit_335.jpg`, `fichier_produit_350.jpg` | « C'est le Printemps ! » |
| Sirop Grenadine | 116 | « Excellent antioxydant et un allié santé majeur, L'exquise retranscrit grâce à ce fruit du paradis un sirop d'une rare finesse qui a fait les beaux jours des connaisseurs, à savourer bien frais  » | Bouteille en verre 1L; Bouteille en plastique 0,9L | `fichier_produit_336.jpg`, `fichier_produit_337.jpg` | (poème sans titre) |
| Sirop Menthe | 117 | « Ce sirop est un hymne au classicisme dans l'histoire du sirop, macéré depuis la menthe fraîche, son "petit lissé" est un régal quand allongé dans de l'eau pétillante, à déguster sans modération.   » | Bouteille en verre 1L; Bouteille en plastique 0,9L | `fichier_produit_338.jpg`, `fichier_produit_339.jpg` | (poème sans titre) |
| Sirop Orange | 118 | « Classique et indémodable, méditerranéenne de surcroît, cette boisson est intimement lié à l’identité gustative de l’EXQUISE. Désaltérante et intense, elle repose sur un mélange unique d'agrumes. À diluer impérativement dans de l'eau pétillante très fraîche ! » | Bouteille en verre 1L; Bouteille en plastique 0,9L | `fichier_produit_340.jpg`, `fichier_produit_341.jpg` | (poème sans titre) |
| Sirop Pêche | 119 | « La pêche par sa peau veloutée et sa chair jaune et riche en saveur chantent l’été et confèrent une boisson délicieuse que l'exquise perfectionne en sirop. À siroter lentement et surtout très frais   » | Bouteille en verre 1L; Bouteille en plastique 0,9L | `fichier_produit_342.jpg`, `fichier_produit_343.jpg` | (poème sans titre) |
| Sirop Pomme Verte | 137 | « Son arôme est issu d’une sélection de belles pommes vertes, d'une excellente texture et goûteux de prime abord, ce sirop vous apportera son juste équilibre une fois dilué dans de l'eau pétillante fraîche » | Bouteille en verre 1L; Bouteille en Plastique 0,9L | `fichier_produit_344.jpg`, `fichier_produit_345.jpg` | (poème sans titre) |
| Sirop Cerise | 138 | « Tlemcen "Ville des cerises", bennie d'une variété de ce fruit charnu d'une rare richesse ; L'exquise vous abreuve au biais de son sirop une boisson d'une rare délicatesse, à diluer dans une eau pétillante très fraîche   » | Bouteille en verre 1L; Bouteille en plastique 0,9L | `fichier_produit_346.jpg`, `fichier_produit_347.jpg` | (poème sans titre) |
| Sirop Framboise | 139 | « Ce fruit rouge très prisé pour son goût très singulie aux vertues anti-oxydantes est un allié de poids pour vos desserts et boissons. L’Exquise au biais de son sirop a su en magnifier son arôme, l'essayer c'est l'adopter » | Bouteille en plastique 0,9L (seul format affiché) | `fichier_produit_348.jpg` | (poème sans titre) |

---

## 6. Actualités (`actualites.php`)

1. **Bonne année 2023** — Dimanche 01 Janvier 2023 (id=156)  
   Image : `fichier_produit_355.jpg`  
   Texte : « A l'occasion de la nouvelle année, nous vous présentons nos meilleurs voeux de bonheur, santé et réussite »
2. **Lancement du nouveau site** — Dimanche 02 Décembre 2018 (id=47)  
   Image : `fichier_produit_17.jpg`  
   Texte (liste) : « Désireux de renforcer notre politique de communication, nous renouvellons aujourd'hui notre site Web afin d'être en adéquation avec les nouvelles tendances de la toile... »  
   Texte (détail) : « L'entreprise L'EXQUISE est fière de vous accueillir sur cette nouvelle plate-forme web, à l'occasion de la célébration des 90 ans de son existence. Vous pourrez y découvrir nos derniers produits, nos points de vente ainsi que nous contacter à n'importe quel moment. »  
   Galerie détail : `fichier_produit_38.jpg`, `fichier_produit_37.jpg`, `fichier_produit_39.jpg`, `fichier_produit_40.jpg`
3. **Participation au salon "Djazagro 2017"** — Dimanche 09 Avril 2017 (id=61)  
   Image : `fichier_produit_15.jpg`  
   Texte (détail) : « Le Salon Djazagro constitue un évènement important pour tous les professionnels activant dans le secteur de l'industrie agro-alimentaire en Algérie. C'est à ce titre que l'entreprise l'EXQUISE y a exposé son éventail de produits ainsi que ses dernières innovations. »
4. **Prix du meilleur produit local** — Mardi 05 Mai 2015 (id=46)  
   Image : `fichier_produit_9.jpg`  
   Texte (détail) : « M. Otmane Rahmoun, PDG de l'entreprise l'EXQUISE, reçoit le prix du meilleur produit local de la part du représentant du Ministre de l'Industrie. »

---

## 7. Galerie (`galerie.php`)

Albums / catégories :
- **Foire Koudia Avril 2018** : `fichier_produit_56.jpg`, `57.jpg`, `58.jpg`, `59.jpg`, `60.jpg`, `61.jpg`
- **Foire Décembre 2016** : `fichier_produit_52.jpeg`, `53.jpg`, `54.jpg`, `55.jpg`
- **Souvenez-vous** : `fichier_produit_366.jpg`, `362.jpg`, `364.jpg`, `375.jpg`, `370.jpg`, `371.jpg`, `372.jpg`, `373.jpg`, `374.jpg`, `376.jpg`

(Toutes téléchargées dans `assets/produits/`.)

---

## 8. Qualité (`qualite.php`)

### Titre
- « La qualité professionnelle pour vous » / H1 « Qualité »

### Bloc 1 — « Un Savoir-Faire Transmis de Père en Fils »
« Depuis plusieurs générations, la marque l'EXQUISE cultive lentement sa notoriété au sein de la société algérienne et adapte ses procédés de fabrication aux dernières technologies de l'industrie agro-alimentaire. Cela étant, l'EXQUISE met un point d'honneur à mettre ces technologies au service du bien-être du consommateur tout en respectant mère Nature qui nous a gratifié de tant de bienfaits... »

Images : `images/brochure-1.jpg`, `images/brochure-2.jpg`, `images/brochure-3.jpg` (téléchargées)

### Bloc 2 — « Le Traitement de L'eau : Pierre Angulaire du Process »
« L'EXQUISE accorde un soin particulier à la qualité de l'eau utilisée dans le process de fabrication de ses boissons. Corps naturel incolore et inodore, l'eau constitue l'élément majoritaire dans toute boisson gazeuse.
C'est pour cette raison que l'EXQUISE a choisi d'assurer son indépendance vis à vis de l'approvisionnement en cette matière très précieuse.
En la puisant directement dans une nappe phréatique située à 260m de profondeur et indemne de toute pollution, l'EXQUISE assure une qualité indétrônable à ses produits. 
Même si cette eau est à la base très sélecte, elle est quand même soumise à différents procédures de traitement visant à éliminer d'éventuelles matières en suspension, diminuer son alcalinité et enfin détruire les agents pathogènes qui pourraient s'y trouver.  
Ce suivi sanitaire permanent et exceptionnel, garantit sa qualité et sa conformité par rapport aux directives normatives nationales et internationales. »

### Bloc 3 — HACCP
- Logo HACCP : `images/haccp-logo.png`
- Texte : « L'EXQUISE a décidé de s'engager dans la procédure HACCP (Hazard Analysis and Critical Control Points), qui est un système de gestion de la qualité alimentaire conçu pour garantir la sécurité des aliments et contrôler la qualité de l'eau, ceci afin d’apporter le meilleur de ses boissons à ses consommateurs et leur offrir une qualité irréprochable. »
- Image : `images/portfolio-detail-img-3.png`

> ⚠️ Le site indique un « engagement dans la procédure HACCP ». Ne pas transformer cela en « certification obtenue » sans validation explicite de l'entreprise.

---

## 9. Recrutement (`recrutement.php`)

- Titre : « Offres d'emploi » / H1 « Recrutement »
- Formulaire (champs observés) : choix d'un poste (liste déroulante), pays (liste), lettre de motivation, CV (upload, obligatoire *), bouton « Postuler »
- Aucune offre d'emploi spécifique publiée sur la page au moment de l'extraction.

---

## 10. Contact (`contact.php`)

- Titre : « Nous joindre » / H1 « Contact »
- Texte d'intro : « Nos équipes sont à votre disposition pour répondre à vos questions. N'hésitez pas à nous contacter. »
- Coordonnées affichées (avec icônes images `fichier_produit_48/50/51.jpg`) :
  - Adresse : Desserte n°05 – BP N°959, Zone Industrielle de Chetouane, 13000, Tlemcen – Algérie
  - Téléphone : +213 (0)43 27 65 21 / 22 / 23 / 24
  - Email : contact@exquise1928.com
- Formulaire : champs nom/prénom/email/téléphone/pays/message (structure observée) + bouton « Envoyer »
- Carte/localisation : non intégrée de manière exploitable dans le contenu texte extrait (à prévoir en refonte avec Google Maps pointant sur Zone Industrielle de Chetouane, Tlemcen).

---

## 11. Inventaire médias (URLs source)

### Images structure/branding
- https://exquise1928.com/images/logo.png
- https://exquise1928.com/images/logo-white2.png
- https://exquise1928.com/images/logo@2x1.png
- https://exquise1928.com/images/logo-26.png
- https://exquise1928.com/images/signature.png
- https://exquise1928.com/images/signature-dark.png
- https://exquise1928.com/images/brochure-1.jpg
- https://exquise1928.com/images/brochure-2.jpg
- https://exquise1928.com/images/brochure-3.jpg
- https://exquise1928.com/images/haccp-logo.png
- https://exquise1928.com/images/portfolio-detail-img-3.png

### Images produits/galerie/slider/actualités (hébergées sous `ressources/fichiers_produits/`)
- Slider : 387, 386, 384, 388
- Catégories : 72 (Sodas), 360 (Sirops)
- Actualités : 355, 17, 15, 9, 38, 37, 39, 40
- Galerie : 56,57,58,59,60,61,52,53,54,55,366,362,364,375,370,371,372,373,374,376
- Contact icônes : 48, 50, 51
- Produits (formats) : 244,259,260,261,262,263,267,268,270,271,273,274,275,276,277,278,279,280,281,282,283,285,286,287,329,330,331,332,333,334,335,336,337,338,339,340,341,342,343,344,345,346,347,348,350,389,393,394 (+ autres sur le serveur)

> Base URL images produits : `https://exquise1928.com/ressources/fichiers_produits/fichier_produit_{ID}.{jpg|png|jpeg}`

---

## 12. Points d'attention pour la refonte (fidélité contenu)

- Conserver le **logo officiel** et les éléments authentiques (1928, histoire RAHMOUN/KHEDIM, Tlemcen).
- Ne pas transformer le site en e-commerce (non demandé).
- Ne pas inventer de produits/parfums/certifications/chiffres. 
- Incohérences à clarifier avec le client : « quatre catégories de boissons » (texte) vs « 2 Gammes de produits » (compteur) vs 2 catégories publiques (Sodas/Sirops).
- HACCP : formulé comme « engagement dans la procédure » sur le site actuel — à valider le wording exact.
- Le formulaire recrutement/contact du site actuel est basique ; la refonte peut améliorer l'UX sans inventer de process backend non confirmé.
- Dates actualités anciennes (2015–2023) : garder en archive, prévoir une section actualités facile à mettre à jour.
- Langues cibles refonte : FR / AR / EN (le site actuel est principalement FR).

---

## 13. Fichiers locaux générés

- `EXTRACTION-CONTENU-EXQUISE1928.md` (ce document)
- `assets/images/` — logos, hero, brochures/qualité, HACCP, images catégories/news/contact
- `assets/produits/` — images galerie + images formats produits extraites des fiches
