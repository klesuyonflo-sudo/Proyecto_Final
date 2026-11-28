<?php require_once 'header.php'; ?>

<!-- Mensajes de confirmación de acciones -->
<?php if (isset($_GET['msg'])): ?>
    <?php $prodNombre = isset($_GET['prod']) ? htmlspecialchars($_GET['prod']) : 'El producto'; ?>
    <?php if ($_GET['msg'] === 'editado'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            ✅ <strong>¡Actualizado!</strong> El producto <strong><?= $prodNombre; ?></strong> fue modificado correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['msg'] === 'creado'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            ✅ <strong>¡Registrado!</strong> Se agregó <strong><?= $prodNombre; ?></strong> al inventario.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['msg'] === 'eliminado'): ?>
        <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
            🗑️ El producto <strong>"<?= $prodNombre; ?>"</strong> fue eliminado del catálogo.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['msg'] === 'error_eliminar'): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            ⛔ <strong>Acción bloqueada:</strong> No se puede eliminar <strong>"<?= $prodNombre; ?>"</strong> porque ya tiene historial de entradas o salidas registradas.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['msg'] === 'entrada_ok'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            📥 <strong>¡Ingreso registrado!</strong> El stock se ha actualizado correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['msg'] === 'salida_ok'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            📤 <strong>¡Despacho confirmado!</strong> Se descontó el stock del inventario.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
<?php endif; ?>

<!-- Alerta de Stock Crítico -->
<?php if (!empty($criticos)): ?>
<div class="alert alert-danger shadow-sm mb-4">
    <h5 class="alert-heading">⚠️ ALERTA DE STOCK CRÍTICO</h5>
    <ul class="mb-0">
        <?php foreach ($criticos as $c): ?>
            <li><strong><?= htmlspecialchars($c['nombre']); ?></strong> (Stock Actual: <?= $c['stock_actual']; ?> | Mínimo: <?= $c['stock_minimo']; ?>)</li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Inventario General de Productos</h2>
    <?php if ($_SESSION['rol'] === 'Jefe de Almacen'): ?>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalProd">+ Nuevo Producto</button>
    <?php endif; ?>
</div>


<!-- Panel de Búsqueda y Filtros Dinámicos -->
<div class="card shadow-sm mb-3 border-0 bg-white">
    <div class="card-body">
        <form action="index.php" method="GET" class="row g-2 align-items-end">
            <input type="hidden" name="c" value="producto">
            <input type="hidden" name="a" value="index">

            <div class="col-md-4">
                <label class="form-label fw-bold small text-muted">Buscar Producto / Código / Ubicación</label>
                <input type="text" name="buscar" class="form-control" 
                       placeholder="Ej: Cocina, PRO-01, Pasillo 1..." 
                       value="<?= htmlspecialchars($buscar); ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold small text-muted">Categoría</label>
                <select name="categoria" class="form-select">
                    <option value="">-- Todas las categorías --</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?= $cat['id_categoria']; ?>" <?= ($id_categoria == $cat['id_categoria']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($cat['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold small text-muted">Estado de Stock</label>
                <select name="estado" class="form-select">
                    <option value="">-- Todos los estados --</option>
                    <option value="critico" <?= ($estado === 'critico') ? 'selected' : ''; ?>>⚠️ Solo Stock Crítico</option>
                    <option value="normal" <?= ($estado === 'normal') ? 'selected' : ''; ?>>✅ Stock Normal</option>
                </select>
            </div>

            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-dark w-100">Filtrar</button>
                <a href="index.php?c=producto&a=index" class="btn btn-outline-secondary" title="Limpiar filtros">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Código</th>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Ubicación</th>
                    <th>Stock Actual</th>
                    <th>Stock Mín.</th>
                    <th>Estado</th>
                    <?php if ($_SESSION['rol'] === 'Jefe de Almacen'): ?>
                        <th class="text-center">Acciones</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $p): ?>
                <tr class="<?= ($p['stock_actual'] <= $p['stock_minimo']) ? 'table-danger' : ''; ?>">
                    <td><strong><?= htmlspecialchars($p['codigo']); ?></strong></td>
                    <td><?= htmlspecialchars($p['nombre']); ?></td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars($p['categoria_nombre']); ?></span></td>
                    <td><?= htmlspecialchars($p['ubicacion']); ?></td>
                    <td><strong><?= $p['stock_actual']; ?></strong></td>
                    <td><?= $p['stock_minimo']; ?></td>
                    <td>
                        <?php if ($p['stock_actual'] <= $p['stock_minimo']): ?>
                            <span class="badge bg-danger">CRÍTICO</span>
                        <?php else: ?>
                            <span class="badge bg-success">NORMAL</span>
                        <?php endif; ?>
                    </td>
                    <?php if ($_SESSION['rol'] === 'Jefe de Almacen'): ?>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-warning"
                                data-bs-toggle="modal" 
                                data-bs-target="#modalEditar"
                                data-id="<?= $p['id_producto']; ?>"
                                data-codigo="<?= htmlspecialchars($p['codigo']); ?>"
                                data-nombre="<?= htmlspecialchars($p['nombre']); ?>"
                                data-categoria="<?= $p['id_categoria']; ?>"
                                data-ubicacion="<?= htmlspecialchars($p['ubicacion']); ?>"
                                data-minimo="<?= $p['stock_minimo']; ?>">
                            Editar
                        </button>
                        <a href="index.php?c=producto&a=eliminar&id=<?= $p['id_producto']; ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Seguro que deseas eliminar el producto <?= htmlspecialchars($p['nombre']); ?>?');">
                            Eliminar
                        </a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ÚNICO MODAL EDITAR (Afuera de la tabla para que no se dañe el diseño) -->
