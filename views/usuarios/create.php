<form method="POST" action="index.php?controller=usuario&action=store" class="card p-3 shadow-sm">
  <div class="mb-3">
    <label class="form-label">Nombre</label>
    <input type="text" name="nombre" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <button class="btn btn-primary">Guardar</button>
  <a href="index.php?controller=usuario&action=index" class="btn btn-secondary">Volver</a>
</form>
