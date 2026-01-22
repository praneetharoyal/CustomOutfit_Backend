<?php
include 'db.php';
$table = 'fabrics';
$result = $conn->query("SHOW COLUMNS FROM $table");
if ($result) {
    echo "Columns in $table:<br>";
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . "<br>";
    }
} else {
    echo "Error showing columns: " . $conn->error;
}
$conn->close();
?>
