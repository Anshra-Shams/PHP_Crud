<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name   = $_POST['name'];
    $number = $_POST['number'];
    $gender = $_POST['gender'];

    $imageName = $_FILES['image']['name'];
    $tmpName   = $_FILES['image']['tmp_name'];
    
    $newImageName = time() . '_' . $imageName;
    $targetDir    = "uploads/" . $newImageName;

    if (move_uploaded_file($tmpName, $targetDir)) {
    
        $sql = "INSERT INTO users (name, number, gender, image) VALUES ('$name', '$number', '$gender', '$targetDir')";
        
        if ($conn->query($sql)) {
            echo "success";
        } else {
            echo "Database error: " . $conn->error;
        }
    } else {
        echo "Failed to upload image";
    }
}
?>