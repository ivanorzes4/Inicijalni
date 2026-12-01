<?php
var_dump(7 / 2); echo "<br>";
var_dump(8 / 2); echo "<br>";
var_dump("5" + 3); echo "<br>";
var_dump("5" . 3); echo "<br>";
var_dump(17 % 5);
?>

<?php
$nazivTvrtke = "SigurnaMreža";

echo "Duljina sa strlen: " . strlen($nazivTvrtke) . "<br>";
echo "Duljina sa mb_strlen: " . mb_strlen($nazivTvrtke) . "<br>";

echo "<br>";

echo "Velika slova sa strtoupper: " . strtoupper($nazivTvrtke) . "<br>";
echo "Velika slova sa mb_strtoupper: " . mb_strtoupper($nazivTvrtke) . "<br>";
?>
