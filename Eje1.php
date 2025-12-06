<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1</title>
</head>
<body>

<h1>Ejercicio 1 - Problema de Ordenar Lista con Bubble Sort</h1>

<p>Cantidad de elementos a verificar:</p>
<form method="post">
    <input type="number" name="amArr" id="amArr">
    <button name="crear">Ingresar</button>
</form>

<?php

function bubbleSort($arr) {
    $n = count($arr);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($arr[$j] > $arr[$j + 1]) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }
        }
    }
    return $arr;
}

if(isset($_POST['crear'])){
    $amArr = $_POST['amArr'];
    echo "<h3>Ingresa los $amArr valores:</h3>";
    echo "<form method='post'>";

    for ($i = 1; $i <= $amArr; $i++) {
        echo "<input type='text' name='valor[]' placeholder='Valor $i'><br><br>";
    }

    echo "<input type='hidden' name='amArr' value='$amArr'>";
    echo "<button type='submit' name='ordenar'>Ordenar</button>";
    echo "</form>";

}

if (isset($_POST['ordenar'])) {
    $valores = $_POST['valor'];
    $desordenados = $valores;
    $ordenados = bubbleSort($valores);

    echo "<h3>Valores ingresados (desordenados):</h3>";
    echo implode(", ", $desordenados);

    echo "<h3>Valores ordenados con Bubble Sort:</h3>";
    echo implode(", ", $ordenados);
}
?>
    
</body>
</html>