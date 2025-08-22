<?php
    $message = '';
    // $moved = false;
    if($_SERVER['REQUEST_METHOD']=="POST"){
    if($_FILES['image']['error']===0){
        // store the temporary path and new destination
        $temp = $_FILES['image']['tmp_name'];
        $path = 'uploads/'.$_FILES['image']['name'];
        // move the file and store result in $Moved
        $moved = move_uploaded_file($temp, $path);
    }
    if($moved===true){
        $message = '<img src="'. $path . '">';
    }
    else{
        $message = "The file cound not be saved.";
    }
}
?>
<?= $message?>
    <form method="POST" action="fileUpload.php" enctype="multipart/form-data">
        <label for="image"><b>Upload file:</b></label>
        <input type="file" name="image" id="image"><br>
        <input type="submit" value="upload">
    </form>
