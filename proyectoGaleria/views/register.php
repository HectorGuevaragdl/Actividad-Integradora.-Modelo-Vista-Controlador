<!-- login.php -->
<?php include __DIR__ . '/../partials/header.php'; ?>
<h2>Iniciar sesión</h2>
<form method="post" action="index.php?action=login">
    <input type="text" name="username" placeholder="Usuario" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <label><input type="checkbox" name="remember"> Recordarme (cookie)</label>
    <button type="submit">Ingresar</button>
</form>
<p>¿No tienes cuenta? <a href="index.php?action=register">Regístrate</a></p>
<?php include __DIR__ . '/../partials/footer.php'; ?>