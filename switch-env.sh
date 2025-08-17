#!/bin/bash

# Script pour basculer entre les environnements de développement et de production

echo "🔄 Basculement d'environnement pour la plateforme d'état civil"
echo "=============================================================="

# Vérifier si on est dans le bon dossier
if [ ! -f "config.php" ]; then
    echo "❌ Erreur : Ce script doit être exécuté depuis le dossier plateforme-etat-civil"
    exit 1
fi

echo ""
echo "📋 Environnements disponibles :"
echo "1. Développement (config.dev.php)"
echo "2. Production (config.prod.php)"
echo "3. Local personnalisé (config.local.php)"
echo ""

read -p "Choisissez l'environnement (1-3): " choice

case $choice in
    1)
        echo "🔄 Basculement vers l'environnement de développement..."
        if [ -f "config.dev.php" ]; then
            cp config.dev.php config.php
            echo "✅ Environnement de développement activé"
            echo "⚠️  Mode debug activé - Les erreurs seront affichées"
        else
            echo "❌ Fichier config.dev.php introuvable"
            exit 1
        fi
        ;;
    2)
        echo "🔄 Basculement vers l'environnement de production..."
        if [ -f "config.prod.php" ]; then
            cp config.prod.php config.php
            echo "✅ Environnement de production activé"
            echo "🔒 Mode production - Sécurité maximale activée"
        else
            echo "❌ Fichier config.prod.php introuvable"
            exit 1
        fi
        ;;
    3)
        echo "🔄 Basculement vers l'environnement local..."
        if [ -f "config.local.php" ]; then
            cp config.local.php config.php
            echo "✅ Environnement local activé"
            echo "📝 Utilisez config.local.php pour personnaliser vos paramètres"
        else
            echo "❌ Fichier config.local.php introuvable"
            echo "💡 Créez d'abord config.local.php en copiant config.php et en le modifiant"
            exit 1
        fi
        ;;
    *)
        echo "❌ Choix invalide. Veuillez choisir 1, 2 ou 3."
        exit 1
        ;;
esac

echo ""
echo "🎯 Basculement terminé !"
echo "📋 Vérifiez que votre application fonctionne correctement"
echo "💡 Pour revenir à la configuration d'origine, utilisez : git checkout config.php"
