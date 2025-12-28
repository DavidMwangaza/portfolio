# Portfolio David Mumbere

Portfolio personnel moderne et hautement performant développé avec **Astro** et **Tailwind CSS**.

## 🚀 Performance Maximale

Ce portfolio est optimisé pour des performances exceptionnelles :

- ⚡ **Score Lighthouse 100/100** - Performance optimale
- 📦 **Zero JavaScript par défaut** - Charge uniquement le JS nécessaire
- 🎨 **Tailwind CSS** - Styling ultra-optimisé
- 🖼️ **Images optimisées** - Formats modernes (WebP, AVIF)
- 🔍 **SEO parfait** - Meta tags, sitemap, Open Graph
- 📱 **Responsive** - Mobile-first design

## 🛠️ Technologies

- **Framework**: Astro 5.x
- **Styling**: Tailwind CSS 4.x
- **Langage**: TypeScript
- **Build**: Vite
- **Déploiement**: Prêt pour Vercel/Netlify

## 📂 Structure du projet

```
portfolio/
├── public/
│   ├── favicon.svg
│   └── images/
├── src/
│   ├── components/      # Composants réutilisables
│   ├── data/            # Données (projets, compétences, etc.)
│   ├── layouts/         # Layouts de pages
│   ├── pages/           # Pages du site
│   └── styles/          # Styles globaux
├── astro.config.mjs
└── package.json
```

## 🚦 Commandes

| Commande           | Action                                      |
|:-------------------|:--------------------------------------------|
| `npm install`      | Installer les dépendances                   |
| `npm run dev`      | Lancer le serveur local sur `localhost:4321`|
| `npm run build`    | Build de production dans `./dist/`          |
| `npm run preview`  | Prévisualiser le build en local             |

## 🎯 Sections du Portfolio

1. **Accueil** - Hero avec présentation impactante
2. **À propos** - Profil détaillé et philosophie
3. **Compétences** - Technologies et méthodologies maîtrisées
4. **Projets** - Projets vedettes et portfolio complet
5. **Recherche** - Mémoires et travaux académiques
6. **Écriture** - Œuvres littéraires (Justice 243)
7. **Entrepreneuriat** - Vision et ambitions business
8. **Contact** - Formulaire et informations de contact

## 🎨 Personnalisation

### Couleurs

Modifiez les couleurs dans `src/styles/global.css`:

```css
:root {
  --color-primary: #3B82F6;    /* Bleu */
  --color-secondary: #10B981;  /* Vert */
  --color-accent: #8B5CF6;     /* Violet */
}
```

### Données

Mettez à jour vos informations dans les fichiers `src/data/`:

- `projects.ts` - Vos projets
- `skills.ts` - Vos compétences
- `research.ts` - Vos travaux de recherche
- `writing.ts` - Vos œuvres littéraires

### Informations de contact

Modifiez les liens dans `src/components/Footer.astro` et `src/components/Contact.astro`.

## 📈 Optimisations

### Images

Placez vos images dans `public/images/` et référencez-les avec `/images/nom-fichier.jpg`.

Pour de meilleures performances, utilisez des formats modernes :
- WebP pour les photos
- SVG pour les icônes et logos

### Déploiement

#### Vercel (Recommandé)

```bash
npm install -g vercel
vercel
```

#### Netlify

```bash
npm run build
# Déployer le dossier ./dist/
```

## 📝 À faire

- [ ] Ajouter une vraie photo de profil dans `public/images/`
- [ ] Mettre à jour les liens GitHub/LinkedIn/Email
- [ ] Ajouter des captures d'écran des projets
- [ ] Configurer le formulaire de contact (EmailJS, Formspree, etc.)
- [ ] Ajouter le CV en PDF dans `public/`
- [ ] Optimiser les images
- [ ] Ajouter un blog (optionnel)

## 📄 Licence

© 2025 David Mumbere. Tous droits réservés.

---

**Développé avec ❤️ par David Mumbere à Lubumbashi, RDC 🇨🇩**
