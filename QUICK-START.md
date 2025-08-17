# 🚀 Guide de Démarrage Rapide

## 📁 Votre projet est maintenant organisé dans le dossier `plateforme-etat-civil/`

### 🎯 **Démarrage immédiat :**

1. **Ouvrez le dossier :**
   ```bash
   cd plateforme-etat-civil/
   ```

2. **Lancez l'installation automatique :**
   ```bash
   ./install.sh
   ```

3. **Ou basculez manuellement l'environnement :**
   ```bash
   ./switch-env.sh
   ```

### 🔧 **Fichiers principaux :**

- **`index.php`** ← Point d'entrée principal
- **`config.php`** ← Configuration active (modifiée par switch-env.sh)
- **`functions.php`** ← Logique métier
- **`template.html`** ← Structure de la page
- **`style.css`** ← Styles de l'interface

### 🌍 **Environnements disponibles :**

- **Développement** : `config.dev.php` (debug activé)
- **Production** : `config.prod.php` (sécurité maximale)
- **Local** : `config.local.php` (à créer et personnaliser)

### 📋 **Prochaines étapes :**

1. **Configurer la base de données** dans `config.php`
2. **Créer la table** `demandes` dans MySQL
3. **Tester l'application** en accédant à `index.php`

### 🆘 **En cas de problème :**

- Vérifiez que PHP et MySQL sont installés
- Consultez `README.md` pour la documentation complète
- Utilisez `./switch-env.sh` pour changer d'environnement

---

**🎉 Votre plateforme d'état civil est prête à être utilisée !**
