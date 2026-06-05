# Reto Técnico Clever Internship

## Descripción general

Este proyecto corresponde al desafío inicial de Clever Internship. El reto consiste en resolver tres ejercicios básicos de lógica de programación:

1. Suma de dígitos.
2. Verificación de palíndromos.
3. Ordenamiento de una lista de números enteros.

El objetivo principal del reto es demostrar comprensión de funciones, ciclos, condicionales, manejo de strings, arrays y algoritmos básicos de ordenamiento.

El desafío no especifica un lenguaje obligatorio, por lo que desarrollé soluciones en JavaScript y PHP para practicar ambos enfoques. JavaScript permite una solución interactiva desde el navegador, mientras que PHP permite trabajar con formularios procesados desde el servidor.

---

## 1. Suma de dígitos

### Descripción

El primer ejercicio pide crear una función llamada `digitsSum(inputInt)` que reciba un número entero y regrese la suma de todos sus dígitos.

Por ejemplo:

```txt
Input: 12345
Proceso: 1 + 2 + 3 + 4 + 5
Output: 15

1. Recibir el número.
2. Crear una variable acumuladora llamada suma.
3. Recorrer cada dígito del número.
4. Convertir cada dígito a entero.
5. Sumarlo a la variable acumuladora.
6. Regresar el resultado final.

## 2. Verificación de palíndromos
2. Palíndromos

Descripción

El segundo ejercicio pide crear una función llamada isPalindrome(inputStr) que reciba un texto y regrese un booleano indicando si el texto es o no un palíndromo.

Un palíndromo es una palabra o frase que se lee igual de izquierda a derecha que de derecha a izquierda.

lógica utilizada

1. Recibir el texto ingresado por el usuario.
2. Convertir el texto a minúsculas.
3. Eliminar espacios, signos o caracteres especiales.
4. Crear una versión invertida del texto.
5. Comparar el texto limpio con el texto invertido.
6. Regresar true si son iguales o false si son diferentes.

Input: Ana

Después de convertir a minúsculas:
ana

Texto invertido:
ana

Resultado:
true

Conceptos aplicados

* Funciones booleanas.
* Manipulación de strings.
* Conversión a minúsculas.
* Comparación estricta.
* Condicionales if / else.

### 3. Ordenamiento de una lista de números enteros

### Descripción El tercer ejercicio pide crear una función llamada integerSort(inputArray) que reciba una lista desordenada de números enteros y devuelva una nueva lista ordenada en orden ascendente.

Ejemplo
Input: [5, -2, 10, 0, 3, -7]
Output: [-7, -2, 0, 3, 5, 10]

Una restricción importante es que no se permite usar funciones nativas de ordenamiento como sort(), sorted() o Arrays.sort(). Además, la función debe devolver una nueva lista y no modificar la lista original.

Lógica utilizada

Para resolver este ejercicio, implementé un algoritmo de ordenamiento propio usando Bubble Sort.

Bubble Sort compara cada elemento con el siguiente. Si el elemento actual es mayor que el siguiente, ambos elementos intercambian posición. Este proceso se repite hasta que la lista queda ordenada.

La lógica general es:

1. Recibir una lista de números.
2. Crear una copia de la lista original.
3. Recorrer la copia usando ciclos anidados.
4. Comparar cada número con el siguiente.
5. Si el número actual es mayor que el siguiente, intercambiarlos.
6. Repetir el proceso hasta ordenar toda la lista.
7. Regresar la nueva lista ordenada.

Ejemplo visual

Input: [1, 7, 2]

Comparo 1 y 7:
1 es menor que 7, no cambio nada.

Comparo 7 y 2:
7 es mayor que 2, los intercambio.

Resultado:
[1, 2, 7]

Conceptos aplicados

* Arrays.
* Ciclos anidados.
* Comparación de valores.
* Intercambio de variables usando variable temporal.
* Algoritmo Bubble Sort.
* Creación de una copia para no modificar el array original.

## Estructura del proyecto

RETO TÉCNICO CLEVER/
│
├── read.md
│
├── Ordenar JS/
│   ├── index.html
│   └── ordenar.js
│
├── Ordenar PHP/
│   └── index.php
│
├── palindromo PHP/
│   └── index.php
│
├── Palindromos JS/
│   ├── index.html
│   └── palindromo.js
│
├── suma de numeros JS/
│   ├── index.html
│   └── numeros.js
│
└── Suma de numeros php/
    └── index.php

```md

## Organización de las soluciones

Separé cada ejercicio por carpeta y por lenguaje para mantener el proyecto ordenado y fácil de revisar.

Cada ejercicio tiene una versión en JavaScript y una versión en PHP:

- Suma de dígitos en JavaScript.

- Suma de dígitos en PHP.

- Palíndromos en JavaScript.

- Palíndromos en PHP.

- Ordenamiento en JavaScript.

- Ordenamiento en PHP.

Las versiones en JavaScript funcionan directamente en el navegador usando archivos `.html` y `.js`.

Las versiones en PHP requieren ejecutarse desde un servidor local usando:

```bash

php -S localhost:8000
