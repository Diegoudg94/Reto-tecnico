function isPalindrome(inputStr){
    // Convierto el texto a minúsculas para que no importe si el usuario escribe mayúsculas o minúsculas.
    // También elimino cualquier carácter que no sea una letra o número.
    const cleanedStr = inputStr.toLowerCase().replace(/[^a-z0-9]/g, '');

    // Divido el texto limpio en caracteres, lo invierto y lo vuelvo a unir.
    // Así obtengo la versión al revés del texto ingresado.
    const reversedStr = cleanedStr.split('').reverse().join('');

    // Comparo el texto limpio con su versión invertida.
    // Si son iguales, regreso true; si no, regreso false.
    return cleanedStr === reversedStr;
}

function checkPalindrome(){
    // Leo el texto que el usuario escribió en el input.
    const inputText = document.getElementById('inputText').value;

    // Selecciono el elemento donde voy a mostrar el resultado.
    const resultElement = document.getElementById('result');

    // Llamo a mi función isPalindrome() para saber si el texto es palíndromo.
    // Si la función regresa true, muestro un mensaje positivo.
    if(isPalindrome(inputText)){
        resultElement.textContent = `"${inputText}" es un palíndromo. 😁`;
    } else {
        // Si la función regresa false, muestro que no es palíndromo.
        resultElement.textContent = `"${inputText}" no es un palíndromo. 😓`;
    }
}