<?php
    require 'db_conn.php';

    $sql = "SELECT * FROM users";
    $statement = $pdo->query($sql);
    $users = $statement->fetchALL();

    $select_options = '<option value="">Select a user';
    foreach($users as $user){
        $full_name = $user['first_name']. " " . $user['last_name'];
        $select_options = $select_options. '<option value="'. $user['id'].'">' . $full_name . '</option>';
    }

?>
<style>
    table, th, td {border: 2px solid #fff;}
</style>

<style>
table,th,td { border: 1px solid #000; }
    </style>    
<script>
    function showUser(str) {
        if (str == "") {
            document.getElementById("txtHint").innerHTML = "";
            return;
        } else {
            var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                document.getElementById("txtHint").innerHTML = this.responseText;
            }
            };
            xmlhttp.open("GET","member.php?q="+str,true);
            xmlhttp.send();
        }
    }
</script>

<form>
    <select name = "users" onChange="showUser(this.value)">
        <?= $select_options ?>
</select>
</form>
<br>
<div id="txtHint"><b>Person info will listed here.</b></div>
 