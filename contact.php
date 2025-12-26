<?php
$conn = new mysqli("localhost", "root", "", "oromo_heritage");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$name = $_POST['name'];
$email = $_POST['email'];
$comment = $_POST['comment'];
$image = $_FILES['image']['name']; // Assuming you're uploading an image

// Move uploaded image to a folder (optional)
$target = "uploads/" . basename($image);
move_uploaded_file($_FILES['image']['tmp_name'], $target);

// Insert into database
$sql = "INSERT INTO contact_messages (name, email, comment, image) 
        VALUES ('$name', '$email', '$comment', '$image')";

if ($conn->query($sql) === TRUE) {
    echo "Message submitted successfully!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>