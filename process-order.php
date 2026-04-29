<?php
// Traitement de la commande et envoi des emails

// Inclure la configuration
require_once 'config-email.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    // Valider les données reçues
    if (!isset($data['nom'], $data['prenom'], $data['adresse'], $data['email'], $data['telephone'], $data['cartData'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Données incomplètes']);
        exit;
    }

    $nom = htmlspecialchars($data['nom']);
    $prenom = htmlspecialchars($data['prenom']);
    $adresse = htmlspecialchars($data['adresse']);
    $email_client = htmlspecialchars($data['email']);
    $telephone = htmlspecialchars($data['telephone']);
    $transaction_id = htmlspecialchars($data['transactionId'] ?? 'N/A');
    $cartData = $data['cartData'] ?? [];

    // Email de l'administrateur depuis la configuration
    $email_admin = ADMIN_EMAIL;
    
    // Générer le récapitulatif
    $recap = "<h2>Récapitulatif de Commande</h2>";
    $recap .= "<p><strong>ID Transaction PayPal:</strong> {$transaction_id}</p>";
    $recap .= "<p><strong>Date:</strong> " . date('d/m/Y H:i:s') . "</p>";
    
    $recap .= "<h3>Client</h3>";
    $recap .= "<p><strong>Nom:</strong> {$nom} {$prenom}<br>";
    $recap .= "<strong>Email:</strong> {$email_client}<br>";
    $recap .= "<strong>Téléphone:</strong> {$telephone}<br>";
    $recap .= "<strong>Adresse de livraison:</strong> {$adresse}</p>";
    
    $recap .= "<h3>Articles Commandés</h3>";
    $recap .= "<table style='border-collapse: collapse; width: 100%;'>";
    $recap .= "<tr style='border-bottom: 2px solid #ccc;'>";
    $recap .= "<th style='padding: 10px; text-align: left;'>Article</th>";
    $recap .= "<th style='padding: 10px; text-align: center;'>Quantité</th>";
    $recap .= "<th style='padding: 10px; text-align: right;'>Prix Unitaire</th>";
    $recap .= "<th style='padding: 10px; text-align: right;'>Total</th>";
    $recap .= "</tr>";
    
    $total = 0;
    foreach ($cartData as $item) {
        $nom_article = htmlspecialchars($item['nom']);
        $prix = floatval($item['prix']);
        $quantite = intval($item['quantity']);
        $subtotal = $prix * $quantite;
        $total += $subtotal;
        
        $recap .= "<tr style='border-bottom: 1px solid #eee;'>";
        $recap .= "<td style='padding: 10px;'>{$nom_article}</td>";
        $recap .= "<td style='padding: 10px; text-align: center;'>{$quantite}</td>";
        $recap .= "<td style='padding: 10px; text-align: right;'>{$prix}€</td>";
        $recap .= "<td style='padding: 10px; text-align: right;'><strong>" . number_format($subtotal, 2, ',', ' ') . "€</strong></td>";
        $recap .= "</tr>";
    }
    
    $recap .= "<tr style='border-top: 2px solid #ccc; font-weight: bold;'>";
    $recap .= "<td colspan='3' style='padding: 10px; text-align: right;'>TOTAL:</td>";
    $recap .= "<td style='padding: 10px; text-align: right;'>" . number_format($total, 2, ',', ' ') . "€</td>";
    $recap .= "</tr>";
    $recap .= "</table>";

    // Email pour l'utilisateur
    $subject_client = "Confirmation de votre commande - " . SITE_NAME;
    $message_client = "<html><body>";
    $message_client .= "<h1>Merci pour votre commande !</h1>";
    $message_client .= "<p>Bonjour {$prenom} {$nom},</p>";
    $message_client .= "<p>Votre commande a été confirmée et payée avec succès via PayPal.</p>";
    $message_client .= $recap;
    $message_client .= "<p style='margin-top: 30px;'><strong>Vos articles seront livrés à:</strong><br>";
    $message_client .= "{$nom} {$prenom}<br>";
    $message_client .= "{$adresse}</p>";
    $message_client .= "<p>Vous serez contacté au <strong>{$telephone}</strong> si besoin.</p>";
    $message_client .= "<p><em>Merci d'avoir choisi " . SITE_NAME . " !</em></p>";
    $message_client .= "</body></html>";

    // Email pour l'administrateur
    $subject_admin = "NOUVELLE COMMANDE - {$nom} {$prenom}";
    $message_admin = "<html><body>";
    $message_admin .= "<h1>⚠️ NOUVELLE COMMANDE REÇUE</h1>";
    $message_admin .= $recap;
    $message_admin .= "<p style='margin-top: 30px; background: #f0f0f0; padding: 15px; border-left: 4px solid #ff6600;'>";
    $message_admin .= "<strong>ACTION REQUISE:</strong> Préparer et expédier cette commande au client.";
    $message_admin .= "</p>";
    $message_admin .= "</body></html>";

    // Entêtes des emails
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
    $headers .= "From: " . SENDER_EMAIL . "\r\n";

    // Envoyer les emails
    $email_sent_client = mail($email_client, $subject_client, $message_client, $headers);
    $email_sent_admin = mail($email_admin, $subject_admin, $message_admin, $headers);

    // Répondre au client
    if ($email_sent_client && $email_sent_admin) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Commande traitée et emails envoyés',
            'transaction_id' => $transaction_id
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Erreur lors de l\'envoi des emails',
            'note' => 'La commande a été enregistrée mais les emails n\'ont pas pu être envoyés.'
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
}
?>
