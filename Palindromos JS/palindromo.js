function isPalindrome(inputStr){
            const cleanedStr = inputStr.toLowerCase().replace(/[^a-z0-9]/g, '');
            const reversedStr = cleanedStr.split('').reverse().join('');
            return cleanedStr === reversedStr;

        }

        function checkPalindrome(){
            const inputText = document.getElementById('inputText').value;
            const resultElement = document.getElementById('result');
            if(isPalindrome(inputText)){
                resultElement.textContent = `"${inputText}" es un palíndromo. 😁`;
            } else {
                resultElement.textContent = `"${inputText}" no es un palíndromo. 😓`;
            }
        }
