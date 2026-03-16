<?php
$conn = mysqli_connect("localhost", "root", "Belcome@123", "VintageVilla");

$create_images_table = "CREATE TABLE IF NOT EXISTS vtiger_poll_images (
    id INT(11) NOT NULL AUTO_INCREMENT,
    poll_id INT(11) NOT NULL,
    attachment_id INT(11) NOT NULL,
    image_name VARCHAR(255),
    description VARCHAR(255),
    like_count INT(11) DEFAULT 0,
    PRIMARY KEY (id),
    FOREIGN KEY (poll_id) REFERENCES vtiger_poll(pollid)
) ENGINE=InnoDB";

if (mysqli_query($conn, $create_images_table)) {
    echo "Poll images table created successfully<br>";
} else {
    echo "Error creating poll images table: " . mysqli_error($conn);
}

mysqli_close($conn);
