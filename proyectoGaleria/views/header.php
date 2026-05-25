<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería de Imágenes</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>📸 Mi Galería</h1>
            <nav>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span>Hola, <?= htmlspecialchars($_SESSION['username']) ?> (<?= $_SESSION['role'] ?>)</span>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="index.php?action=admin_users">👥 Admin Usuarios</a>
                    <?php endif; ?>
                    <a href="index.php?action=gallery">🏠 Mi Galería</a>
                    <a href="index.php?action=logout">🔓 Cerrar sesión</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="container">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>