<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 13 - Converter Celsius para Fahrenheit</title>
</head>
<body>
    <form method="POST" action="">
        <label for="celsius">Digite a temperatura em Celsius:</label>
        <input type="text" name="celsius" id="celsius" required>
        <button type="submit" name="converter">Converter</button>
    </form>

    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST['converter'])) {
                $celsius = $_POST['celsius'];
                $fahrenheit = ($celsius * 9/5) + 32;
                echo "<p>A temperatura em Fahrenheit é: <strong>$fahrenheit</strong></p>";
            }
        }
    ?>
</body>
</html>