<div class="modal fade" id="modalEditar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="index.php?c=producto&a=editar" method="POST" class="modal-content bg-white">
            <div class="modal-header bg-warning">
                <h5 class="modal-title fw-bold">Editar Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id_producto" id="edit_id">
                <div class="mb-2">
                    <label class="form-label">Código</label>
                    <input type="text" name="codigo" id="edit_codigo" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Categoría</label>
                    <select name="id_categoria" id="edit_categoria" class="form-select">
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat['id_categoria']; ?>"><?= htmlspecialchars($cat['nombre']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Ubicación (Pasillo/Estante)</label>
                    <input type="text" name="ubicacion" id="edit_ubicacion" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Stock Mínimo</label>
                    <input type="number" name="stock_minimo" id="edit_minimo" class="form-control" min="1" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-warning fw-bold">Actualizar Cambios</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL NUEVO PRODUCTO -->
<div class="modal fade" id="modalProd" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="index.php?c=producto&a=guardar" method="POST" class="modal-content bg-white">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Registrar Nuevo Producto</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label">Código</label>
                    <input type="text" name="codigo" class="form-control" placeholder="Ej: PRO-05" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Nombre del Producto</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Categoría</label>
                    <select name="id_categoria" class="form-select">
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat['id_categoria']; ?>"><?= htmlspecialchars($cat['nombre']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Ubicación (Pasillo/Estante)</label>
                    <input type="text" name="ubicacion" class="form-control" placeholder="Ej: Pasillo 1 - Estante C" required>
                </div>
                <div class="row">
                    <div class="col-6 mb-2">
                        <label class="form-label">Stock Inicial</label>
                        <input type="number" name="stock_actual" class="form-control" value="0" min="0" required>
                    </div>
                    <div class="col-6 mb-2">
                        <label class="form-label">Stock Mínimo</label>
                        <input type="number" name="stock_minimo" class="form-control" value="5" min="1" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- Script para llenar el modal de Editar con los datos de la fila seleccionada -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEditar = document.getElementById('modalEditar');
    if (modalEditar) {
        modalEditar.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('edit_id').value = button.getAttribute('data-id');
            document.getElementById('edit_codigo').value = button.getAttribute('data-codigo');
            document.getElementById('edit_nombre').value = button.getAttribute('data-nombre');
            document.getElementById('edit_categoria').value = button.getAttribute('data-categoria');
            document.getElementById('edit_ubicacion').value = button.getAttribute('data-ubicacion');
            document.getElementById('edit_minimo').value = button.getAttribute('data-minimo');
        });
    }
});
</script>

<?php require_once 'footer.php'; ?>