<?php
$conn = mysqli_connect("localhost", "root", "Belcome@123", "VintageVilla");

$alter_likes_table = "ALTER TABLE vtiger_poll_likes
ADD COLUMN image_id INT(11) DEFAULT NULL,
ADD FOREIGN KEY (image_id) REFERENCES vtiger_poll_images(id)";

if (mysqli_query($conn, $alter_likes_table)) {
    echo "Poll likes table altered successfully";
} else {
    echo "Error altering poll likes table: " . mysqli_error($conn);
}

mysqli_close($conn);
