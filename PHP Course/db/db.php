<?php
{
    $connection = mysqli_connect("localhost", "root", "",
        "firstdb");

    if (! $connection) {
        echo "Not Connected!";
    }
}
