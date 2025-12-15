<?php
require_once "Html.php";
require_once "Matrix.php";

Html::head();
Html::body();
$matrix = new Matrix();
$n = 10;

$simpleArray = $matrix->getUniqueRandomArr($n, $n);
Html::table($n, $simpleArray,$simpleArray);
$oszz=Helper::ossz($simpleArray);
$haromossz=Helper::haromossz($simpleArray);
$primdb=Helper::primeszamolo($simpleArray);
$masodiklegkis=Helper::masodiklegkis($simpleArray);
$masodiklegnagy=Helper::masodiklegnagy($simpleArray);
$gyakorisag=Helper::gyakorisag($simpleArray);
$nincsbent=Helper::nincsbenne($simpleArray);
$tabla=Helper::feladattabla($simpleArray);
echo "A táblázatban szereplő számok összege: ".$oszz."<br>";
echo "A táblázatban szereplő, hárommal osztható számok összege: ".$haromossz."<br>";
echo "A táblázatban szereplő, prím számok darabja: ".$primdb."<br>";
echo "A táblázatban szereplő, 2. legkisseb szám: ".$masodiklegkis."<br>";
echo "A táblázatban szereplő, 2.legnagyobb szám: ".$masodiklegnagy."<br>";
echo "A táblázatban szereplő, leggyakoribb szám: ".$gyakorisag[0]."<br>";
echo "A táblázatban szereplő, leggyakoribb szám mennyisége: ".$gyakorisag[1]."<br>";
echo "A táblázatban (0-99)számokat nem tartalmazza: <br>";
for($i=0;$i<count($nincsbent);$i++){
    echo $nincsbent[$i]." ";
}

echo '<table id="table">';

echo "<tr>
        <th>sor</th>
        <th>min</th>
        <th>max</th>
        <th>össz</th>
        <th>prím össz</th>
      </tr>";

for ($i = 0; $i < count($tabla); $i++) {
    echo "<tr>";
    echo "<td>" . ($i + 1) . ".</td>";
    echo "<td>" . $tabla[$i][0] . "</td>";
    echo "<td>" . $tabla[$i][1] . "</td>";
    echo "<td>" . $tabla[$i][2] . "</td>";
    echo "<td>" . $tabla[$i][3] . "</td>";
    echo "</tr>";
}

echo "</table>";


Html::footer();

