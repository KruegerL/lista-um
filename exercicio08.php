<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 08 - Quantos pares existem entre 1 e o número escolhido</title>
</head>
<body>
    <form method="POST" action="">
        <label for="number">Digite o número:</label>
        <input type="text" name="numero" id="numero" required>
        <button type="submit" name="verificar_pares">Verificar pares</button>
    </form>
    
    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST['verificar_pares'])) {
                $numero = $_POST['numero'];
                $contagem = 0;
                for ($i = 1; $i <= $numero; $i++) {
                    if ($i % 2 == 0) {
                        $contagem++;
                    }
                }
                echo "<p>Existem $contagem números pares entre 1 e $numero.</p>";
            }
        }
    ?>
</body>
</html>