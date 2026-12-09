<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enviar Imagem</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Enviar Imagem</h1>
    <form action="processa_upload.php" method="post" enctype="multipart/form-data">
        <label for="arquivo">Selecione a imagem:</label>
        <input type="file" id="arquivo" name="arquivo" accept=".jpg,.jpeg,.png,.gif,image/jpeg,image/png,image/gif" required>
        <button type="submit">Enviar</button>
    </form>
    <br>
    <a href="index.php">Voltar para a galeria</a>
</body>
</html>