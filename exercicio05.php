<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 05 - Verificar se dois números formam um número amigo</title>
</head>
<body>
    <form method="POST" action="">
        <label for="number">Digite o número 1:</label>
        <input type="text" name="numero1" id="numero1" required>
        <br><br>
        <label for="number">Digite o número 2:</label>
        <input type="text" name="numero2" id="numero2" required>
        <button type="submit" name="verificar_numeros_amigos">Verificar números</button>
    </form>
    
    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST['verificar_numeros_amigos'])) {
                $numero1 = $_POST['numero1'];
                $numero2 = $_POST['numero2'];

                // Função para calcular a soma dos divisores próprios
                function somaDivisores($n) {
                    $soma = 0;
                    for ($i = 1; $i < $n; $i++) {
                        if ($n % $i == 0) {
                            $soma += $i;
                        }
                    }
                    return $soma;
                }

                // Verifica se os números são amigos
                if (somaDivisores($numero1) == $numero2 && somaDivisores($numero2) == $numero1) {
                    echo "<p>$numero1 e $numero2 são números amigos.</p>";
                } else {
                    echo "<p>$numero1 e $numero2 não são números amigos.</p>";
                }
            }
        }
    ?>
</body>
</html>