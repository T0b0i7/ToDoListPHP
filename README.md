# 🌈 Liste de Tâches Magique

## ✨ Vue d'ensemble
Une application web magique de gestion de tâches, conçue pour apporter de la joie dans l'organisation quotidienne ! 
Développée avec amour en utilisant PHP et enrichie d'effets visuels enchanteurs.

## 🎯 Fonctionnalités Magiques
- ✨ Création de tâches avec effets magiques
- 🌈 Interface interactive et colorée
- 🎊 Célébration avec confettis à chaque tâche accomplie
- 🌨️ Effets météo animés (neige et pluie)
- 📱 Design responsive adapté à tous les écrans
- 🎵 Effets sonores ludiques
- 🌟 Animations douces et fluides

## 🛠️ Technologies
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **Backend**: PHP 8+, MySQL
- **Animations**: JavaScript, jQuery
- **Effets**: Canvas Confetti, CSS Animations
- **Icons**: Font Awesome 6

## 🚀 Installation

### Prérequis
- XAMPP/WAMP/MAMP
- PHP 7.4+
- MySQL 5.7+

### Configuration Base de Données
```sql
CREATE DATABASE todo_list;
USE todo_list;

CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    status ENUM('pending', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium'
);
```

### Structure des Fichiers
```
ToDoListPHP/
├── assets/
│   ├── css/
│   │   └── styles.css
│   └── js/
│       └── scripts.js
├── includes/
│   ├── config.php
│   └── functions.php
├── templates/
│   ├── header.php
│   └── footer.php
└── index.php
```

## 🎨 Personnalisation
1. Modifiez `assets/css/styles.css` pour les styles
2. Ajustez `assets/js/scripts.js` pour les animations
3. Configurez les effets dans `weather-effects.js`

## 💫 Caractéristiques Spéciales
- 🎨 Thème dynamique changeant selon l'heure
- 🌈 Animations arc-en-ciel
- 🎵 Sons interactifs
- 🌧️ Effets météo changeants
- ⭐ Système de récompenses

## 🌟 Créé avec Passion par
**ABATTI EUCHER**
- 💼 Développeur Fullstack
- 🎨 UI/UX Designer
- 🚀 Passionné de Créativité

## 📞 Contact
- 📧 Email: [abattieucher@gmail.com]
- 
- 🌐 Portfolio: [https://github.com/T0b0i7]

## 📝 License
MIT License - Partagez la magie ! ✨

---
*"Transformons chaque tâche en moment de joie ! 🌈"*
