<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 10 - Exibir a sequência Fibonacci até o número escolhido</title>
</head>
<body>
    <form method="POST" action="">
        <label for="number">Digite o número:</label>
        <input type="text" name="numero" id="numero" required>
        <button type="submit" name="verificar_fibonacci">Verificar Fibonacci</button>
    </form>
    
    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST['verificar_fibonacci'])) {
                $numero = $_POST['numero'];
                $fibonacci = [0, 1];
                while (end($fibonacci) < $numero) {
                    $fibonacci[] = $fibonacci[count($fibonacci) - 1] + $fibonacci[count($fibonacci) - 2];
                }
                echo "<h3>Sequência Fibonacci até $numero:</h3>";
                echo implode(", ", $fibonacci);
            }
        }
    ?>
</body>
</html>