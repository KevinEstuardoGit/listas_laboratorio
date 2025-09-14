<?php
// Evitar acceso directo al layout (opcional, redirige al index)
// Ajusta la ruta si tu index.php está en otra carpeta
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
    header('Location: ../index.php');
    exit;
}

// Definir valores por defecto para evitar "Undefined variable"
$contenido = $contenido ?? '';
$titulo   = $titulo   ?? 'Sistema MVC - Usuarios';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
 

  <!-- Contenido inyectado desde el controlador -->
  <?= $contenido ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
