<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 15 - Calcular IMC a partir do peso e altura e exibir a categoria</title>
</head>
<body>
    <form method="POST" action="">
        <label for="peso">Digite o peso (kg):</label>
        <input type="text" name="peso" id="peso" required>
        <label for="altura">Digite a altura (m):</label>
        <input type="text" name="altura" id="altura" required>
        <button type="submit" name="calcular_imc">Calcular IMC</button>
    </form>

    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST['calcular_imc'])) {
                $peso = $_POST['peso'];
                $altura = $_POST['altura'];
                $imc = $peso / ($altura * $altura);
                echo "<p>Seu IMC é: <strong>$imc</strong></p>";
                if ($imc < 18.5) {
                    echo "<p>Categoria: Abaixo do peso</p>";
                } elseif ($imc < 24.9) {
                    echo "<p>Categoria: Peso normal</p>";
                } elseif ($imc < 29.9) {
                    echo "<p>Categoria: Sobrepeso</p>";
                } else {
                    echo "<p>Categoria: Obesidade</p>";
                }
            }
        }
    ?>
</body>
</html>