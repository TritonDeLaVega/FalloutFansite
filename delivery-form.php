<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <title>Formulaire de Livraison - Fallout Fan Site</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="main.css">
    <style>
        .delivery-container {
            max-width: 600px;
            margin: 50px auto;
            background: #222;
            border: 2px solid #00ff00;
            padding: 30px;
            color: #00ff00;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        textarea {
            width: 100%;
            padding: 10px;
            background: #1a1a1a;
            border: 1px solid #00ff00;
            color: #00ff00;
            font-family: inherit;
            box-sizing: border-box;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="tel"]:focus,
        textarea:focus {
            outline: none;
            box-shadow: 0 0 10px #00ff00;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        button {
            background: #00ff00;
            color: #000;
            border: none;
            padding: 15px 30px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            margin-top: 20px;
        }

        button:hover {
            background: #ccff00;
        }

        .success-message {
            text-align: center;
            padding: 30px;
            background: #1a1a1a;
            border: 2px solid #00ff00;
            margin: 50px auto;
            max-width: 600px;
        }

        .success-message h2 {
            color: #00ff00;
        }
    </style>
</head>

<body>
    <div class="content">
        <?php include 'header.php'; ?>
        <h1>Informations de Livraison</h1>

        <div id="form-container">
            <div class="delivery-container">
                <p style="text-align: center; margin-bottom: 30px;">
                    ✓ Paiement reçu ! Complétez vos informations de livraison
                </p>

                <form id="delivery-form" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nom">Nom *</label>
                            <input type="text" id="nom" name="nom" required>
                        </div>
                        <div class="form-group">
                            <label for="prenom">Prénom *</label>
                            <input type="text" id="prenom" name="prenom" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="adresse">Adresse *</label>
                        <input type="text" id="adresse" name="adresse" placeholder="Numéro et rue" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="telephone">Téléphone Portable *</label>
                        <input type="tel" id="telephone" name="telephone" placeholder="06 XX XX XX XX" required>
                    </div>

                    <button type="submit">Confirmer la Livraison</button>
                </form>
            </div>
        </div>

        <div id="success-container" style="display: none;">
            <div class="success-message">
                <h2>✓ Commande Confirmée !</h2>
                <p>Merci pour votre commande. Vous recevrez bientôt vos articles Fallout !</p>
                <p style="margin-top: 20px; font-size: 14px;">Un email de confirmation a été envoyé à <span id="confirm-email"></span></p>
                <a href="index.php" style="display: inline-block; margin-top: 20px; padding: 10px 20px; background: #00ff00; color: #000; text-decoration: none; font-weight: bold;">Retour à l'accueil</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('delivery-form').addEventListener('submit', function(e) {
            e.preventDefault();

            // Récupérer les données du formulaire
            const formData = {
                nom: document.getElementById('nom').value,
                prenom: document.getElementById('prenom').value,
                adresse: document.getElementById('adresse').value,
                email: document.getElementById('email').value,
                telephone: document.getElementById('telephone').value,
                transactionId: sessionStorage.getItem('transactionId'),
                cartData: JSON.parse(sessionStorage.getItem('falloutCart') || '[]')
            };

            // Envoyer les données au serveur pour traitement et emails
            fetch('process-order.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                // Afficher le message de succès
                document.getElementById('form-container').style.display = 'none';
                document.getElementById('success-container').style.display = 'block';
                document.getElementById('confirm-email').textContent = formData.email;

                // Vider le panier après confirmation
                sessionStorage.removeItem('falloutCart');
                sessionStorage.removeItem('falloutCart-total');
                sessionStorage.removeItem('transactionId');

                // Rediriger après 5 secondes
                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 5000);
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Une erreur est survenue lors de la confirmation. Veuillez réessayer.');
            });
        });
    </script>
</body>

</html>
