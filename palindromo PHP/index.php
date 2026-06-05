<?php
// Creo una función llamada isPalindrome que recibe el texto escrito por el usuario.
function isPalindrome($inputText){
    // Convierto el texto a minúsculas para que palabras como "Ana" y "ana" se evalúen igual.
    $lowerStr = strtolower($inputText);

    // Limpio el texto para quedarme solo con letras minúsculas y números.
    // Esto ayuda a ignorar espacios, signos o caracteres especiales.
    $cleanedStr = preg_replace("/[^a-z0-9]/", "", $lowerStr);

    // Creo una versión invertida del texto limpio.
    $reversedStr = strrev($cleanedStr);

    // Comparo el texto limpio contra el texto invertido.
    // Si son iguales, regreso true; si no, regreso false.
    return $cleanedStr === $reversedStr;
}

// Inicializo las variables que usaré para mostrar el resultado en pantalla.
$resultado = "";
$inputText = "";

// Verifico si el formulario fue enviado usando el método POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtengo el texto que el usuario escribió en el input.
    // Si no existe, uso una cadena vacía como valor por defecto.
    $inputText = $_POST['inputText'] ?? '';

    // Envío el texto a mi función isPalindrome() y guardo el resultado booleano.
    $isPalindrome = isPalindrome($inputText);

    // Uso el booleano para construir el mensaje que verá el usuario.
    if ($isPalindrome) {
        $resultado = $inputText . " sí es un palíndromo 😁";
    } else {
        $resultado = $inputText . " no es un palíndromo 😢";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Palíndromo php</title>
</head>
<body>
    <h1>¿Es un palíndromo?</h1>

    <!-- Creo un formulario que enviará el texto al mismo archivo usando POST -->
    <form method="POST">
        <!-- Input donde el usuario escribe la palabra o frase que quiere evaluar -->
        <input type="text" name="inputText" placeholder="Escribe una palabra" required>

        <!-- Botón para enviar el formulario y ejecutar la validación -->
        <button type="submit">Verificar</button>
    </form>

    <!-- Muestro el resultado generado por PHP -->
    <p><?php echo $resultado; ?></p>
</body>
</html>