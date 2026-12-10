<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cinema_database";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully";

$Email = isset($_POST['Email']) ? $_POST['Email'] : '';
$Password = isset($_POST['Password']) ? $_POST['Password'] : '';

if ($conn->connect_error) {
    die('Connection Failed: ' . $conn->connect_error);
} else {
    $stmt = $conn->prepare("INSERT INTO user (email, Password) VALUES (?, ?)");
    $stmt->bind_param("ss", $Email, $Password);
    $stmt->execute();

    $affected_rows = $stmt->affected_rows;

    if ($affected_rows > 0) {
        echo "Registration Successfully. Affected rows: $affected_rows";
    } else {
        echo "Registration Failed. No rows affected.";
    }
}
function loginUser($conn, $email, $password) {
    $query = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_array($result);

        if ($row['user_type'] == 'admin') {
            $_SESSION['admin_name'] = $row['name'];
            $_SESSION['role'] = 'admin';
            header('location: admin_dashboard.php');
        } elseif ($row['user_type'] == 'user') {
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['role'] = 'user';
            header('location: users.php');
        }
    } else {
        $error[] = 'Incorrect email or password!';
    }
}
?>
