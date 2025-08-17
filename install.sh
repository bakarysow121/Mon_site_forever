#!/bin/bash

# Script d'installation pour la plateforme d'état civil
# Côte d'Ivoire

echo "🚀 Installation de la plateforme d'état civil..."
echo "================================================"

# Vérification des prérequis
echo "📋 Vérification des prérequis..."

# Vérifier PHP
if command -v php &> /dev/null; then
    PHP_VERSION=$(php -v | head -n1 | cut -d " " -f 2 | cut -d "." -f 1,2)
    echo "✅ PHP $PHP_VERSION détecté"
else
    echo "❌ PHP n'est pas installé. Veuillez l'installer d'abord."
    exit 1
fi

# Vérifier MySQL/MariaDB
if command -v mysql &> /dev/null; then
    echo "✅ MySQL/MariaDB détecté"
elif command -v mariadb &> /dev/null; then
    echo "✅ MariaDB détecté"
else
    echo "⚠️  MySQL/MariaDB n'est pas installé. Vous devrez l'installer manuellement."
fi

# Vérifier Apache/Nginx
if command -v apache2 &> /dev/null; then
    echo "✅ Apache détecté"
elif command -v nginx &> /dev/null; then
    echo "✅ Nginx détecté"
else
    echo "⚠️  Aucun serveur web détecté. Vous devrez en installer un."
fi

echo ""
echo "🔧 Configuration..."

# Créer le fichier de configuration personnalisé
if [ ! -f "config.local.php" ]; then
    echo "📝 Création du fichier de configuration local..."
    cp config.php config.local.php
    echo "✅ Fichier config.local.php créé"
    echo "⚠️  N'oubliez pas de modifier config.local.php avec vos paramètres de base de données"
else
    echo "✅ Fichier de configuration local déjà présent"
fi

# Créer le dossier de logs
mkdir -p logs
chmod 755 logs
echo "✅ Dossier de logs créé"

# Créer le dossier de sauvegarde
mkdir -p backup
chmod 755 backup
echo "✅ Dossier de sauvegarde créé"

echo ""
echo "📊 Création de la base de données..."

# Demander les informations de connexion
read -p "Host de la base de données [localhost]: " DB_HOST
DB_HOST=${DB_HOST:-localhost}

read -p "Port de la base de données [3306]: " DB_PORT
DB_PORT=${DB_PORT:-3306}

read -p "Nom de la base de données: " DB_NAME
read -p "Utilisateur de la base de données: " DB_USER
read -s -p "Mot de passe de la base de données: " DB_PASS
echo ""

# Créer le script SQL
cat > create_database.sql << EOF
-- Script de création de la base de données pour la plateforme d'état civil
-- Côte d'Ivoire

CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE \`$DB_NAME\`;

CREATE TABLE IF NOT EXISTS \`demandes\` (
    \`id\` INT AUTO_INCREMENT PRIMARY KEY,
    \`nom\` VARCHAR(100) NOT NULL,
    \`prenom\` VARCHAR(100) NOT NULL,
    \`date_naissance\` DATE NOT NULL,
    \`lieu_naissance\` VARCHAR(100) NOT NULL,
    \`type_demande\` ENUM('naissance', 'mariage', 'deces') NOT NULL,
    \`mairie\` VARCHAR(100) NOT NULL,
    \`telephone\` VARCHAR(20) NOT NULL,
    \`email\` VARCHAR(100),
    \`date_creation\` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    \`statut\` ENUM('en_attente', 'en_cours', 'terminee', 'rejetee') DEFAULT 'en_attente',
    \`commentaires\` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Index pour améliorer les performances
CREATE INDEX idx_nom_prenom ON \`demandes\`(\`nom\`, \`prenom\`);
CREATE INDEX idx_date_creation ON \`demandes\`(\`date_creation\`);
CREATE INDEX idx_statut ON \`demandes\`(\`statut\`);

-- Utilisateur pour l'application (optionnel)
-- CREATE USER IF NOT EXISTS '$DB_USER'@'$DB_HOST' IDENTIFIED BY '$DB_PASS';
-- GRANT SELECT, INSERT, UPDATE ON \`$DB_NAME\`.* TO '$DB_USER'@'$DB_HOST';
-- FLUSH PRIVILEGES;
EOF

echo "✅ Script SQL créé (create_database.sql)"

echo ""
echo "🎯 Installation terminée !"
echo "=========================="
echo ""
echo "📋 Prochaines étapes :"
echo "1. Modifiez config.local.php avec vos paramètres de base de données"
echo "2. Exécutez le script SQL create_database.sql dans votre base de données"
echo "3. Testez l'application en accédant à index.php"
echo ""
echo "📚 Documentation disponible dans README.md"
echo "🔒 Fichiers de configuration sécurisés avec .htaccess"
echo ""
echo "🚀 Votre plateforme d'état civil est prête !"
