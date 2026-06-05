<?php
// Creo una función llamada digitsSum que recibe un número como parámetro.
function digitsSum($inputInt){
    // Inicializo la variable suma en 0.
    // Aquí voy a ir acumulando la suma de cada dígito.
    $suma = 0;

    // Recorro el número dígito por dígito.
    // strlen($inputInt) me ayuda a saber cuántos caracteres tiene el número.
    for($i = 0; $i < strlen($inputInt); $i++){
        // Tomo cada dígito según su posición,
        // lo convierto a número entero con intval()
        // y lo agrego a la variable suma.
        $suma += intval($inputInt[$i]);
    }

    // Al terminar el recorrido, regreso el resultado final.
    return $suma;
}

// Creo una variable para guardar el resultado.
// La dejo vacía al inicio para que no muestre nada antes de enviar el formulario.
$resultado = " ";

// Verifico si el formulario fue enviado usando el método POST.
if($_SERVER["REQUEST_METHOD"] == "POST"){
    // Obtengo el número que el usuario escribió en el input.
    $numero = $_POST["numero"];

    // Envío ese número a mi función digitsSum()
    // y guardo el resultado en la variable $resultado.
    $resultado = digitsSum($numero);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suma de números PHP</title>
</head>
<body>

<!-- Creo un formulario que enviará los datos usando el método POST -->
<form method="post" action="#">

    <!-- Input donde el usuario escribe el número -->
    <input type="number" name="numero">

    <!-- Botón para enviar el formulario y ejecutar el cálculo -->
    <button type="submit">Calcular</button>

    <!-- Muestro el resultado calculado por PHP -->
    <p>Resultado: <?= $resultado ?></p>

    <?php if($_SERVER["REQUEST_METHOD"] == "POST"){ ?>
        <script>
            // Muestro una alerta con el resultado después de enviar el formulario.
            alert("El resultado es: <?= $resultado ?>");
        </script>
    <?php } ?>

</form>

</body>
</html>