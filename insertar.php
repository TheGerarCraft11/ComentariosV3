<?php
require 'db.php';
session_start();

$autor = trim($_POST['autor'] ?? '');
$mensaje = trim($_POST['mensaje'] ?? '');
$article_id = isset($_POST['article_id']) ? (int)$_POST['article_id'] : 0;

// Validación simple
if ($autor === '' || $mensaje === '' || $article_id <= 0) {
    header('Location: index.php?article=' . $article_id . '&error=empty');
    exit;
}

// Limitar longitud (prevención básica)
if (strlen($autor) > 100 || strlen($mensaje) > 2000) {
    header('Location: index.php?article=' . $article_id . '&error=length');
    exit;
}

// Insertar con prepared statement
$stmt = $mysqli->prepare("INSERT INTO comentarios (article_id, autor, mensaje) VALUES (?, ?, ?)");
if (!$stmt) {
    error_log("Prepare failed: " . $mysqli->error);
    die("Error interno.");
}
$stmt->bind_param('iss', $article_id, $autor, $mensaje);

if ($stmt->execute()) {
    header('Location: index.php?article=' . $article_id . '&success=1');
    exit;
} else {
    error_log("Insert failed: " . $stmt->error);
    die("No se pudo guardar el comentario.");
}
$stmt->close();
$mysqli->close();
?>
