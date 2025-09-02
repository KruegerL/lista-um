<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 17 - Receber data e validar se é uma data valida</title>
</head>
<body>
    <form method="POST" action="">
        <label for="data">Digite a data (dd/mm/aaaa):</label>
        <input type="text" name="data" id="data" required>
        <button type="submit" name="verificar_data">Verificar Data</button>
    </form>

    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST['verificar_data'])) {
                $data = $_POST['data'];
                $partes = explode('/', $data);
                if(count($partes) == 3) {
                    list($dia, $mes, $ano) = $partes;
                    if(checkdate($mes, $dia, $ano)) {
                        echo "<p>A data <strong>$data</strong> é válida.</p>";
                    } else {
                        echo "<p>A data <strong>$data</strong> não é válida.</p>";
                    }
                } else {
                    echo "<p>Formato de data inválido. Use dd/mm/aaaa.</p>";
                }
            }
        }
    ?>
</body>
</html>