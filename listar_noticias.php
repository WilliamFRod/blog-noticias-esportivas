<?php
require_once __DIR__ . "/conexao.php"; // garante que o arquivo seja encontrado

try {
    $stmt = $pdo->query("SELECT * FROM noticias ORDER BY data_criacao DESC");
    $noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao buscar notícias: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Listar Notícias</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .noticia { border:1px solid #ccc; padding:10px; margin-bottom:10px; }
        img { max-width:200px; display:block; margin-top:10px; }
        a { text-decoration:none; color:#f00; }
    </style>
</head>
<body>

<h1>Notícias cadastradas</h1>
<a href="adicionar_noticia.php">➕ Adicionar nova notícia</a>
<hr>

<?php if (empty($noticias)): ?>
    <p>Não há notícias cadastradas.</p>
<?php else: ?>
    <?php foreach ($noticias as $n): ?>
        <div class="noticia">
            <h2><?= htmlspecialchars($n['titulo']) ?></h2>
            <p><?= nl2br(htmlspecialchars($n['conteudo'])) ?></p>

            <?php if (!empty($n['imagem'])): ?>
                <img src="<?= htmlspecialchars($n['imagem']) ?>" alt="Imagem da notícia">
            <?php endif; ?>

            <br>
            <a href="excluir_noticia.php?id=<?= (int)$n['id'] ?>"
               onclick="return confirm('Tem certeza que deseja excluir esta notícia?');">
                ❌ Excluir
            </a>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

</body>
</html>
