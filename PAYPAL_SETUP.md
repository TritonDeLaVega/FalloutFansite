# Configuration PayPal - Guide d'Installation

## 📋 Prérequis
- Un compte PayPal Marchand (Business account)
- Accès au tableau de bord de développement PayPal

## 🔧 Étapes de Configuration

### 1. Créer un compte développeur PayPal
1. Accédez à https://developer.paypal.com
2. Connectez-vous avec votre compte PayPal (ou créez-en un)
3. Cliquez sur "Dashboard" si vous n'y êtes pas déjà

### 2. Obtenir votre Client ID
1. Dans le tableau de bord, allez à **Apps & Credentials**
2. Sélectionnez l'environnement **Sandbox** (pour tester) ou **Live** (pour production)
3. Sous "REST API apps", cliquez sur **Create App** ou utilisez l'app par défaut
4. Copiez votre **Client ID**

### 3. Configurer le fichier checkout.php
1. Ouvrez `checkout.php`
2. Trouvez cette ligne (environ ligne 68):
```html
<script src="https://www.paypal.com/sdk/js?client-id=YOUR_CLIENT_ID&currency=EUR"></script>
```
3. Remplacez `YOUR_CLIENT_ID` par votre vrai Client ID

**Exemple:**
```html
<script src="https://www.paypal.com/sdk/js?client-id=AZnXaIL2wKEXxxxxx&currency=EUR"></script>
```

### 4. Tester en Mode Sandbox (Recommandé)
- Utilisez les comptes de test fournis par PayPal
- Accédez à **Accounts** dans le Dashboard
- Vous trouverez des comptes test pour buyer et seller

### 5. Basculer en Mode Live (Production)
Quand vous êtes prêt:
1. Changez `Sandbox` en `Live` dans le Dashboard
2. Remplacez le Client ID par votre Client ID Live

## 🧪 Comptes de Test
PayPal fournit automatiquement des comptes de test pour tester les paiements:
- Email de test du buyer
- Email de test du seller
- Mots de passe générés automatiquement

## 📝 Notes Importantes
- **Sandbox = Test**, **Live = Production réelle**
- Les paiements de test ne débiteront pas votre compte
- Testez toujours en Sandbox avant de passer en Live
- Les devises doivent correspondre à vos paramètres PayPal

## ⚠️ Sécurité
- **Ne partagez jamais votre Client ID Secret** (si vous l'utilisez côté serveur)
- Utilisez le Client ID public (fourni) pour les paiements côté client
- Validez toujours les montants côté serveur

## 📞 Support
- Documentation officielle: https://developer.paypal.com/docs/
- Support PayPal: https://www.paypal.com/support

---

**Besoin d'aide?** Consultez la documentation officielle PayPal ou contactez leur support technique.
