<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 18 - Entre 3 números, informar qual o maior</title>
</head>
<body>
    <form method="POST" action="">
        <label for="numero1">Digite o primeiro número:</label>
        <input type="text" name="numero1" id="numero1" required>
        <label for="numero2">Digite o segundo número:</label>
        <input type="text" name="numero2" id="numero2" required>
        <label for="numero3">Digite o terceiro número:</label>
        <input type="text" name="numero3" id="numero3" required>
        <button type="submit" name="verificar_maior">Verificar Maior</button>
    </form>

    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST['verificar_maior'])) {
                $numero1 = $_POST['numero1'];
                $numero2 = $_POST['numero2'];
                $numero3 = $_POST['numero3'];

                $maior = $numero1;

                if ($numero2 > $maior) {
                    $maior = $numero2;
                }
                if ($numero3 > $maior) {
                    $maior = $numero3;
                }

                echo "<p>O maior número é: <strong>$maior</strong></p>";
            }
        }
    ?>
</body>
</html>