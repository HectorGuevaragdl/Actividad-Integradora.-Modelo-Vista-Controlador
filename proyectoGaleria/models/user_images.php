<?php include __DIR__ . '/../partials/header.php'; ?>
<h2>Imágenes de <?= htmlspecialchars($user['username']) ?></h2>
<a href="index.php?action=admin_users">← Volver a usuarios</a>
<div class="gallery-grid">
    <?php if (empty($images)): ?>
        <p>Este usuario no tiene imágenes.</p>
    <?php else: ?>
        <?php foreach ($images as $img): ?>
            <div class="gallery-item">
                <img src="<?= htmlspecialchars($img['file_path']) ?>">
                <div class="info">
                    <?= htmlspecialchars($img['original_name']) ?>
                    <a href="index.php?action=admin_user_images&user_id=<?= $user['id'] ?>&delete_image=<?= $img['id'] ?>" class="delete-btn" onclick="return confirm('Eliminar imagen de este usuario')">🗑️ Admin</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>