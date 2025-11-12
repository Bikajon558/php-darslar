<?php
$x = " Hello\nWorld! ";
$x = trim(string: $x);
$x = str_replace(search: "\n", replace: "<br>", subject: $x);
echo $x;
echo "\n";
echo trim(string: str_replace(search: "\n",replace:"<br>, subject: $x"));
echo "\n";
$ism ="Bikajon";
$Familiya = "Qobulo'va";
echo $ism." ".$familiya;
echo "\n";
$ism .=fFamiliya;
echo $ism;
echo "\n";
echo $familiya[0];
echo "\n";
echo substr(string:$familiya,offset: 2,lenght: 3);
echo "\n";
echo substr(string: $familiya, offset: 2);
$dars = "Dars: PHP asoslari";
?>