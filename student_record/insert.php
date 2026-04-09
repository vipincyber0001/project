<?php
include("config.php");

$name = $_POST['name'];
$email = $_POST['email'];

$sql = "INSERT INTO students (name, email) VALUES ('$name', '$email')";

if ($conn->query($sql) === TRUE) {
    echo "Data inserted successfully! <br>";
    echo "<a href='form.php'>Go Back</a>";
} else {
    echo "Error: " . $conn->error;
}
?>