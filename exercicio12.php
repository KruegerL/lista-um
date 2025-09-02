<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 12 - Verificar a quantidade de vogais em uma palavra</title>
</head>
<body>
    <form method="POST" action="">
        <label for="palavra">Digite a palavra:</label>
        <input type="text" name="palavra" id="palavra" required>
        <button type="submit" name="verificar_vogais">Verificar Vogais</button>
    </form>

    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST['verificar_vogais'])) {
                $palavra = $_POST['palavra'];
                $vogais = preg_match_all('/[aeiou]/i', $palavra);
                echo "<p>A palavra <strong>$palavra</strong> contém <strong>$vogais</strong> vogais.</p>";
            }
        }
    ?>
</body>
</html>