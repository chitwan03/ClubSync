<?php
include 'db.php';

$ticket = $_GET['ticket'];

$check = mysqli_query($conn,"
SELECT r.*, e.event_name 
FROM registrations r
JOIN events e ON r.event_id=e.id
WHERE r.ticket_id='$ticket'
");

if(mysqli_num_rows($check) > 0){
    $data = mysqli_fetch_assoc($check);

    echo "<h2 style='color:green;'>VALID TICKET</h2>";
    echo $data['event_name']."<br>";
    echo $data['name'];

} else {
    echo "<h2 style='color:red;'>INVALID TICKET</h2>";
}
?>