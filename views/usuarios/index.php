<a href="index.php?controller=usuario&action=create" class="btn btn-success mb-2">
  Nuevo Usuario
</a>

<table class="table table-bordered">
  <thead class="table-light">
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Email</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($usuarios)): ?>
      <?php foreach ($usuarios as $u): ?>
      <tr>
        <td><?= htmlspecialchars($u['id']) ?></td>
        <td><?= htmlspecialchars($u['nombre']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td>
          <a href="index.php?controller=usuario&action=edit&id=<?= $u['id'] ?>" 
             class="btn btn-warning btn-sm">Editar</a>
          <a href="index.php?controller=usuario&action=delete&id=<?= $u['id'] ?>" 
             class="btn btn-danger btn-sm">Eliminar</a>
        </td>
      </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="4" class="text-center">No hay usuarios registrados</td></tr>
    <?php endif; ?>
  </tbody>
</table>
