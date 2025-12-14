<?php
$num1 = 10;
$num2 = 20; 
$num3 = 30; 
if($num1 >= $num2 && $num1 >=num3)
{
    echo "$num1 is the greater number.";
}
elseif($num2 >= $num1 && $num2 >=$num3)
{
    echo "$num2 is the greater number.";
}
else
{
    echo "$num3 is the greater number.";
}
?>