<?php
class Events {
    private $id;
    private $description;
    private $image;

    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getDescription() {
        return $this->description;
    }

    public function setDescription($description) {
        $this->description = $description;
    }

    public function getImage() {
        return $this->image;
    }

    public function setImage($image) {
        $this->image = $image;
    }

$event = new Events();

$event->setId(1);
$event->setDescription('Sample event description');
$event->setImage('sample.jpg');

$id = $event->getId();
$description = $event->getDescription();
$image = $event->getImage();

echo "Event ID: " . $id . "<br>";
echo "Description: " . $description . "<br>";
echo "Image: " . $image . "<br>";

}
?>