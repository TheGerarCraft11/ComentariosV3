<?php
require 'db.php';        // importa la conexión
session_start();         // necesario si más adelante agregas CSRF

// Obtener el id del artículo (por URL ?article=1)
$article_id = isset($_GET['article']) ? (int)$_GET['article'] : 1;

// Preparar y ejecutar consulta para traer el artículo
$artStmt = $mysqli->prepare("SELECT id, titulo, contenido, fecha FROM articulos WHERE id = ?");
$artStmt->bind_param('i', $article_id);
$artStmt->execute();
$artResult = $artStmt->get_result();
$art = $artResult->fetch_assoc();
$artStmt->close();

if (!$art) {
    echo "<h2>Artículo no encontrado</h2>";
    exit;
}

// Preparar consulta para traer comentarios relacionados
$comStmt = $mysqli->prepare("SELECT autor, mensaje, fecha FROM comentarios WHERE article_id = ? ORDER BY fecha DESC");
$comStmt->bind_param('i', $article_id);
$comStmt->execute();
$comResult = $comStmt->get_result();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($art['titulo']) ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <article>
    <h1><?= htmlspecialchars($art['titulo']) ?></h1>
    <p><?= nl2br(htmlspecialchars($art['contenido'])) ?></p>
    <small>Publicado: <?= $art['fecha'] ?></small>
  </article>

  <section id="comentarios">
    <h2>Comentarios</h2>

    <form action="insertar.php" method="post">
      <input type="hidden" name="article_id" value="<?= $art['id'] ?>">
      <label>Nombre:</label><br>
      <input type="text" name="autor" required maxlength="100"><br>
      <label>Comentario:</label><br>
      <textarea name="mensaje" required maxlength="2000"></textarea><br>
      <button type="submit">Enviar comentario</button>
    </form>

    <hr>
    <?php while ($row = $comResult->fetch_assoc()): ?>
      <div class="comentario">
        <b><?= htmlspecialchars($row['autor'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></b>
        <small>(<?= $row['fecha'] ?>)</small>
        <p><?= nl2br(htmlspecialchars($row['mensaje'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) ?></p>
      </div>
    <?php endwhile; ?>

  </section>
</body>
</html>
<?php
$comStmt->close();
$mysqli->close();
?>