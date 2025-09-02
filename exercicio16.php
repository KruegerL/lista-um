<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 16 - Receber nome e idade e informar se já pode votar</title>
</head>
<body>
    <form method="POST" action="">
        <label for="nome">Digite seu nome:</label>
        <input type="text" name="nome" id="nome" required>
        <label for="idade">Digite sua idade:</label>
        <input type="text" name="idade" id="idade" required>
        <button type="submit" name="verificar_voto">Verificar Voto</button>
    </form>

    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST['verificar_voto'])) {
                $nome = $_POST['nome'];
                $idade = $_POST['idade'];
                if ($idade >= 16) {
                    echo "<p>$nome, você já pode votar.</p>";
                } else {
                    echo "<p>$nome, você ainda não pode votar.</p>";
                }
            }
        }
    ?>
</body>
</html>