<?php include __DIR__ . '/../partials/header.php'; ?>

<h2>Mis imágenes</h2>

<form action="index.php?action=gallery" method="post" enctype="multipart/form-data" class="upload-form">
    <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" required>
    <button type="submit">📤 Subir imagen</button>
</form>

<div class="gallery-grid">
    <?php if (empty($images)): ?>
        <p>No tienes imágenes aún. ¡Sube tu primera imagen!</p>
    <?php else: ?>
        <?php foreach ($images as $img): ?>
            <div class="gallery-item">
                <img src="<?= htmlspecialchars($img['file_path']) ?>" alt="<?= htmlspecialchars($img['original_name']) ?>">
                <div class="info">
                    <span><?= htmlspecialchars($img['original_name']) ?></span>
                    <a href="index.php?action=gallery&delete=<?= $img['id'] ?>" class="delete-btn" onclick="return confirm('¿Eliminar esta imagen?')">🗑️</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>