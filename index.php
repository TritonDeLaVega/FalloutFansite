<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <title>Galaxy News Radio</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="main.css">
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&display=swap" rel="stylesheet">
</head>


<body>
    <div class="content">
        <?php include 'header.php'; ?>
        <h1>Comment ça va aujourd'hui en Post-Apocalypsia?</h1>
        <p id="datetime"></p>
        <p>
            <img src="https://pngimg.com/uploads/radiation/radiation_PNG99513.png" alt="Radiation" class="small-icon">
            Tic! Tic! Tic! Gardez l'œil sur le compteur Geiger, les enfants...
            <img src="https://pngimg.com/uploads/radiation/radiation_PNG99513.png" alt="Radiation" class="small-icon">
        </p>
        <p>C'était THREEEEEEEEE DOG! de Galaxy News Radio!</p>
        <p>C'est la radio <strong>LIBRE</strong> des terres désolées... Pour <strong>VOUS !</strong></p>
        <div id="author">
            <img src="https://static.tvtropes.org/pmwiki/pub/images/three_dog_fo3.jpg" alt="Three Dog">
            <p><strong>Three Dog</strong><br>Animateur de Galaxy News Radio</p>
        </div>

        <!-- Image activable pour la radio -->
        <div id="radio-container" class="iframe-container">
            <img id="radio-button" src="image\image-radio.png" alt="Radio Button" style="cursor: pointer;" />
            <!-- Barre de lecture sera ajoutée ici -->
        </div>

        <p>Écoutez G.N.R en cliquant sur l'image de la radio!</p>

        <a href="page2.php" class="btn">Page suivante</a>
    </div>

    <!-- Import des scripts séparés -->
    <script src="clock.js"></script>
    <script src="background.js"></script>
    <script src="radio.js"></script>
</body>

</html>