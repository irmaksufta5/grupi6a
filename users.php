<?php 
include_once 'db_connecting.php';

session_start();
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

class UserRepository{
    private $connection;

    function __construct(){
        $conn = new DatabaseConenction;
        $this->connection = $conn->startConnection();
    }
    function insertUsers($users){

        $conn = $this->connection;

        $id = $users->getId();
        $name = $users->getName();
        $surname = $users->getSurname();
        $email = $users->getEmail();
        $username = $users->getUsername();
        $password = $users->getPassword();

        $sql = "INSERT INTO users (id,name,surname,email,username,password) VALUES (?,?,?,?,?,?)";

        $statement = $conn->prepare($sql);

        $statement->execute([$id,$name,$surname,$email,$username,$password]);

        echo "<script> alert('User has been inserted successfuly!'); </script>";

    }

    function getAllUsers(){
        $conn = $this->connection;

        $sql = "SELECT * FROM users";

        $statement = $conn->query($sql);
        $users = $statement->fetchAll();

        return $users;
    }

    function getUsersById($id){
        $conn = $this->connection;

        $sql = "SELECT * FROM users WHERE id='$id'";

        $statement = $conn->query($sql);
        $user = $statement->fetch();

        return $users;
    }

    function updateUsers($id,$name,$surname,$email,$username,$password){
         $conn = $this->connection;

         $sql = "UPDATE users SET name=?, surname=?, email=?, username=?, password=? WHERE id=?";

         $statement = $conn->prepare($sql);

         $statement->execute([$name,$surname,$email,$username,$password,$id]);

         echo "<script>alert('update was successful'); </script>";
    } 

    function deleteUsers($id){
        $conn = $this->connection;

        $sql = "DELETE FROM users WHERE id=?";

        $statement = $conn->prepare($sql);

        $statement->execute([$id]);

        echo "<script>alert('delete was successful'); </script>";
   } 
}
?>