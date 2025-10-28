<?php
{
    include "../db/db.php";

    $connection = mysqli_connect("localhost", "root", "", "firstdb");

    if (isset($_POST['delete'])) {
        $id    = $_POST['id'];

        $stmt = $connection->prepare("DELETE FROM users WHERE id = ?");

        if (! $stmt) {
            die("Prepare failed: " . $connection->error);
        }

        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo "Email deleted successfully for user ID: $id";
        } else {
            echo "Error deleting email: " . $stmt->error;
        }

        $stmt->close();
    }

    $connection->close() ;

}