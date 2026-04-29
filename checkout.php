<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <title>Checkout - Fallout Fan Site</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="main.css">
    <style>
        .checkout-container {
            max-width: 600px;
            margin: 50px auto;
            background: #222;
            border: 2px solid #00ff00;
            padding: 30px;
            color: #00ff00;
        }

        .checkout-summary {
            background: #1a1a1a;
            padding: 20px;
            margin-bottom: 30px;
            border-left: 3px solid #00ff00;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #444;
        }

        .total {
            font-size: 20px;
            font-weight: bold;
            margin-top: 15px;
            text-align: right;
        }

        #paypal-button-container {
            margin: 30px 0;
        }
    </style>
</head>

<body>
    <div class="content">
        <?php include 'header.php'; ?>
        <h1>Paiement Sécurisé</h1>

        <div class="checkout-container">
            <h2>Résumé de votre commande</h2>
            <div class="checkout-summary" id="order-summary">
                <!-- Généré par JavaScript -->
            </div>

            <h3>Paiement PayPal</h3>
            <div id="paypal-button-container"></div>

            <p style="text-align: center; margin-top: 30px;">
                <a href="shop.php" style="color: #00ff00; text-decoration: underline;">← Retour à la boutique</a>
            </p>
        </div>
    </div>

    <!-- SDK PayPal -->
    <!-- À CONFIGURER: Remplacez "YOUR_CLIENT_ID" par votre ID client PayPal -->
    <!-- Obtenez-le ici: https://developer.paypal.com/ -->
    <script src="https://www.paypal.com/sdk/js?client-id=YOUR_CLIENT_ID&currency=EUR"></script>

    <script>
        // Récupérer les données du panier depuis sessionStorage
        const cartData = JSON.parse(sessionStorage.getItem('falloutCart') || '[]');
        const cartTotal = sessionStorage.getItem('falloutCart-total') || '0';

        // Afficher le résumé de la commande
        function displayOrderSummary() {
            if (cartData.length === 0) {
                document.getElementById('order-summary').innerHTML = '<p style="color: #c41e3a;">Votre panier est vide!</p>';
                document.getElementById('paypal-button-container').style.display = 'none';
                return;
            }

            let html = '';
            let total = 0;

            cartData.forEach(item => {
                const itemTotal = item.prix * item.quantity;
                total += itemTotal;
                html += `<div class="cart-item">
                    <span>${item.nom} x${item.quantity}</span>
                    <span>${itemTotal.toFixed(2)}€</span>
                </div>`;
            });

            html += `<div class="total">Total: ${total.toFixed(2)}€</div>`;
            document.getElementById('order-summary').innerHTML = html;

            // Initialiser PayPal avec le montant correct
            initPayPal(total);
        }

        // Initialiser les boutons PayPal
        function initPayPal(amount) {
            paypal.Buttons({
                createOrder: function(data, actions) {
                    return actions.order.create({
                        purchase_units: [{
                            amount: {
                                value: amount.toFixed(2),
                                currency_code: "EUR"
                            },
                            description: `Commande Fallout Fan Site - ${cartData.length} article(s)`
                        }]
                    });
                },
                onApprove: function(data, actions) {
                    return actions.order.capture().then(function(details) {
                        // Paiement réussi - Stocker l'ID de transaction
                        sessionStorage.setItem('transactionId', details.id);
                        // Rediriger vers le formulaire de livraison
                        window.location.href = 'delivery-form.php';
                    });
                },
                onError: function(err) {
                    alert('Erreur lors du paiement: ' + err);
                }
            }).render('#paypal-button-container');
        }

        // Afficher le résumé au chargement
        document.addEventListener('DOMContentLoaded', displayOrderSummary);
    </script>
</body>

</html>
