<?php
include 'db.php';

$user_id = 1;
$club_id = $_GET['club_id'];

$check = mysqli_query($conn, "SELECT * FROM follows WHERE user_id=$user_id AND club_id=$club_id");

if(mysqli_num_rows($check) > 0){
    mysqli_query($conn, "DELETE FROM follows WHERE user_id=$user_id AND club_id=$club_id");
}else{
    mysqli_query($conn, "INSERT INTO follows (user_id, club_id) VALUES ($user_id, $club_id)");
}

header("Location: events.php");
?>