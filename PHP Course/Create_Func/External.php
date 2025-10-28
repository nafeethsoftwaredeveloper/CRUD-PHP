<?php

{
    include "../db/db.php";

    if (isset($_POST["create"])) {
        $email    = $_POST["email"];
        $password = $_POST["password"];
    }

    if (empty($email) || empty($password)) {
        echo "Please provide both username and password!";
    }

    $stmt = $connection->prepare("INSERT INTO users (email,password) VALUES (?,?)");

    if (! $stmt) {
        echo "Query Failed . $connection->error";
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt->bind_param("ss", $email, $password_hash);

    if ($stmt->execute()) {
        echo "User created successfully!";
    } else {
        echo "Error: . $stmt->error";
    }

    $stmt->close();

    $connection->close();

}
