<?php
function isPalindrome($inputText){
    $lowerStr = strtolower($inputText);
$cleanedStr = preg_replace("/[^a-z0-9]/", "", $lowerStr);
    $reversedStr = strrev($cleanedStr);

    return $cleanedStr === $reversedStr;
}

$resultado = "";
$inputText = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputText = $_POST['inputText'] ?? '';
    $isPalindrome = isPalindrome($inputText);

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
    <form method ="POST">
        <input type="text" name="inputText" placeholder="Escribe una palabra" required>
        <button type="submit">Verificar</button>
    </form>
    <p><?php echo $resultado; ?></p>
      

</body>
</html>