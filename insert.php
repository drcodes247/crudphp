<?php 
include 'db.php';

extract($_POST);

if (isset($_POST['nameSend']) && isset($_POST['emailSend']) && isset($_POST['mobileSend']) && isset($_POST['placeSend'])) {
    // Basic insert - minimal changes. Consider using prepared statements to avoid SQL injection.
    $sql = "INSERT INTO crud_user (name, email, mobile, place) VALUES('$nameSend', '$emailSend', '$mobileSend', '$placeSend')";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "success";
    } else {
        // Return the DB error to help debugging (remove or sanitize in production)
        echo "error: " . mysqli_error($conn);
    }

    mysqli_close($conn);

}
