<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 14 - Verificar se um ano é bissexto</title>
</head>
<body>
    <form method="POST" action="">
        <label for="ano">Digite o ano:</label>
        <input type="text" name="ano" id="ano" required>
        <button type="submit" name="verificar_bissexto">Verificar ano</button>
    </form>

    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST['verificar_bissexto'])) {
                $ano = $_POST['ano'];
                if ((($ano % 4 == 0) && ($ano % 100 != 0)) || ($ano % 400 == 0)) {
                    echo "<p>$ano é um ano bissexto.</p>";
                } else {
                    echo "<p>$ano não é um ano bissexto.</p>";
                }
            }
        }
    ?>
</body>
</html>