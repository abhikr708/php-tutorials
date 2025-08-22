
<?php $hour = 12 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control statement inside php</title>
</head>
<body>
    <h1>Control statement inside php</h1>

    <!-- <?php
        // $hour = 12;

        // if($hour<12) echo "Good morning";
        // elseif($hour<18) echo "Good afternoon";
        // elseif($hour<21) echo "Good evening";
        // else echo "Good night";

    ?> -->

    <!-- or we can do this-->
    <!-- 1. Add : to the condition in if, elseif, else
        2. Remove echo
        3. End the control statement with endif;  -->

        <?php if($hour<12): ?>
            Good morning
        <?php elseif($hour<18):?>
            Good Afternoon
        <?php elseif($hour<22): ?>
            Good evening
        <?php else: ?>
            Good night
        <?php endif; ?>


        <!-- this same technique is used for all loops, just end them with, endwhile; endfor; endforeach; -->
        <?php for($i=0; $i<5; $i++): ?>
            <?php echo $hour; ?>  
        <?php endfor; ?>
            

        <!-- for each loop -->
         <?php $fruits = ['apple', 'banana', 'orange', 'mango']; ?>

         <ol>
            <?php foreach($fruits as $el): ?>
            <li><?php echo $el?> </li>
            <?php endforeach; ?>
         </ol>
</body>
</html>