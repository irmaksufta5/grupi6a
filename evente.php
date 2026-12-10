<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="CSS/evente.css"/>
    <title>Festa</title>
</head>
<body>

<div class="fillimi"></div>
<a href='evente.html'></a>

<div class="full-page">
    <h2 class="title-2">Festa</h2>

    <div class="slider-container">
        <div class="mySlides">
            <img src="foto/a1.png" alt="Event Image 1">
            <p class="p1">Festoni ditëlindjen në kinema.</p>
        </div>

        <div class="mySlides">
            <img src="foto/a2.png" alt="Event Image 2">
            <h4 class="bonux">Perfitoni më shumë nga vizita juaj në kinema. Për çdo 1 euro të shpenzuar në arkë në bankë apo për bileta të blera online, do të përfitoni 1 pikë bonus. Ju do të mund t'i përdorni pikët tuaja bonus për shumë shpërblime të ndryshme.</h4>
        </div>

        <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
        <a class="next" onclick="plusSlides(1)">&#10095;</a>
    </div>

    <div class="dot-container">
        <span class="dot" onclick="currentSlide(1)"></span>
        <span class="dot" onclick="currentSlide(2)"></span>
    </div>
</div>

<script src="JavaScript/slider.js"></script>

</body>
</html>
