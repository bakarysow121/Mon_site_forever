# Plateforme d'État Civil - Côte d'Ivoire

## Structure du Projet

Le projet a été restructuré pour séparer clairement les différentes couches :

### 📁 Fichiers de Configuration
- **`config.php`** - Configuration de la base de données et constantes de l'application
- **`functions.php`** - Fonctions PHP pour la logique métier

### 🎨 Fichiers de Présentation
- **`style.css`** - Styles CSS séparés et organisés
- **`template.html`** - Template HTML avec la structure de la page

### 🚀 Fichier Principal
- **`index.php`** - Point d'entrée principal qui orchestre tout

## Avantages de cette Structure

✅ **Séparation des responsabilités** : Chaque fichier a un rôle spécifique
✅ **Maintenabilité** : Plus facile de modifier le CSS sans toucher au PHP
✅ **Réutilisabilité** : Les fonctions peuvent être réutilisées ailleurs
✅ **Sécurité** : Configuration centralisée et fonctions sécurisées
✅ **Lisibilité** : Code plus clair et organisé

## Fonctionnalités

- Formulaire de demande d'acte d'état civil
- Validation côté serveur des données
- Connexion sécurisée à la base de données MySQL
- Protection contre les attaques XSS
- Interface responsive et moderne
- Messages d'erreur et de succès clairs

## Installation

1. Assurez-vous d'avoir PHP et MySQL installés
2. Configurez la base de données dans `config.php`
3. Créez la table `demandes` dans votre base de données
4. Placez tous les fichiers dans votre répertoire web
5. Accédez à `index.php` via votre navigateur

## Structure de la Base de Données

```sql
CREATE TABLE demandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    date_naissance DATE NOT NULL,
    lieu_naissance VARCHAR(100) NOT NULL,
    type_demande ENUM('naissance', 'mariage', 'deces') NOT NULL,
    mairie VARCHAR(100) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Sécurité

- Utilisation de requêtes préparées pour éviter les injections SQL
- Nettoyage des données d'entrée avec `htmlspecialchars()`
- Validation côté serveur de tous les champs
- Messages d'erreur génériques pour l'utilisateur final
- Logging des erreurs techniques pour le débogage

## Personnalisation

- Modifiez `config.php` pour changer les paramètres de connexion
- Ajustez `style.css` pour personnaliser l'apparence
- Modifiez `template.html` pour changer la structure de la page
- Ajoutez de nouvelles fonctions dans `functions.php`
