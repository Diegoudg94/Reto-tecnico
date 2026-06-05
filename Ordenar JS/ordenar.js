 function integerSort(inputArray) {
            // Creo una copia del array original para no modificarlo directamente.
            let arrayCopy = [...inputArray];

            // Uso Bubble Sort para ordenar manualmente los números.
            for (let i = 0; i < arrayCopy.length; i++) {

                // Comparo cada elemento con el siguiente.
                for (let j = 0; j < arrayCopy.length - 1; j++) {

                    // Si el número actual es mayor que el siguiente,
                    // los intercambio de posición.
                    if (arrayCopy[j] > arrayCopy[j + 1]) {
                        let temp = arrayCopy[j];
                        arrayCopy[j] = arrayCopy[j + 1];
                        arrayCopy[j + 1] = temp;
                    }
                }
            }

            // Regreso la nueva lista ya ordenada.
            return arrayCopy;
        }

        function sortNumbers() {
            // Leo el texto que el usuario escribió en el input.
            let input = document.getElementById('numberInput').value;

            // Separo el texto usando comas y convierto cada valor a número.
            let numbers = input.split(",").map(function(num) {
                return parseFloat(num.trim());
            });

            // Mando el array de números a mi función integerSort().
            let sortedNumbers = integerSort(numbers);

            // Muestro el resultado en pantalla.
            document.getElementById('sortedResult').textContent = "Resultado: " + sortedNumbers.join(", ");
        }