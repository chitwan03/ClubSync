<?php
$conn = mysqli_connect("127.0.0.1", "root", "", "muj_club_portal");

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>