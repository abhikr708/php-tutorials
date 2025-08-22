<?php
// $_GET['q'] = 1;
$q = intval($_GET['q']);
require 'db_conn.php';
 
$sql = "SELECT * FROM users where id=$q;";
$statement = $pdo->query($sql);
$members   = $statement->fetchAll();
 
echo "<table>
<tr>
<th>ID</th>
<th>First name</th>
<th>Last name</th>
<th>Email</th>
<th>Phone</th>
<th>Gender</th>
</tr>";
foreach ($members as $row) {
  echo "<tr>";
  echo "<td>" . $row['id'] . "</td>";
  echo "<td>" . $row['first_name'] . "</td>";
  echo "<td>" . $row['last_name'] . "</td>";
  echo "<td>" . $row['email'] . "</td>";
  echo "<td>" . $row['phone'] . "</td>";
  echo "<td>" . $row['gender'] . "</td>";
  echo "</tr>";
}
echo "</table>";
?>