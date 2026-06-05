function digitsSum(inputInt){
    // Creo una variable llamada suma y la inicio en 0.
    // Aquí voy a ir acumulando el valor de cada dígito.
    let suma = 0;

    // Recorro el número como si fuera un texto.
    // Uso inputInt.length para saber cuántos dígitos tiene.
    for(let i = 0; i < inputInt.length; i++){

        // Tomo cada dígito usando su posición.
        // Después lo convierto a número con parseInt()
        // y lo agrego a la variable suma.
        suma += parseInt(inputInt[i]);
    }

    // Cuando termino de recorrer todos los dígitos,
    // regreso un mensaje con el resultado final.
    return "El resultado es: " + suma;
}

document.getElementById('Calcular')
.addEventListener('click', function(){

    // Leo el valor que el usuario escribió en el input.
    let numero = document.getElementById('numero').value;

    // Envío ese valor a mi función digitsSum()
    // para que calcule la suma de sus dígitos.
    let resultadofinal = digitsSum(numero);

    // Muestro el resultado dentro del párrafo con id "resultado".
    document.getElementById('resultado').textContent = resultadofinal;

    // También muestro el resultado en una alerta.
    alert(resultadofinal);
});