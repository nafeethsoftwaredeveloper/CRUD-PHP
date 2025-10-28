<?php
{

    include "../db/db.php";

    $query = "UPDATE users SET email=? WHERE id=?";

    $connection = mysqli_connect("localhost", "root", "", "firstdb");

    if (isset($_POST['update'])) {
        $email = $_POST['email'];
        $id    = $_POST['id'];

        $stmt = $connection->prepare($query);

        if (! $stmt) {
            die("Prepare failed: " . $connection->error);
        }

        $stmt->bind_param("si", $email, $id);

        if ($stmt->execute()) {
            echo "Email updated successfully for user ID: $id";
        } else {
            echo "Error updating email: " . $stmt->error;
        }

        $stmt->close();

        $connection->close();

    }

}
