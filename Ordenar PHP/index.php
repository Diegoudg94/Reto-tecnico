<?php

function integerSort($inputArray) {
    // Creo una copia del array original para no modificarlo directamente.
    $arrayCopy = $inputArray;

    // Uso Bubble Sort para ordenar los números manualmente.
    for ($i = 0; $i < count($arrayCopy); $i++) {

        // Comparo cada número con el siguiente.
        for ($j = 0; $j < count($arrayCopy) - 1; $j++) {

            // Si el número actual es mayor que el siguiente,
            // los intercambio de posición.
            if ($arrayCopy[$j] > $arrayCopy[$j + 1]) {
                $temp = $arrayCopy[$j];
                $arrayCopy[$j] = $arrayCopy[$j + 1];
                $arrayCopy[$j + 1] = $temp;
            }
        }
    }

    // Regreso la nueva lista ordenada.
    return $arrayCopy;
}

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibo el texto escrito por el usuario.
    $numeros = $_POST["numbers"];

    // Separo el texto usando las comas.
    $arrayNumeros = explode(",", $numeros);

    // Creo un nuevo array para guardar los números ya convertidos.
    $numerosConvertidos = [];

    // Recorro cada elemento, le quito espacios y lo convierto a número entero.
    foreach ($arrayNumeros as $numero) {
        $numerosConvertidos[] = intval(trim($numero));
    }

    // Ordeno los números usando mi función propia, sin usar sort().
    $numerosOrdenados = integerSort($numerosConvertidos);

    // Convierto el array ordenado en texto para mostrarlo en pantalla.
    $resultado = implode(", ", $numerosOrdenados);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ordenar PHP</title>
</head>
<body>
    <h1>El orden de los números</h1>

    <form action="#" method="post">
        <input type="text" name="numbers" placeholder="Ejemplo: 5, 3, 8, 1">
        <button type="submit">Ordenar</button>
    </form>

    <p>Resultado: <?= $resultado ?></p>
</body>
</html>