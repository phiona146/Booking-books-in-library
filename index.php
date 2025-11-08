  
  
 
 <?php
$servername = "localhost";
$username = "root"; 
$password = "";     
$database = "assignment";
$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


if (isset($_POST['go'])) {
    $studentName = $_POST['studentName'];
    $studentId = $_POST['studentId'];
    $bookTitle = $_POST['bookTitle'];
    $bookingDate= $_POST['bookingDate'];
    $sql = "INSERT INTO studentbooks (studentName,studentId,bookTitle,bookingDate) VALUES ('$studentName', '$studentId','$bookTitle','$bookingDate')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} 

$sql = "SELECT * FROM studentbooks";
$result = mysqli_query($conn, $sql);
echo "<style>
    table { border-collapse: collapse; width: 60%; margin: 20px auto; }
        th, td { border: 1px solid grey; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        button { padding: 5px 10px; margin: 2px; }
    </style>

</style>";
echo "<table>
    <tr>
        <th>studentName</th>
        <th>studentId</th>
        <th>bookTitle</th>
        <th>bookingDate</th>
        <th>ACTION</th>
    </tr>";
if (mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
      echo "<tr>";
      echo "<td>" . $row["studentName"] . "</td>";
      echo "<td>" . $row["studentId"] . "</td>";
      echo "<td>" . $row["bookTitle"] . "</td>";
      echo "<td>" . $row["bookingDate"] .  "</td>";
       echo "<td>
                    <a href='update.php?id=" . $row['id'] . "'><button>Edit</button></a>
                    <a href='delete.php?id=" . $row['id'] . "'><button onclick='return confirm(\"Are you sure?\")'>Delete</button></a>
                  </td>";
      echo "</tr>";
    }
  } else {
    echo "<tr><td colspan='4'></td></tr>";
  }
   mysqli_close($conn);

?>

