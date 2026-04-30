<?php
include 'db.php';

$user_id = 1; // static for now
$event_id = $_GET['id'];

// check already saved
$check = mysqli_query($conn, "SELECT * FROM saved WHERE user_id=$user_id AND event_id=$event_id");

if(mysqli_num_rows($check) > 0){
    mysqli_query($conn, "DELETE FROM saved WHERE user_id=$user_id AND event_id=$event_id");
}else{
    mysqli_query($conn, "INSERT INTO saved(user_id,event_id) VALUES($user_id,$event_id)");
}

header("Location: events.php");
?>