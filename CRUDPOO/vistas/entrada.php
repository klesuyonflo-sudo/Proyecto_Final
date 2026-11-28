<?php require_once 'header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-success text-white"><h5>Registrar Entrada de Stock</h5></div>
            <div class="card-body">
                <form action="index.php?c=movimiento&a=guardarEntrada" method="POST">
                    <div class="mb-3"><label>N° Guía de Remisión</label><input type="text" name="num_guia" class="form-control" required></div>
                    <div class="mb-3"><label>Producto</label>
                        <select name="id_producto" class="form-select">
                            <?php foreach ($productos as $p): ?>
                                <option value="<?= $p['id_producto']; ?>"><?= $p['nombre']; ?> (Stock: <?= $p['stock_actual']; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3"><label>Cantidad</label><input type="number" name="cantidad" class="form-control" min="1" required></div>
                    <button type="submit" class="btn btn-success w-100">Guardar Ingreso</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once 'footer.php'; ?>