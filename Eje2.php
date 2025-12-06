<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio - Merge Sort de Palabras</title>
</head>
<body>

<h1>Ordenar Palabras con Merge Sort</h1>

<!-- FORMULARIO 1: pedir cuántas palabras ingresar -->
<form method="post">
    <label>Cantidad de palabras:</label><br>
    <input type="number" name="cant" required>
    <button type="submit" name="crear">Ingresar</button>
</form>

<?php

// FUNCIÓN MERGE SORT

function mergeSort($arr) {
    if (count($arr) <= 1) {
        return $arr;
    }

    $medio = intdiv(count($arr), 2);
    $izq = mergeSort(array_slice($arr, 0, $medio));
    $der = mergeSort(array_slice($arr, $medio));

    return merge($izq, $der);
}

function merge($izq, $der) {
    $resultado = [];
    $i = $j = 0;

    while ($i < count($izq) && $j < count($der)) {
        if (strcasecmp($izq[$i], $der[$j]) <= 0) {
            $resultado[] = $izq[$i];
            $i++;
        } else {
            $resultado[] = $der[$j];
            $j++;
        }
    }

    while ($i < count($izq)) {
        $resultado[] = $izq[$i];
        $i++;
    }

    while ($j < count($der)) {
        $resultado[] = $der[$j];
        $j++;
    }

    return $resultado;
}

if (isset($_POST['crear'])) {

    $cant = (int)$_POST['cant'];

    echo "<h3>Ingresa las $cant palabras:</h3>";
    echo "<form method='post'>";

    for ($i = 1; $i <= $cant; $i++) {
        echo "<input type='text' name='palabras[]' placeholder='Palabra $i' required><br><br>";
    }

    echo "<input type='hidden' name='cant' value='$cant'>";
    echo "<button type='submit' name='ordenar'>Ordenar</button>";
    echo "</form>";
}

if (isset($_POST['ordenar'])) {

    $palabras = $_POST['palabras'];
    $desordenadas = $palabras;
    $ordenadas = mergeSort($palabras);

    echo "<h3>Lista original (desordenada):</h3>";
    echo implode(", ", $desordenadas);

    echo "<h3>Lista ordenada alfabéticamente (Merge Sort):</h3>";
    echo implode(", ", $ordenadas);
}

?>

</body>
</html>