<?php 
echo "Name: ".$_POST["name"]. "</br>"; 
echo "email: ". $_POST["email"]."</br>"; 
echo "role: ". $_POST["role"]."</br>"; 
echo "skill: ". $_POST["skill"]."</br>";
$locations = $_POST['location'];
$arr = [];
array_push($arr, $_POST["name"], $_POST["email"], $_POST["role"], $_POST["skill"], $locations);
// foreach($locations as $loc){
//     echo "Location: "."$loc". "<br>";
// }
// print_r($_POST["location"]);
print_r($arr);
echo "</br>";
print_r($_SERVER);
?> 

<pre>
    <!-- <?php var_dump($_POST); ?> -->
</pre>

