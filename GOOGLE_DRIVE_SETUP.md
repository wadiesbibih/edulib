# Configuration Google Drive API pour EduLib

Ce guide explique comment configurer l'intégration Google Drive pour le stockage des PDFs.

## 📋 Prérequis

- Un compte Google
- Un projet Google Cloud Platform (GCP)
- Accès à la Google Cloud Console

## 🔧 Étape 1: Créer un projet Google Cloud

1. Allez sur [Google Cloud Console](https://console.cloud.google.com/)
2. Créez un nouveau projet ou sélectionnez un projet existant
3. Notez le **Project ID** et le **Project Number**

## 📁 Étape 2: Créer un dossier Google Drive

1. Ouvrez [Google Drive](https://drive.google.com/)
2. Créez un nouveau dossier nommé `EduLib PDFs` (ou autre nom de votre choix)
3. Ouvrez le dossier et copiez l'ID du dossier depuis l'URL:
   - URL format: `https://drive.google.com/drive/folders/{FOLDER_ID}`
   - Le `FOLDER_ID` est la partie après `folders/`
4. Sauvegardez cet ID, vous en aurez besoin plus tard

## 🔐 Étape 3: Activer l'API Google Drive

1. Dans Google Cloud Console, allez dans **APIs & Services > Library**
2. Recherchez "Google Drive API"
3. Cliquez sur **Enable**

## 🔑 Étape 4: Créer des identifiants OAuth 2.0

1. Allez dans **APIs & Services > Credentials**
2. Cliquez sur **Create Credentials > OAuth client ID**
3. Si c'est la première fois, configurez l'écran de consentement OAuth:
   - Cliquez sur **Configure Consent Screen**
   - Sélectionnez **External**
   - Remplissez les informations requises (App name, Support email, Developer contact)
   - Ajoutez les scopes: `https://www.googleapis.com/auth/drive`
   - Ajoutez votre email comme utilisateur de test
4. Créez les identifiants OAuth 2.0:
   - Type d'application: **Web application**
   - Nom: `EduLib Backend`
   - URI de redirection autorisés: `https://developers.google.com/oauthplayground`
   - Cliquez sur **Create**
5. Sauvegardez le **Client ID** et le **Client Secret**

## 🎫 Étape 5: Générer un Refresh Token

1. Allez sur [OAuth 2.0 Playground](https://developers.google.com/oauthplayground/)
2. Cliquez sur l'icône d'engrenage (Settings) en haut à droite
3. Cochez **Use your own OAuth credentials**
4. Entrez votre Client ID et Client Secret
5. Dans le panneau de gauche, sélectionnez:
   - `https://www.googleapis.com/auth/drive` (Drive API v3)
6. Cliquez sur **Authorize APIs**
7. Connectez-vous avec votre compte Google
8. Acceptez les permissions demandées
9. Cliquez sur **Exchange authorization code for tokens**
10. Copiez le **Refresh Token** généré

## ⚙️ Étape 6: Configurer le fichier .env

Ajoutez ces lignes dans votre fichier `.env` à la racine du projet Laravel:

```env
# Google Drive API Configuration
GOOGLE_CLIENT_ID=your_client_id_here.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=your_client_secret_here
GOOGLE_REFRESH_TOKEN=your_refresh_token_here
GOOGLE_DRIVE_FOLDER_ID=your_folder_id_here
```

### Exemple:
```env
GOOGLE_CLIENT_ID=123456789-abc123def456.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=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45pqr
GOOGLE_REFRESH_TOKEN=1//04abc123def456ghi789jkl012mno345pqr6789012345678901234567890
GOOGLE_DRIVE_FOLDER_ID=1aBcD2EfGhIjKlMnOpQrStUvWxYz123456
```

## 📦 Étape 7: Installer les dépendances (déjà fait)

Les packages nécessaires ont déjà été installés:

```bash
composer require google/apiclient --ignore-platform-reqs
```

## ✅ Étape 8: Tester la configuration

1. Démarrez le serveur Laravel:
   ```bash
   php artisan serve
   ```

2. Testez l'upload d'un PDF via l'interface director:
   - Connectez-vous en tant que director
   - Allez dans "Gestion des Contenus"
   - Cliquez sur "Ajouter"
   - Remplissez les informations et sélectionnez un PDF
   - Cliquez sur "Créer"

3. Vérifiez que le PDF apparaît dans votre dossier Google Drive

## 🔍 Dépannage

### Erreur: "Invalid Credentials"
- Vérifiez que le Client ID et Client Secret sont corrects
- Assurez-vous que le Refresh Token n'a pas expiré
- Générez un nouveau Refresh Token si nécessaire

### Erreur: "Access Not Configured"
- Vérifiez que l'API Google Drive est bien activée dans Google Cloud Console
- Attendez quelques minutes après l'activation de l'API

### Erreur: "Folder not found"
- Vérifiez que le GOOGLE_DRIVE_FOLDER_ID est correct
- Assurez-vous que le compte de service a accès au dossier

### Les PDFs ne sont pas accessibles publiquement
- Vérifiez que le service a bien défini les permissions sur les fichiers
- Les fichiers doivent avoir la permission "anyone with the link can view"

## 📝 Notes importantes

1. **Sécurité**: Ne commitez jamais le fichier `.env` dans Git
2. **Quotas**: Google Drive API a des limites de quota (généralement suffisantes pour un usage normal)
3. **Taille des fichiers**: Limite actuelle de 10MB par PDF (configurable dans `DirectorContentController.php`)
4. **Permissions**: Les PDFs uploadés sont automatiquement rendus publics en lecture seule

## 🚀 Fonctionnalités implémentées

- ✅ Upload de PDFs depuis l'interface Director
- ✅ Stockage automatique dans Google Drive
- ✅ Suppression automatique des PDFs lors de la suppression du contenu
- ✅ Visualisation des PDFs via Google Drive Preview
- ✅ Téléchargement direct des PDFs
- ✅ Gestion des permissions (lecture publique)
- ✅ Interface utilisateur intuitive avec sélection de fichiers
- ✅ Support pour les trainees (lecture seulement)

## 📱 Utilisation dans l'app

### Pour les Directors:
1. **Upload**: Sélectionnez un PDF lors de la création/modification d'un contenu
2. **Visualisation**: Cliquez sur "Voir PDF" pour ouvrir le document
3. **Téléchargement**: Utilisez le bouton de téléchargement dans le viewer

### Pour les Trainees:
1. **Visualisation**: Les PDFs sont accessibles depuis la bibliothèque
2. **Téléchargement**: Possible directement depuis le viewer

## 🔄 Mise à jour des PDFs

Lorsqu'un director modifie un contenu et uploade un nouveau PDF:
1. L'ancien PDF est automatiquement supprimé de Google Drive
2. Le nouveau PDF est uploadé et remplace l'ancien
3. Les permissions sont automatiquement réappliquées

## 📊 Monitoring

Pour suivre l'utilisation de l'API Google Drive:
1. Allez dans Google Cloud Console
2. APIs & Services > Dashboard
3. Sélectionnez "Google Drive API"
4. Consultez les métriques d'utilisation

## 🆘 Support

En cas de problème:
1. Vérifiez les logs Laravel: `storage/logs/laravel.log`
2. Vérifiez la console Google Cloud pour les erreurs API
3. Assurez-vous que toutes les variables d'environnement sont correctement configurées