<div class="card p-3 shadow-sm">
  <p>¿Seguro que deseas eliminar al usuario <strong><?= htmlspecialchars($usuario['nombre']) ?></strong>?</p>
  <form method="POST" action="index.php?controller=usuario&action=destroy">
    <input type="hidden" name="id" value="<?= htmlspecialchars($usuario['id']) ?>">
    <button class="btn btn-danger">Eliminar</button>
    <a href="index.php?controller=usuario&action=index" class="btn btn-secondary">Cancelar</a>
  </form>
</div>
