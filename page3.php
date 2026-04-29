<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <title>Galerie</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="main.css">
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&display=swap" rel="stylesheet">
</head>

<body>
    <div class="content">
        <?php include 'header.php'; ?>
        <h1>Galerie</h1>
        <p class="custom-paragraph">J'ai collecté ça et là des images qui vous donneront un apreçu de l'univers distopique qu'est Fallout, et qui je l'espère vous plairont, ou raviveront des souvenirs en vous (pour ceux qui connaissent). Vous souhaitant une bonne immersion!</p>
        <h2>Voici quelques artworks</h2>
        <button id="toggleGrid">
            <img src="image/ezgif.com-animated-gif-maker.gif" alt="Flèche GIF" class="arrow-gif">
        </button>


        <div id="artworksGrid" class="grid-container hidden"></div>
    </div>

    <div class="footer-buttons">
        <a href="page2.php" class="btn">Page précédente</a>
        <a href="shop.php" class="btn">Page suivante</a>
    </div>

    <script src="background.js"></script>
    <script src="artworks.js"></script>

</body>