<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeria de Imagens</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Galeria de Imagens</h1>
    <a href="upload.php">Enviar nova imagem</a>
    <hr>

    <h2>Imagens enviadas:</h2>
    <div class="galeria">
        <?php
        $pasta = "uploads/";
        $extensoesImagem = ["jpg", "jpeg", "png", "gif"];
        $imagensEncontradas = false;

        if (is_dir($pasta)) {
            $arquivos = scandir($pasta);

            foreach ($arquivos as $arquivo) {
                if ($arquivo !== "." && $arquivo !== "..") {
                    $caminhoArquivo = $pasta . $arquivo;
                    $extensao = strtolower(pathinfo($arquivo, PATHINFO_EXTENSION));

                    if (is_file($caminhoArquivo) && in_array($extensao, $extensoesImagem)) {
                        $imagensEncontradas = true;
                        $srcSeguro = htmlspecialchars($caminhoArquivo, ENT_QUOTES, "UTF-8");
                        $altSeguro = htmlspecialchars($arquivo, ENT_QUOTES, "UTF-8");

                        echo "<div class=\"card-imagem\">
                                <img src=\"{$srcSeguro}\" alt=\"{$altSeguro}\">
                              </div>";
                    }
                }
            }
        }

        if (!$imagensEncontradas) {
            echo "<p>Nenhuma imagem encontrada.</p>";
        }
        ?>
    </div>
</body>
</html>