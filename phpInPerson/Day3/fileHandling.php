<?php
    
    function writeFile(){
        $file = fopen("./uploads/data.txt", 'a'); // appending instead of writing
        if($file){
            $text = "hello there, how are you\n";
            fwrite($file, $text);
            echo "Written in file successfully";
            fclose($file);
        }
    }
    $newFile = fopen("./uploads/data.txt", "r");
    function readF($file){
        if($file){
            while (($line = fgets($file)) !== false) {
                echo $line . "<br>";
            }
            echo "File read successfully";
            fclose($file);
            // unlink("./uploads/data.txt"); // this will delete the file

        }
    }
    readF($newFile);
    writeFile();
 
    // // Renamed function to avoid conflict with built-in PHP function `readfile()`
    // function displayFileContents($file){
    //     // You must echo the result of fread() to see the output
    //     echo fread($file, filesize('./uploads/data.txt'));
    //     fclose($file);
    // }
    // $myfile = fopen("./uploads/data.txt", "r") or die("Failed to open file");
    // displayFileContents($myfile);

    // $myfile = fopen('example.txt', 'r') or ("Unabe to open");
    // // when you don't know the end of the file
    // while(!feof($myfile)){ // #feof check for the end of the file -> used for looping through the unknown data length
    // echo fgets($myfile);
    // // echo fgetc($myfile); // this will read single character at a time
?>
