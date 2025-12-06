<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ordenar Nombres con Insertion Sort</title>
</head>
<body>

<h1>Ordenar lista de nombres usando Insertion Sort</h1>

<!-- FORMULARIO 1: preguntar cantidad de nombres -->
<form method="post">
    <label>Cantidad de nombres a ingresar:</label><br>
    <input type="number" name="cant" required>
    <button type="submit" name="crear">Ingresar</button>
</form>

<?php

function insertionSort($arr) {
    $n = count($arr);

    for ($i = 1; $i < $n; $i++) {
        $actual = $arr[$i];
        $j = $i - 1;

        while ($j >= 0 && strcasecmp($arr[$j], $actual) > 0) {
            $arr[$j + 1] = $arr[$j];
            $j--;
        }

        $arr[$j + 1] = $actual;
    }

    return $arr;
}

if (isset($_POST['crear'])) {
    $cant = (int)$_POST['cant'];

    echo "<h3>Ingrese los $cant nombres:</h3>";
    echo "<form method='post'>";

    for ($i = 1; $i <= $cant; $i++) {
        echo "<input type='text' name='nombres[]' placeholder='Nombre $i' required><br><br>";
    }

    echo "<input type='hidden' name='cant' value='$cant'>";
    echo "<button type='submit' name='ordenar'>Ordenar</button>";
    echo "</form>";
}

if (isset($_POST['ordenar'])) {
    $nombres = $_POST['nombres'];
    $desordenados = $nombres;
    $ordenados = insertionSort($nombres);

    echo "<h3>Lista desordenada:</h3>";
    echo implode(", ", $desordenados);

    echo "<h3>Lista ordenada alfabéticamente (Insertion Sort):</h3>";
    echo implode(", ", $ordenados);
}

?>

</body>
</html>