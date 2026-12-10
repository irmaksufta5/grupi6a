<?php
include 'db_connecting.php';

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="CSS/Mystyle.css">
    <title>CINEMA WEBSITE</title>
</head>
<body>
    <section class="banner">
        <div class="container">
            <div class="content-container">
                <h1 class="title">Our Movies</h1>
                <a href="#"><img src="image/p17.jpg" alt="Movie Image"></a>
                <p><a href="missing.php" class="p1">Reserve our Movies</a></p>
                <a href="addmovies.php">Add movies</a>
            </div>
        </div>
    </section>
    <header id="myHeader">
        <div class="container">
            <div class="nav">
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="evente.php">Evente</a></li>
                    <li><a href="Registration.php">Regjistrohu ketu</a></li>
                    <li><a href="contactform.php"> Contact Us</a></li>
                    <li><a href="AboutUS.php">About Us</a></li>
                </ul>
            </div>
        </div>
    </header>
    <section class="highlight">
        <div class="container">
            <div class="col-div-6">
                <h1 class="title head2">Welcome to our site!</h1>
                <p class="p1">Be sure not to miss these reviews today.</p>
                <p class="p1">We are here to give you joy. Hope you enjoy it!</p>
            </div>
            <div class="col-div-6">
                <div class="but-box">
                    <a href="#" class="tab-btn">Se fundi</a>
                    <a href="seshpejti.php" class="tab-btn">Se shpejti</a>
                    <div class="dropdown">
                        <button class="dropbtn">Llojet e Filmave</button>
                        <div class="dropdown-content">
                            <a href="#">Aventure</a>
                            <a href="#">Komedi</a>
                            <a href="#">Aksion</a>
                            <a href="#">Shqiptar</a>
                            <a href="#">Animuar</a>
                            <a href="#">Triller</a>
                            <a href="#">Drame</a>
                            <a href="#">Familjar</a>
                            <a href="#">Horror</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
            <br><br>

<div class="box1">
  <img href src="image/p1.jpg">
  <p class="tag">Drame</p>
    <p><a href="thefallout.php" class="p2">The fallout</p></a>
</div>

 
<div class="box1">
  <img src="image/p2.jpg">
  <p class="tag">Drame - Thriller - Horror </p>
  <p> <a href='filmi2.php'class="p2">Evil Dead Rise</p></a>
</div>
 
<div class="box1">
  <img src="image/p3.jpg">
  <p class="tag">Drame - Mister - Thriller</p>
  <p> <a href='filmi3.php'class="p2">The immaculate rise</p></a>
</div>
 
<div class="box1">
  <img src="image/p4.jpg">
    <p class="tag">Aventure - Horror - Thriller</p>
  <p> <a href='filmi4.php'class="p2">Follow me</p></a>
</div>
 
 <div> <p class="des">.</p></div>
 
<div class="box1">
  <img src="image/p5.jpg">
  <p class="tag">Aksion - Aventure - Komedi</p>
  <p> <a href='filmi5.php'class="p2">Now you see me 2</p></a>
</div>
  
    
<div class="box1">
  <img src="image/p6.jpg">
  <p class="tag">Aksion - Familjar - Komedi
  </p>
  <p> <a href='filmi6.php'class="p2">My spy</p></a>
</div>
  
<div class="box1">
  <img src="image/p7.jpg">
  <p class="tag">Drame</p>
  <p> <a href='filmi7.php'class="p2">Playground</p></a>
</div>
  
<div class="box1">
  <img src="image/p8.jpg">
  <p class="tag">Aksion - Thriller</p>
  <p> <a href="filmi8.php" class="p2">Extraction</p></a>
</div>
  
   <div class="box1">
  <img src="image/p9.jpg">
  <p class="tag">Aksion - Aventure - Thriller</p>
 <p> <a href="filmi9.php" class="p2">The Expendables</p></a></div>
  
<div class="box1">
  <img src="image/p10.jpg">
  <p class="tag">Aventure - Drame - Familjar</p>
  <p> <a href="filmi10.php" class="p2">The jungle book</p></a>
</div>
  
<div class="box1">
  <img src="image/p11.jpg">
  <p class="tag">Animuar</p>
  <p> <a href="filmi11.php" class="p2">Big friendly Giant</p></a>
</div>
  
<div class="box1">
  <img src="image/p12.jpg">
  <p class="tag">Animuar</p>
  <p><a href="filmi12.php" class="p2">Frozen</p></a>

</div>
    
<div class="clearfix">
  </div> 
</div>
</section>
<section class="ban-2">
  <img src="image/p15.jpg" width="100%">
    <div class="content-container-1">
        <h1 class="title">AKA</h1>
        <p class="tag">Aksion - Thriller</p>
        <p><a href='aka.php' class="p1">AKA</a></p>

        <form action="updatemovies.php" method="post">
    <label for="movie_id">Zgjedhni një film për ndryshim:</label>
    <select name="movie_id">
        <?php

        $sql = "SELECT * FROM movie";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . $row["id"] . "'>" . $row["title"] . "</option>";
            }
        }
        ?>
    </select>
    <br>
    <label for="new_description">Përshkrimi i ri:</label>
    <textarea name="new_description" rows="4"></textarea>
    <br>
    <button type="submit">Ndrysho Përshkrimin</button>
</form>
<form action="deletemovies.php" method="post">
    <label for="movie_id">Zgjedhni një film për fshirje:</label>
    <select name="movie_id">
        <?php
        $sql = "SELECT * FROM movies";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . $row["id"] . "'>" . $row["title"] . "</option>";
            }
        }
        ?>
    </select>
    <br>
    <button type="submit">Fshij Filmin</button>
</form>

    </div>
</section>
</footer>
 
  </body>
  </html>
