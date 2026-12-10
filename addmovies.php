<?php
include 'db_connecting.php';

$connection;

function __construct (){
    $conn=new connecting;
    $this->connection =$conn-> startConnection();
}

function insertMovie ($movie) {
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $release_date = mysqli_real_escape_string($conn, $_POST['release_date']);
    $genre = mysqli_real_escape_string($conn, $_POST['genre']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);

    $sql = "INSERT INTO movie (title, description, release_date, genre, duration) VALUES ('$title', '$description', '$release_date', '$genre', '$duration')";

    if (mysqli_query($conn, $sql)) {
        echo "Filmi është shtuar me sukses!";
    } else {
        echo "Gabim: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADD Movies</title>
    <link rel="stylesheet" type="text/css" href="style_add_movie.css">
</head>
<body>
    <h2>Add Movies</h2>
    <form action="addmovies.php" method="post">
        <label for="title">Titulli:</label>
        <input type="text" name="title" required><br>

        <label for="description">Përshkrimi:</label>
        <textarea name="description" rows="4" required></textarea><br>

        <label for="release_date">Data e lëshimit:</label>
        <input type="date" name="release_date" required><br>

        <label for="genre">Zhanri:</label>
        <input type="text" name="genre" required><br>

        <label for="duration">Kohezgjatja (minuta):</label>
        <input type="number" name="duration" required><br>

        <button type="submit">Shto Filmin</button>
    </form>
</body>
</html>
