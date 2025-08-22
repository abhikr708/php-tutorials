<?php 
    $my_arr = ["hi", "there", "how", "are", "you?"];

    $my_assoc_arr = array("name"=>"Abhishek", "age"=>23);
    // printing in a structured way using <pre> tag
    print "<pre>";
    print_r($my_arr);
    echo "</br>";
    print_r($my_assoc_arr);
    print "</pre>";

    // print a random value from the array
    print array_rand($my_assoc_arr);

    // implode -> create string from array 
    $msg = implode(", ", $my_arr);
    echo "</br>";   
    echo $msg;

    // split string into array based on some delimiter
    $splitted_arr = explode(", ", $msg);
    echo "</br>";
    print_r($splitted_arr);

    // get the length of the array using count() function
    print "Printing using for loop". "</br>";
    for($i=0; $i<count($splitted_arr); $i++){
        echo "</br>" . $splitted_arr[$i]. " ";
    }

    print "</br>Printing using foreach loop". "</br>";
    foreach($splitted_arr as $el){
        echo "</br>". $el . " ";
    }


    // multidimensional array
    print "</br>"."Printing the multidimensional array" . "</br>";
    $animal = array("lion", "tiger", "leopard");
    $forest = array("name" => "Citadel", "type" => "Evergreen", "population"=>50000);

    $multi_dim_arr = array($animal, $forest);

    for($i=0; $i<count($multi_dim_arr); $i++){

        foreach($multi_dim_arr[$i] as $key=>$value){
            print $key. "=>". $value . "</br>";
        }
    }
?>