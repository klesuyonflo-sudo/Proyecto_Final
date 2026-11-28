<?php require_once 'header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-danger text-white"><h5>Registrar Salida / Despacho</h5></div>
            <div class="card-body">
                <?php if (isset($_GET['error']) && $_GET['error'] === 'stock'): ?>
                    <div class="alert alert-danger">
                        <strong>¡Error de Despacho!</strong> Stock insuficiente para retirar la cantidad solicitada.
                    </div>
                <?php endif; ?>


                <form action="index.php?c=movimiento&a=guardarSalida" method="POST">
                    <div class="mb-3"><label>Producto</label>
                        <select name="id_producto" class="form-select">
                            <?php foreach ($productos as $p): ?>
                                <option value="<?= $p['id_producto']; ?>"><?= $p['nombre']; ?> (Disponible: <?= $p['stock_actual']; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3"><label>Destino / Tienda</label><input type="text" name="destino" class="form-control" required></div>
                    <div class="mb-3"><label>Cantidad a Retirar</label><input type="number" name="cantidad" class="form-control" min="1" required></div>
                    <button type="submit" class="btn btn-danger w-100">Confirmar Salida</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once 'footer.php'; ?>