# Grace SARL - Site React

Site web moderne de Grace SARL, entreprise multisectorielle basée à Nosy Be, Madagascar, développé avec React et Vite.

## 🚀 Démarrage

### Prérequis
- Node.js (version 16 ou supérieure)
- npm ou yarn

### Installation

1. Clonez ce repository :
```bash
git clone [repository-url]
cd grace-sarl-react
```

2. Installez les dépendances :
```bash
npm install
```

3. Démarrez le serveur de développement :
```bash
npm run dev
```

Le site sera disponible à l'adresse `http://localhost:3000`.

## 📦 Construction

Pour créer une version de production :

```bash
npm run build
```

Les fichiers construits seront dans le dossier `dist`.

## 🏗️ Structure du Projet

```
src/
├── components/          # Composants React
│   ├── Navbar.jsx      # Barre de navigation
│   ├── Hero.jsx        # Section hero
│   ├── About.jsx       # Section à propos
│   ├── Stats.jsx       # Section statistiques
│   ├── Activities.jsx  # Section activités
│   ├── Invest.jsx      # Section investissement
│   ├── Partners.jsx    # Section partenaires
│   ├── Team.jsx        # Section équipe
│   ├── News.jsx        # Section actualités
│   ├── Contact.jsx     # Section contact
│   ├── Footer.jsx      # Pied de page
│   ├── Preloader.jsx   # Écran de chargement
│   ├── ScrollProgress.jsx # Barre de progression
│   └── Particles.jsx  # Particules animées
├── App.jsx             # Composant principal
├── main.jsx           # Point d'entrée
├── index.css          # Styles globaux
├── components.css     # Styles des composants
├── animations.js      # Animations avancées
└── useAnimations.js   # Hook pour les animations
```

## ✨ Fonctionnalités

### 🎨 Design & Thème
- **Thème Sombre/Clair** : Basculement entre thèmes avec persistance locale
- **Design Responsive** : Adaptation parfaite sur mobile, tablette et desktop
- **Animations Fluides** : Transitions et micro-interactions soignées
- **Typographie Professionnelle** : Polices DM Sans et DM Serif Display

### 🎯 Sections
- **Hero** : Introduction percutante avec animation de texte
- **À Propos** : Présentation de l'entreprise et valeurs
- **Statistiques** : Chiffres clés avec animations
- **Activités** : Présentation des secteurs d'activité
- **Investissement** : Opportunités d'investissement
- **Partenaires** : Logo des partenaires
- **Équipe** : Présentation de l'équipe
- **Actualités** : Dernières nouvelles
- **Contact** : Formulaire interactif et coordonnées

### ⚡ Interactions
- **Navigation Fluide** : Scroll smooth entre sections
- **Effet Parallaxe** : Mouvements de background au scroll
- **Cartes 3D** : Effet de tilt sur les cartes au survol
- **Animations au Scroll** : Révélation progressive des éléments
- **Curseur Personnalisé** : Sur desktop uniquement
- **Particules Flottantes** : Animation subtile dans le hero

### 🛠️ Technique
- **React 18** : Dernière version de React
- **Vite** : Build tool ultra-rapide
- **CSS Moderne** : Variables CSS, Grid, Flexbox
- **Performance** : Optimisation des animations et du chargement

## 🎨 Personnalisation

### Couleurs
Les couleurs sont définies dans `src/index.css` avec les variables CSS :
- `--green` : Couleur principale (#1E7F5C)
- `--green-light` : Variante claire
- `--green-deep` : Variante foncée

### Thèmes
Les thèmes sont gérés via les attributs `data-theme` :
- `data-theme="dark"` : Thème sombre (par défaut)
- `data-theme="light"` : Thème clair

## 📱 Responsive

Le site est optimisé pour :
- **Mobile** : < 768px
- **Tablette** : 768px - 1024px  
- **Desktop** : > 1024px

## 🚀 Déploiement

### Netlify
1. Connectez votre repository GitHub
2. Configurez les commandes de build :
   - Build command: `npm run build`
   - Publish directory: `dist`

### Vercel
1. Importez votre projet
2. Vercel détectera automatiquement la configuration Vite

### Autres
Le dossier `dist` contient tous les fichiers nécessaires pour le déploiement sur n'importe quel serveur web.

## 🤝 Contribuer

1. Fork le projet
2. Créez une branche (`git checkout -b feature/nouvelle-fonctionnalite`)
3. Committez vos changements (`git commit -am 'Ajout nouvelle fonctionnalité'`)
4. Push sur la branche (`git push origin feature/nouvelle-fonctionnalite`)
5. Créez une Pull Request

## 📄 Licence

Ce projet est la propriété de Grace SARL.

---

**Grace SARL** - Investir dans le développement durable de Nosy Be 🌍
