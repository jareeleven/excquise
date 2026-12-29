# L'EXQUISE 1928 — Refonte Premium

Refonte complète du site [exquise1928.com](https://exquise1928.com) (marque de boissons & sirops, Tlemcen, Algérie).

## Contenu du dépôt

- **Site statique (démo premium)** : `index.html`, `produits.html`, `histoire.html`, `contact.html`, `styles.css`, `app.js`
- **Assets extraits** : `assets/images/`, `assets/produits/`
- **Extraction contenu source** : `EXTRACTION-CONTENU-EXQUISE1928.md`
- **Thème WordPress (contrôle total admin)** : `wp-theme/exquise-1928/`

## Site statique (aperçu)
Ouvrir `index.html` dans un navigateur (ou via un serveur local).

Fonctionnalités :
- Intro logo animée au chargement (accueil)
- Animations bulles/fizz (canvas hero + hover cartes produits)
- Cartes produits premium avec vraies photos
- Pages : Accueil, Produits, Histoire, Contact
- Bouton WhatsApp flottant
- Switch langue FR/AR/EN (UI)
- Responsive

## Thème WordPress (`wp-theme/exquise-1928`)

### Installation
1. Copier le dossier `wp-theme/exquise-1928` dans `wp-content/themes/`
2. Activer le thème dans **Apparence > Thèmes**
3. Aller dans **Apparence > Personnaliser > L'EXQUISE 1928 — Réglages du site**

### Réglages admin (Customizer) — contrôle total
- **Identité & WhatsApp** : numéro WhatsApp, libellé, CTA header
- **Couleurs & Thème** : or, accent, fond sombre, fond clair
- **Accueil — Hero** : textes + 4 images slider
- **Accueil — Bloc Marque** : titres, textes, image, badge
- **Accueil — Savoir-faire** : titres, 3 blocs texte, 3 images
- **Contact & Coordonnées** : adresse, tél, fax, email, carte
- **Réseaux sociaux** : Facebook, X, Instagram, LinkedIn
- **Routage des emails** : destinataire par type de demande (info/partenariat/recrutement/autre) + préfixe sujet
- **Footer** : slogan, copyright, mention

### Produits & Gammes (admin)
- Menu **Produits (Boissons)** : ajouter/modifier les produits (titre, image mise en avant, description, saveur, formats, couleur accent, ordre, affichage accueil)
- Taxonomie **Gammes** : Sodas, Sirops (ou autres gammes)
- Le front affiche automatiquement les produits par gamme (fallback statique si aucun produit)

### Pages WordPress à créer
- Accueil (réglée comme page d'accueil statique)
- Nos Produits (modèle : *Nos Produits (Exquise)*) — slug `nos-produits`
- Contact (modèle : *Contact (Exquise)*) — slug `contact`
- Notre Histoire (page standard ou modèle) — slug `notre-histoire`

### Routage des emails (formulaire)
- Le formulaire `[exquise_contact_form]` route les messages selon le sujet vers l'email configuré dans le Customizer.
- Log des messages consultable dans **Messages Contact** (admin).
- Envoi via `wp_mail()` (compatible SMTP/SendGrid/Resend via plugin SMTP).

## Contenu réel extrait
Tout le contenu (textes, produits, coordonnées, images) provient du site actuel exquise1928.com. Aucune donnée inventée.
