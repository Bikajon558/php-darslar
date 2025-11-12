<?php
echo "Yig'indi: $summa";
echo "\n";
function Hello (): void {
    echo "Hello world! \n";

}
// echo "Hello world!";
// echo "Hello world!";
// echo "Hello world!";
// echo "Hello world!";
Hello();
Hello();
Hello();
Hello();
Hello();

function yigindi(): void{
    $summa = 0;
    for($i = 1; $i <= 10; $i++){
        $summa += $i;
    }
    echo "Yig'indi: $summa";
}

yigindi();
yigindi();

echo "\n";
function ikkiSonniqoshish($birinchi_son, $ikkinchi_son): void{
    echo $birinchi_son + $ikkinchi_son;

}

ikkiSonniqoshish(birinchi_son: 52,ikkinchi_son: 13);
?>