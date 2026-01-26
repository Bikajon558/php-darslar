<?php
$data = [
    'ism' => 'Bikajon',
    'yosh' => 15,
    'shahar' => 'Xonqa'
];
print_r($data);
echo "<br>";
$json = json_encode($data);
echo $json;

$json = '{"ism":"Bikajon","yosh":15,"shahar":"Xonqa"}';
$data_object = json_decode($json);
$data_array = json_decode($json, true);

print_r($data_object);
echo "<br>";
print_r($data_array);
?>