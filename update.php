<?php
$conn = mysqli_connect("localhost", "root", "", "assignment");
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }
$id = $_GET['id'];
$sql = "SELECT * FROM studentbooks WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
if (isset($_POST['update'])) {
    $sid=$_POST['id'];
    $studentName = $_POST['studentName'];
    $studentId = $_POST['studentId'];
    $bookTitle = $_POST['bookTitle'];
    $bookingDate = $_POST['bookingDate'];


    $sql1 = "UPDATE studentbooks SET studentName='$studentName', studentId='$studentId' , bookTitle='$bookTitle' , bookingDate='$bookingDate' WHERE id='$sid'";
    if (mysqli_query($conn, $sql1)) {
        header("Location:index.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
mysqli_close($conn);


?>

<form action="update.php" method="POST">
    <input type="text" name="id" value="<?php echo $row['id']; ?>"><br/>
    studentName: <input type="text" name="studentName" value="<?php echo $row['studentName']; ?>"><br>
    studentId: <input type="text" name="studentId" value="<?php echo $row['studentId']; ?>"><br>
    bookTitle: <input type="text" name="bookTitle" value="<?php echo $row['bookTitle']; ?>"><br>
    bookingDate: <input type="date" name="bookingDate" value="<?php echo $row['bookingDate']; ?>"><br>
    <input type="submit" name="update" value="Update">
</form>