<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 6 - Exibir divisores de um número</title>
</head>
<body>
     <form method="POST" action="">
        <label for="number">Digite o número:</label>
        <input type="text" name="numero" id="numero" required>
        <button type="submit" name="verificar_divisores">Verificar divisores</button>
    </form>

    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST['verificar_divisores'])) {
                $numero = $_POST['numero'];
                echo "<h3>Divisores de $numero:</h3>";
                for ($i = 1; $i <= $numero; $i++) {
                    if ($numero % $i == 0) {
                        echo "$i ";
                    }
                }
            }
        }
    ?>
</body>
</html>