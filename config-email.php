<?php
/**
 * Configuration - Email Administrateur
 * 
 * À CONFIGURER: Mettez votre adresse email d'administration ici
 */

// 🔧 CONFIGURATION REQUISE
define('ADMIN_EMAIL', 'admin@falloutfansite.com'); // ⚠️ À REMPLACER par votre email
define('SITE_NAME', 'Fallout Fan Site');
define('SENDER_EMAIL', 'noreply@falloutfansite.com');

/**
 * Notes importantes:
 * 
 * 1. Configuration PHP mail():
 *    - Assurez-vous que la fonction mail() est activée dans php.ini
 *    - Configurez un serveur SMTP local ou via php.ini
 *    - Sur XAMPP, vérifiez sendmail_path ou smtp dans php.ini
 * 
 * 2. Alternative - Utiliser PHPMailer (recommandé pour la production):
 *    - Installez: composer require phpmailer/phpmailer
 *    - Plus fiable et professionnel
 * 
 * 3. Tests d'email:
 *    - Utilisez un service comme Mailtrap.io pour tester
 *    - Vérifiez les dossiers Spam/Promotions des emails reçus
 * 
 * 4. Production:
 *    - Utilisez un vrai service SMTP (Gmail, SendGrid, Mailgun, etc.)
 *    - Ne laissez jamais de vrais emails en test
 */
?>
