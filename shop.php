<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <title>Boutique</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="main.css">
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&display=swap" rel="stylesheet">
</head>

<body>
    <div class="content">
        <?php include 'header.php'; ?>
        <h1>Boutique</h1>
        <p class="custom-paragraph">
            Bienvenue dans la boutique ! Vous trouverez ici une sélection d'articles inspirés de l'univers de Fallout.
            Nous mettons à jour nos stocks régulièrement, alors restez à l'affût sur les nouveautés ! Comme c'est
            grisant de pouvoir chiner des objets des terres désolées en restant chez soi ! N'est-ce pas ?
        </p>
        <h2>Nos articles disponibles</h2>

        <div class="carousel-wrapper">
            <button class="carousel-button prev-button">
                <img src="image/ezgif.com-animated-gif-maker.gif" alt="Flèche gauche" class="arrow-gif">
            </button>

            <div class="carousel-container">
                <div id="shopCarousel" class="shop-carousel">
                    <?php
                    // Tableau des articles à afficher dans le carrousel
                    $articles = [
                        ["img" => "image/CasqueArmureAssistee.png", "nom" => "Casque Power Armor", "prix" => "99€"],
                        ["img" => "image/pip-boy-3000.png", "nom" => "Pip-Boy 3000", "prix" => "149€"],
                        ["img" => "image/nuka-cola-quantum-bottle.jpg", "nom" => "Nuka-Cola Quantum", "prix" => "19€"],
                        ["img" => "image/Brotherhood-Of-Steel-Shirts.jpg", "nom" => "T-shirt Brotherhood", "prix" => "29€"],
                    ];

                    // Affichage des articles dans le carrousel
                    foreach ($articles as $article) {
                        echo "<div class='carousel-item'>";
                        echo "<img src='{$article['img']}' alt='{$article['nom']}'>";
                        echo "<h3>{$article['nom']}</h3>";
                        echo "<p>{$article['prix']}</p>";
                        echo "<button class='buy-btn'>Acheter</button>";
                        echo "</div>";
                    }
                    ?>
                </div>
            </div>

            <button class="carousel-button next-button">
                <img src="image/ezgif.com-animated-gif-maker.gif" alt="Flèche droite" class="arrow-gif">
            </button>
        </div>
    </div>

    <div class="footer-buttons">
        <a href="page3.php" class="btn">Retour à la galerie</a>
        <a href="index.php" class="btn">Retour à l'accueil</a>
    </div>

    <!-- Bouton panier flottant -->
    <div class="cart-button-container">
        <button class="cart-btn" onclick="toggleCart()">
            🛒 Panier (<span id="cart-count">0</span>)
        </button>
    </div>

    <!-- Modal du panier -->
    <div id="cart-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000; overflow-y: auto;">
        <div style="background: #222; color: #00ff00; padding: 30px; max-width: 800px; margin: 50px auto; border: 2px solid #00ff00;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2>🛒 Votre Panier</h2>
                <button onclick="toggleCart()" style="background: #c41e3a; color: white; border: none; padding: 10px 20px; font-size: 16px; cursor: pointer;">Fermer</button>
            </div>
            <div id="cart-content"></div>
            <div style="margin-top: 30px; text-align: right;">
                <button id="checkout-btn" onclick="goToCheckout()" style="background: #00ff00; color: #000; border: none; padding: 15px 30px; font-size: 16px; font-weight: bold; cursor: pointer; display: none;">
                    Procéder au paiement
                </button>
            </div>
        </div>
    </div>

    <!-- Inclure les scripts à la fin du body -->
    <script src="background.js"></script>
    <script src="carousel.js"></script>
    <script src="cart.js"></script>
</body>

</html>
