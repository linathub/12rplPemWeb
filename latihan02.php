<?php
$a=1;
$b=2;
$c=3;



define("oke", "selamat datang");

echo oke;
echo "<br>";
echo "Alhamdulillah saya dapat belajar bahasa php";
echo "<br>";

echo "1. Belajar variable bahasa php";
if($a > 2 && $b == 7){
    echo oke;
}else{
    echo "$c";
}

echo "<br>";


$d = 0; // mulai dari 0
while ($d < 2) {
    echo "<br>";
    echo "$d";
    echo "<br>";
    $d++; 
}
?>