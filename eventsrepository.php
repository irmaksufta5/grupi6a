<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include_once('db_connecting.php');

class EventsRepository {
    private $connection;

    public function __construct() {
    }

    public function insertEvents($events) {
        $conn = $this->connection;
        $id = $events->getId();
        $description = $events->getDescription();
        $image = $events->getImage();

        $sql = "INSERT INTO events(id, description, image) VALUES (?,?,?)";

        $statement = $conn->prepare($sql);
        $statement->execute([$id, $description, $image]);

        echo "<script>alert('U shtua me sukses!')</script>";
    }

    public function getAllEvents() {
        $conn = $this->connection;
        $sql = "SELECT * FROM events";
        $statement = $conn->query($sql);
        $events = $statement->fetchAll();
        return $events;
    }

    public function editEvents($id, $description, $image) {
        $conn = $this->connection;
        $sql = "UPDATE events SET description=?, image=? WHERE id=?";

        $statement = $conn->prepare($sql);
        $statement->execute([$description, $image, $id]);

        echo "<script>alert('U ndryshua me sukses!')</script>";
    }
}
?>
