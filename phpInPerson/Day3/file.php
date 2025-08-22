<?php
$m='';
if($_SERVER['REQUEST_METHOD']== 'POST'){
    if($_FILES['image']['error']===0){
        $temp=$_FILES['image']['tmp_name'];
        $path='uploads/'.$_FILES['image']['name'];
        $moved=move_uploaded_file($temp,$path);
    }
    if($moved===true){
        $m='<img src="'.$path.'">';
    }
    else {$m='The file not saved';}
}
?>
<?= $m?>
<form method="POST" action="file.php" enctype="multipart/form-data">
    Upload File: <input type="file" name="image" id="image"><br>
    <input type="submit" value="upload">
</form>
 