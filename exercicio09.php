<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 09 - Exibir a soma dos números, entre dois números</title>
</head>
<body>
    <form method="POST" action="">
        <label for="number">Digite o número 1:</label>
        <input type="text" name="numero1" id="numero1" required>
        <br><br>
        <label for="number">Digite o número 2:</label>
        <input type="text" name="numero2" id="numero2" required>
        <button type="submit" name="verificar_numeros">Verificar números</button>
    </form>
    
    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST['verificar_numeros'])) {
                $numero1 = $_POST['numero1'];
                $numero2 = $_POST['numero2'];

                
                function somaNumeros($n1, $n2) {
                    $soma = 0;
                    for ($i = $n1; $i <= $n2; $i++) {
                        $soma += $i;
                    }
                    return $soma;
                }

                
                echo "<p>A soma dos números entre $numero1 e $numero2 é: " . somaNumeros($numero1, $numero2) . "</p>";
            }
        }
    ?>   
</body>
</html>        