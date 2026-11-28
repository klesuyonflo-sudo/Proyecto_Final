<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>MT INDUSTRIAL S.A.C. - Almacén</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php?c=producto&a=index">MT INDUSTRIAL S.A.C.</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="index.php?c=producto&a=index">Inventario / Stock</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?c=categoria&a=index">Categorías</a></li>
        <li class="nav-item"><a class="nav-link text-success" href="index.php?c=movimiento&a=entrada">+ Entrada</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="index.php?c=movimiento&a=salida">- Salida</a></li>

        <li class="nav-item"><a class="nav-link text-info fw-semibold" href="index.php?c=movimiento&a=historial">📋 Historial / Filtros</a></li>
      </ul>
      <span class="navbar-text text-white me-3">
        <?= $_SESSION['usuario']; ?> (<?= $_SESSION['rol']; ?>)
      </span>
      <a href="index.php?c=auth&a=logout" class="btn btn-outline-light btn-sm">Salir</a>
    </div>
  </div>
</nav>
<div class="container mt-4">