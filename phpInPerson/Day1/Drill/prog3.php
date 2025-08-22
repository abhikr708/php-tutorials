<!-- write a program to check the age group -->
 <?php
    function checkAgeGroup($age){
        if($age<=12){
            echo "Child";
        }
        elseif($age<18 && $age>12){
            echo "Teenager";
        }
        elseif($age>=18 && $age<60){
            echo "Adult";
        }
        else{
            echo "Senior";
        }
    }
    checkAgeGroup(30);
 ?>