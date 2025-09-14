<form method="POST" action="index.php?controller=usuario&action=update" class="card p-3 shadow-sm">
  <input type="hidden" name="id" value="<?= htmlspecialchars($usuario['id']) ?>">

  <div class="mb-3">
    <label class="form-label">Nombre</label>
    <input type="text" name="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" 
           class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" 
           class="form-control" required>
  </div>
  <button class="btn btn-primary">Actualizar</button>
  <a href="index.php?controller=usuario&action=index" class="btn btn-secondary">Volver</a>
</form>
