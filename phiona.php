<?php
$servername = "localhost";
$username = "root"; 
$password = "";     
$database = "assignment";

$conn = mysqli_connect($servername, $username, $password, $database);

$sql = "SELECT * FROM studentbooks";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>studentbooks</title>
  </head>
   <style>
        table { border-collapse: collapse; width: 60%; margin: 20px auto; }
        th, td { border: 1px solid grey; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        button { padding: 5px 10px; margin: 2px; }
    </style>
  <body>
    <form>
 <table>
    <tr>
        <th>studentName</th>
        <th>studentId</th>
        <th>bookTitle</th>
        <th>bookingDate</th>
        <th>ACTION</th>
    </tr>
    <?php
    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>";
                echo "<td>" . $row['studentName'] . "</td>";
                echo "<td>" . $row['studentId'] . "</td>";
                echo "<td>" . $row['bookTitle'] . "</td>";
                 echo "<td>" . $row['bookingDate'] . "</td>";
                echo "<td>
        <button>Edit</button>
        <button>Delete</button>
      </td>";

            echo "</tr>";
        }
    }

    ?>

 
</form>


</body>
</html>