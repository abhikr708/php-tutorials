<?php
    function math_oper($operand1, $operator, $operand2){
        switch($operator){
            case ($operator == '+'):
                return $operand1 + $operand2;
            case ($operator == '-'):
                return $operand1 - $operand2;
            case ($operator == '*'):
                return $operand1 * $operand2;
            case ($operator == '/'):
                return $operand1 / $operand2;
        }
    }
    $result = math_oper(4, "/", 7);
    echo $result;
?>