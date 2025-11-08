<?php
$conn = mysqli_connect("localhost", "root", "", "assignment");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM studentbooks WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php"); 
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>