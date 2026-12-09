<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado do Upload</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Resultado do Upload</h1>
    <div class="mensagem">
        <?php
        $pastaDestino = "uploads/";

        if (!is_dir($pastaDestino)) {
            mkdir($pastaDestino, 0755, true);
        }

        if (isset($_FILES["arquivo"]) && $_FILES["arquivo"]["error"] === UPLOAD_ERR_OK) {
            $nomeOriginal = basename($_FILES["arquivo"]["name"]);
            $extensao = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));
            $tiposPermitidos = ["jpg", "jpeg", "png", "gif"];

            if (!in_array($extensao, $tiposPermitidos)) {
                echo "<p>Tipo de arquivo não permitido. Envie apenas imagens (JPG, JPEG, PNG, GIF).</p>";
            } elseif (getimagesize($_FILES["arquivo"]["tmp_name"]) === false) {
                echo "<p>O arquivo enviado não é uma imagem válida.</p>";
            } else {
                $novoNome = uniqid("img_", true) . "." . $extensao;
                $caminhoDestino = $pastaDestino . $novoNome;

                if (move_uploaded_file($_FILES["arquivo"]["tmp_name"], $caminhoDestino)) {
                    echo "<p>Upload realizado com sucesso!</p>";
                } else {
                    echo "<p>Erro ao salvar o arquivo na pasta de destino.</p>";
                }
            }
        } else {
            echo "<p>Nenhum arquivo válido foi enviado.</p>";
        }
        ?>
    </div>
    <a href="index.php">Ver galeria</a> | <a href="upload.php">Enviar outra imagem</a>
</body>
</html>