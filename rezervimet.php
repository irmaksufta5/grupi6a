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
    $film = $_POST['film'];
    $data = $_POST['data'];
    $numri_vendeve = $_POST['numri_vendeve'];
    $emri = $_POST['emri'];
    $email = $_POST['email'];
    $telefoni = $_POST['telefoni'];

    $sql = "INSERT INTO rezervimet (film, data, numri_vendeve, emri, email, telefoni) 
            VALUES ('$film', '$data', '$numri_vendeve', '$emri', '$email', '$telefoni')";

    if ($conn->query($sql) === TRUE) {
        echo "Rezervimi u krye me sukses!";
    } else {
        echo "Gabim gjatë rezervimit: " . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reserve Movie</title>
</head>
<body>
    <h2>Reserve Movie</h2>
    <form action="reserve.php" method="post">
        <label for="film">Film:</label>
        <input type="text" name="film" required>

        <label for="data">Data:</label>
        <input type="text" name="data" required>

        <label for="numri_vendeve">Numri i vendeve:</label>
        <input type="text" name="numri_vendeve" required>

        <label for="emri">Emri:</label>
        <input type="text" name="emri" required>

        <label for="email">Email:</label>
        <input type="email" name="email" required>

        <label for="telefoni">Telefoni:</label>
        <input type="text" name="telefoni" required>

        <button type="submit">Reserve Movie</button>
    </form>
    
</body>
</html>
