<?php
include("includes/db.php");

$sql = "CREATE TABLE IF NOT EXISTS index_collections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description VARCHAR(255) NOT NULL,
    image VARCHAR(255) NOT NULL,
    link VARCHAR(255) NOT NULL
)";

if (mysqli_query($conn, $sql)) {
    echo "Table 'index_collections' created successfully.\n";
} else {
    echo "Error creating table: " . mysqli_error($conn) . "\n";
}

$sql_insert = "INSERT INTO index_collections (name, description, image, link) SELECT 'Gold Selection', 'New Arrivals', 'goldcoll.avif', 'gold1.php' WHERE NOT EXISTS (SELECT 1 FROM index_collections WHERE name='Gold Selection')";
mysqli_query($conn, $sql_insert);
$sql_insert2 = "INSERT INTO index_collections (name, description, image, link) SELECT 'Diamond Selection', '50% Off Now', 'dimondcoll.avif', 'dimond1.php' WHERE NOT EXISTS (SELECT 1 FROM index_collections WHERE name='Diamond Selection')";
mysqli_query($conn, $sql_insert2);
$sql_insert3 = "INSERT INTO index_collections (name, description, image, link) SELECT 'Platinum Selection', 'Jewels On Sale', 'platcoll.avif', 'platinum1.php' WHERE NOT EXISTS (SELECT 1 FROM index_collections WHERE name='Platinum Selection')";
mysqli_query($conn, $sql_insert3);

echo "Initial demo records inserted successfully.\n";
?>
