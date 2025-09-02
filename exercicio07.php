<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 07 - Verificar se o número é perfeito</title>
</head>
<body>
    <form method="POST" action="">
        <label for="number">Digite o número:</label>
        <input type="text" name="numero" id="numero" required>
        <button type="submit" name="verificar_numero_perfeito">Verificar número</button>
    </form>
    
    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST['verificar_numero_perfeito'])) {
                $numero = $_POST['numero'];

                
                function somaDivisores($n) {
                    $soma = 0;
                    for ($i = 1; $i < $n; $i++) {
                        if ($n % $i == 0) {
                            $soma += $i;
                        }
                    }
                    return $soma;
                }

                $resultado = somaDivisores($numero);
                if ($resultado == $numero) {
                    echo "<p>$numero é um número perfeito.</p>";
                } else {
                    echo "<p>$numero não é um número perfeito.</p>";
                }
            }
        }
    ?>
</body>
</html>