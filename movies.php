<?php
    include_once('db_connecting.php');

    class MovieRepository{
        private $connection;

        public function __construct()
        {
            $conn = new connecting;
            $this->connection = $conn->startConnection();
        }
        public function insertMovie($movie){
            $conn = $this->connection;
        }
            $id = $movie->getId();
            $title = $movie->getTitle();
            $description = $movie->getDescription();
            $genre = $movie->getGenre();
            $duration=$movie->getDuration();
            $release_date = $movie->getRelease_date();
            $created_by_user_id= $movie->getcreated_by_user_id();
            $created_at = $movie->getCreated_at();
            $modified_at = $movie ->getModified_at();

            $sql = "INSERT INTO movie(id, Title, Description, Genre,Duration,getRelease_date,created_by_user_id,modified_at) VALUES (?,?,?,?,?,?,?,?)";

            $statement = $conn->prepare($sql);
            $statement->execute([$id, $description, $genre, $duration,$release_date, $created_at, $modified_at]);

            echo "<script>alert('U shtua me sukses!')</script>";
        }

        public function getAllMovies(){
            $conn = $this->connection;

            $sql = "SELECT * FROM movie";
            $statement = $conn->query($sql);

            $movie = $statement->fetchAll();
            return $movie;
        }


        
        public function editMovie($id, $description, $genre, $duration,$release_date, $created_at, $modified_at){
            $conn = $this->connection;
            $sql = "UPDATE movie SET id=?, description=?, genre=?, duration=?,release_date=?,created_at=?,modified_at=?, WHERE Id=?";

            $statement = $conn->prepare($sql);
            $statement->execute([$id, $description, $genre, $duration,$release_date, $created_at, $modified_at]);

            echo "<script>alert('U ndryshua me sukses!')</script>";
            <?php
    include_once('connecting.php');

    class MovieRepository{
        private $connection;

        public function __construct()
        {
            $conn = new connecting;
            $this->connection = $conn->startConnection();
        }
        public function insertMovie($movie){
            $conn = $this->connection;
        }
            $id = $movie->getId();
            $title = $movie->getTitle();
            $description = $movie->getDescription();
            $genre = $movie->getGenre();
            $duration=$movie->getDuration();
            $release_date = $movie->getRelease_date();
            $created_by_user_id= $movie->getcreated_by_user_id();
            $created_at = $movie->getCreated_at();
            $modified_at = $movie ->getModified_at();

            $sql = "INSERT INTO movie(id, Title, Description, Genre,Duration,getRelease_date,created_by_user_id,modified_at) VALUES (?,?,?,?,?,?,?,?)";

            $statement = $conn->prepare($sql);
            $statement->execute([$id, $description, $genre, $duration,$release_date, $created_at, $modified_at]);

            echo "<script>alert('U shtua me sukses!')</script>";
        }

        public function getAllMovies(){
            $conn = $this->connection;

            $sql = "SELECT * FROM movie";
            $statement = $conn->query($sql);

            $movie = $statement->fetchAll();
            return $movie;
        }


        
        public function editMovie($id, $description, $genre, $duration,$release_date, $created_at, $modified_at){
            $conn = $this->connection;
            $sql = "UPDATE movie SET id=?, description=?, genre=?, duration=?,release_date=?,created_at=?,modified_at=?, WHERE Id=?";

            $statement = $conn->prepare($sql);
            $statement->execute([$id, $description, $genre, $duration,$release_date, $created_at, $modified_at]);

            echo "<script>alert('U ndryshua me sukses!')</script>";
            <?php
            include_once('db_connecting.php');
        
            class MovieRepository{
                private $connection;
        
                public function __construct()
                {
                    $conn = new connecting;
                    $this->connection = $conn->startConnection();
                }
                public function insertMovie($movie){
                    $conn = $this->connection;
                }
                    $id = $movie->getId();
                    $title = $movie->getTitle();
                    $description = $movie->getDescription();
                    $genre = $movie->getGenre();
                    $duration=$movie->getDuration();
                    $release_date = $movie->getRelease_date();
                    $created_by_user_id= $movie->getcreated_by_user_id();
                    $created_at = $movie->getCreated_at();
                    $modified_at = $movie ->getModified_at();
        
                    $sql = "INSERT INTO movie(id, Title, Description, Genre,Duration,getRelease_date,created_by_user_id,modified_at) VALUES (?,?,?,?,?,?,?,?)";
        
                    $statement = $conn->prepare($sql);
                    $statement->execute([$id, $description, $genre, $duration,$release_date, $created_at, $modified_at]);
        
                    echo "<script>alert('U shtua me sukses!')</script>";
                }
        
                public function getAllMovies(){
                    $conn = $this->connection;
        
                    $sql = "SELECT * FROM movie";
                    $statement = $conn->query($sql);
        
                    $movie = $statement->fetchAll();
                    return $movie;
                }
        
        
                
                public function editMovie($id, $description, $genre, $duration,$release_date, $created_at, $modified_at){
                    $conn = $this->connection;
                    $sql = "UPDATE movie SET id=?, description=?, genre=?, duration=?,release_date=?,created_at=?,modified_at=?, WHERE Id=?";
        
                    $statement = $conn->prepare($sql);
                    $statement->execute([$id, $description, $genre, $duration,$release_date, $created_at, $modified_at]);
        
                    echo "<script>alert('U ndryshua me sukses!')</script>";
        
                }
    

        }
