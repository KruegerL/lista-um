<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 11 - Verificar se a palavra é um palíndromo</title>
</head>
<body>
     <form method="POST" action="">
        <label for="palavra">Digite a palavra:</label>
        <input type="text" name="palavra" id="palavra" required>
        <button type="submit" name="verificar_palindromo">Verificar Palíndromo</button>
    </form>

    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST['verificar_palindromo'])) {
                $palavra = $_POST['palavra'];
                $palavra_invertida = strrev($palavra);
                if ($palavra === $palavra_invertida) {
                    echo "<p>$palavra é um palíndromo.</p>";
                } else {
                    echo "<p>$palavra não é um palíndromo.</p>";
                }
            }
        }
    ?></body>
</html>