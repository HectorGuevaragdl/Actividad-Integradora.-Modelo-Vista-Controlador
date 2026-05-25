<?php include __DIR__ . '/../partials/header.php'; ?>
<h2>Administración de Usuarios</h2>
<table class="admin-table">
    <thead>
        <tr><th>ID</th><th>Usuario</th><th>Rol</th><th>Fecha registro</th><th>Acciones</th></tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['username']) ?></td>
            <td><?= $user['role'] ?></td>
            <td><?= $user['created_at'] ?></td>
            <td>
                <a href="index.php?action=admin_user_images&user_id=<?= $user['id'] ?>">📷 Ver imágenes</a>
                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                    <a href="index.php?action=admin_users&delete_user=<?= $user['id'] ?>" class="delete-btn" onclick="return confirm('¿Eliminar usuario y todas sus imágenes?')">🗑️ Eliminar usuario</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php include __DIR__ . '/../partials/footer.php'; ?>