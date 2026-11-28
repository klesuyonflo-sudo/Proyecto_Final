<?php require_once 'header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>📋 Historial de Movimientos (Kardex)</h2>
    <span class="badge bg-secondary fs-6">Total registros: <?= count($movimientos); ?></span>
</div>

<!-- Formulario de Filtros Dinámicos (Igual al laboratorio Semana 15) -->
<div class="card shadow-sm mb-4 border-0">
    <div class="card-header bg-dark text-white fw-bold">Filtros de Búsqueda Avanzada</div>
    <div class="card-body">
        <form action="index.php" method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="c" value="movimiento">
            <input type="hidden" name="a" value="historial">

            <div class="col-md-3">
                <label class="form-label small fw-bold">Producto / Guía / Destino</label>
                <input type="text" name="buscar" class="form-control" 
                       placeholder="Ej: Cocina, GR-2026, Tienda..." 
                       value="<?= htmlspecialchars($buscar); ?>">
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold">Tipo Movimiento</label>
                <select name="tipo" class="form-select">
                    <option value="">-- Todos --</option>
                    <option value="ENTRADA" <?= ($tipo === 'ENTRADA') ? 'selected' : ''; ?>>📥 Entradas</option>
                    <option value="SALIDA" <?= ($tipo === 'SALIDA') ? 'selected' : ''; ?>>📤 Salidas</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-bold">Usuario Responsable</label>
                <select name="usuario" class="form-select">
                    <option value="">-- Todos los usuarios --</option>
                    <?php foreach ($usuarios as $u): ?>
                        <option value="<?= $u['id_usuario']; ?>" <?= ($id_usuario == $u['id_usuario']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($u['nombre']); ?> (<?= $u['rol']; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold">Fecha Inicio</label>
                <input type="date" name="fecha_inicio" class="form-control" value="<?= htmlspecialchars($fecha_inicio); ?>">
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold">Fecha Fin</label>
                <input type="date" name="fecha_fin" class="form-control" value="<?= htmlspecialchars($fecha_fin); ?>">
            </div>

            <div class="col-12 d-flex justify-content-end gap-2">
                <a href="index.php?c=movimiento&a=historial" class="btn btn-outline-secondary">Limpiar Filtros</a>
                <button type="submit" class="btn btn-primary px-4">🔍 Buscar Movimientos</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabla de Resultados -->
<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Fecha y Hora</th>
                    <th>Tipo</th>
                    <th>Código</th>
                    <th>Producto</th>
                    <th>N° Guía / Destino</th>
                    <th>Cantidad</th>
                    <th>Usuario Responsable</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($movimientos)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No se encontraron movimientos registrados con esos criterios.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($movimientos as $m): ?>
                    <tr>
                        <td><?= date('d/m/Y H:i', strtotime($m['fecha'])); ?></td>
                        <td>
                            <?php if ($m['tipo'] === 'ENTRADA'): ?>
                                <span class="badge bg-success">📥 ENTRADA</span>
                            <?php else: ?>
                                <span class="badge bg-danger">📤 SALIDA</span>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= htmlspecialchars($m['prod_codigo']); ?></strong></td>
                        <td><?= htmlspecialchars($m['prod_nombre']); ?></td>
                        <td><?= htmlspecialchars($m['detalle']); ?></td>
                        <td class="fw-bold <?= ($m['tipo'] === 'ENTRADA') ? 'text-success' : 'text-danger'; ?>">
                            <?= ($m['tipo'] === 'ENTRADA') ? '+' : '-'; ?><?= $m['cantidad']; ?> und.
                        </td>
                        <td><?= htmlspecialchars($m['usuario_responsable']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'footer.php'; ?>