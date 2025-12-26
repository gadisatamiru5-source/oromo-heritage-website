<?php
include "config.php";

if (isset($_POST['send'])) {

    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    // Image upload
    $image_name = NULL;

    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . $_FILES['image']['name'];
        $target_dir = "uploads/";
        $target_file = $target_dir . $image_name;

        // Create uploads folder if not exists
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
    }

    // Insert into database
    $sql = "INSERT INTO contact_messages (name, email, comment, image)
            VALUES ('$name', '$email', '$comment', '$image_name')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Thank you! Your message has been sent.');
         
              </script>";
    } else {
        echo "<script>
                alert('Error! Message not sent.');
                window.history.back();
              </script>";
    }
}
?>
