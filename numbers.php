<?php
$int = 5;
$kasr = 16.5;
$string_number ="14";

// Integer 
var_dump( is_int( $int)); //true
var_dump(is_int($kasr)); //false
var_dump(is_int($string_number)); // false
//Float
var_dump(is_float($int));// false
var_dump(is_float($kasr));// true
var_dump(is_float($string_number));// false  
//Number
var_dump(is_numeric($int));// true
var_dump(is_numeric($kasr));// true
var_dump(is_numeric($string_number));// true
// String
var_dump(is_string(34));// false
//******************************* */
$a =5;        //Integer
$b =5.34;     //Float
$c = "hello"; // String
$d = true;    // Boolean


var_dump($a);
var_dump($b);
var_dump($c);
var_dump($d);

$a = (string) $a;
$b = (string) $b;
$c = (string) $c;
$d = (string) $d;
//To verify the type of any object in PHP, use the var_dump()function:
var_dump($a);
var_dump($b);
var_dump($c);
var_dump($d);

echo pi();
echo "\n";
echo min(5,46,2,8,45,-6,-45,12,0);
echo "\n";
echo max(3,4,56,78,9,2,1,23,0);
echo "\n";
echo abs(-6);
echo "\n";
echo sqrt(64);

echo "\n";
echo(round(0.60));
echo(round(0.49));
echo "\n";
echo rand(1, 200);
echo "\n";

$a = 45;
$b = 32


?>