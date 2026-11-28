<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - MT INDUSTRIAL S.A.C.</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex align-items-center justify-content-center vh-100">
    <div class="card shadow p-4" style="width: 380px;">
        <h3 class="text-center mb-3">INICIAR SESIÓN</h3>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger py-2">Usuario o contraseña incorrectos.</div>
        <?php endif; ?>
        <form action="index.php?c=auth&a=procesarLogin" method="POST">
            <div class="mb-3">
                <label>Usuario</label>
                <input type="text" name="usuario" class="form-control" required placeholder="ej: jefe o operario">
            </div>
            <div class="mb-3">
                <label>Contraseña</label>
                <input type="password" name="clave" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Ingresar al Sistema</button>
        </form>
    </div>
</body>
</html>