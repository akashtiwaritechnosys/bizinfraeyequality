<?php
$conn = mysqli_connect("localhost", "root", "Belcome@123", "VintageVilla");

$alter_likes_table = "ALTER TABLE vtiger_poll_likes
DROP FOREIGN KEY vtiger_poll_likes_ibfk_1;";

if (mysqli_query($conn, $alter_likes_table)) {
    echo "Poll likes table altered successfully";
} else {
    echo "Error altering poll likes table: " . mysqli_error($conn);
}

mysqli_close($conn);
