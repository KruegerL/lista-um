<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 04 - Calcular o fatorial</title>
</head>
<body>
    <form method="POST" action="">
        <label for="number">Digite um número:</label>
        <input type="text" name="numero" id="numero" required>
        <button type="submit" name="calcular_fatorial">Calcular fatorial</button>
    </form>
    
    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST['calcular_fatorial'])) {
                $numero = $_POST['numero'];
                $fatorial = 1;
                for($i = 2; $i <= $numero; $i++) {
                    $fatorial *= $i;
                }
                echo "O fatorial de $numero é $fatorial.";
            }
        }
    ?>
</body>
</html>