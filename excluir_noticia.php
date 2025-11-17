<?php
require_once "conexao.php";

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: listar_noticias.php");
    exit;
}

try {
    // buscar imagem
    $stmt = $pdo->prepare("SELECT imagem FROM noticias WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row && !empty($row['imagem'])) {
        $path = $row['imagem'];
        // só deleta se estiver dentro da pasta do projeto para evitar problemas
        $full = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);
        if (file_exists($full)) {
            unlink($full);
        }
    }

    // deletar registro
    $stmt = $pdo->prepare("DELETE FROM noticias WHERE id = ?");
    $stmt->execute([$id]);

} catch (PDOException $e) {
    die("Erro ao excluir: " . $e->getMessage());
}

header("Location: listar_noticias.php");
exit;
?>
