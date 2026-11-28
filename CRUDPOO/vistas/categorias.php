<?php require_once 'header.php'; ?>

<!-- Alertas visuales de Categorías -->
<?php if (isset($_GET['msg'])): ?>
    <?php 
        $ant = isset($_GET['ant']) ? htmlspecialchars($_GET['ant']) : '';
        $nue = isset($_GET['nue']) ? htmlspecialchars($_GET['nue']) : '';
        $catNom = isset($_GET['cat']) ? htmlspecialchars($_GET['cat']) : 'La categoría';
    ?>
    <?php if ($_GET['msg'] === 'creado'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            ✅ <strong>¡Registrada!</strong> La nueva categoría se guardó correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['msg'] === 'editado'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            ✅ <strong>¡Actualizada!</strong> El nombre de la categoría <strong>"<?= $ant; ?>"</strong> fue modificado a <strong>"<?= $nue; ?>"</strong>.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['msg'] === 'eliminado'): ?>
        <div class="alert alert-warning alert-dismissible fade show shadow-sm">
            🗑️ La categoría <strong>"<?= $catNom; ?>"</strong> fue eliminada correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['msg'] === 'error_eliminar'): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            ⛔ <strong>Acción bloqueada:</strong> No se puede eliminar <strong>"<?= $catNom; ?>"</strong> porque tiene productos asociados en el inventario.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif ($_GET['msg'] === 'duplicado'): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            ⚠️ <strong>Error:</strong> Ya existe una categoría con ese mismo nombre.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
<?php endif; ?>

<div class="row">
    <!-- Formulario Nueva Categoría -->
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">Nueva Categoría</div>
            <div class="card-body">
                <form action="index.php?c=categoria&a=guardar" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nombre de la Línea / Categoría</label>
                        <input type="text" name="nombre" class="form-control" placeholder="Ej: Repuestos Industriales" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Guardar Categoría</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabla Lista de Categorías -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">Lista de Categorías</div>
            <div class="card-body table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categorias as $cat): ?>
                        <tr>
                            <td><strong><?= $cat['id_categoria']; ?></strong></td>
                            <td><?= htmlspecialchars($cat['nombre']); ?></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-warning"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditCat"
                                        data-id="<?= $cat['id_categoria']; ?>"
                                        data-nombre="<?= htmlspecialchars($cat['nombre']); ?>">
                                    Editar
                                </button>
                                <a href="index.php?c=categoria&a=eliminar&id=<?= $cat['id_categoria']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('¿Seguro que deseas eliminar la categoría <?= htmlspecialchars($cat['nombre']); ?>?');">
                                    Eliminar
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Editar Categoría -->
<div class="modal fade" id="modalEditCat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="index.php?c=categoria&a=editar" method="POST" class="modal-content bg-white">
            <div class="modal-header bg-warning">
                <h5 class="modal-title fw-bold">Editar Categoría</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id_categoria" id="edit_cat_id">
                <div class="mb-3">
                    <label class="form-label">Nombre de la Categoría</label>
                    <input type="text" name="nombre" id="edit_cat_nombre" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-warning fw-bold">Actualizar</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEditCat = document.getElementById('modalEditCat');
    if (modalEditCat) {
        modalEditCat.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('edit_cat_id').value = button.getAttribute('data-id');
            document.getElementById('edit_cat_nombre').value = button.getAttribute('data-nombre');
        });
    }
});
</script>

<?php require_once 'footer.php'; ?>