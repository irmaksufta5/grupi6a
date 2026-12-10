<?php
include 'db_connecting.php';

$connection;

function __construct (){
    $conn=new connecting;
    $this->connection =$conn-> startConnection();
}
function insertRezervimet ($rezervimet) {
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $film = $_POST['movie'];
    $data = $_POST['date'];
    $numri_vendeve = $_POST['seats'];
    $emri = $_POST['name'];
    $email = $_POST['email'];
    $telefoni = $_POST['phone'];

    $sql = "INSERT INTO rezervimet (film, data, numri_vendeve, emri, email, telefoni) 
            VALUES ('$film', '$data', '$numri_vendeve', '$emri', '$email', '$telefoni')";

    if ($conn->query($sql) === TRUE) {
        echo "Rezervimi u krye me sukses!";
    } else {
        echo "Gabim gjatë rezervimit: " . $conn->error;
    }
}
<html>
  <head>
    <link rel="stylesheet" type="text/css" href="missing.css"/>
  </head>
  <body> 
   <p> <a href='missing.html'class="p1"></p></a></div>
  <div  class="fillimi">
  <div class="box3">
<a><img href src="/p17.jpg"></a></div>

<div class="bg">
</head>
<body>
<div class="Rezervimi">
  <h1  style=color:#0086d0;>Rezervoni nje bilete</h1>

  <label for="movie">Film:</label>
  <br>
  <input type="text" id="movie" name="movie" required>
  <br>

  <label for="date">Data:</label>
  <br>
  <input type="date" id="date" name="date" required>
  <br>

  <label for="seats">Numri i vendeve:</label><br>
  <input type="number" id="seats" name="seats" required>
<br>

  <label for="name">Emri:</label><br>
  <input type="text" id="name" name="name" required>
<br>

  <label for="email">Email:</label><br>
  <input type="email" id="email" name="email" required>
<br>

  <label for="phone">Telefoni:</label><br>
  <input type="tel" id="phone" name="phone" required>
<br>

  <button onclick="reserveTicket()">Rezervo tani</button>
  </div>

</body>
</html>
