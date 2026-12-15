<div class="container my-3">
<form method="get" action="<?= base_url('muestra_ventas') ?>" class="row g-2 align-items-end mb-3">
    <div class="col-md-2">
        <label class="form-label">Fecha desde</label>
        <input type="date" name="desde" class="form-control" value="<?= esc($filtros['desde'] ?? '') ?>">
    </div>
    <div class="col-md-2">
        <label class="form-label">Fecha hasta</label>
        <input type="date" name="hasta" class="form-control" value="<?= esc($filtros['hasta'] ?? '') ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">Usuario (nombre, apellido o email)</label>
        <input type="text" name="usuario" class="form-control" value="<?= esc($filtros['usuario'] ?? '') ?>">
    </div>
    <div class="col-md-2">
        <label class="form-label">Forma de pago</label>
        <select name="forma_pago" class="form-select">
            <option value="">Todas</option>
            <?php foreach (['efectivo' => 'Efectivo', 'transferencia' => 'Transferencia',
                            'tarjeta_credito' => 'Tarjeta de crédito', 'tarjeta_debito' => 'Tarjeta de débito'] as $v => $t): ?>
                <option value="<?= $v ?>" <?= ($filtros['forma_pago'] ?? '') === $v ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach ?>
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-dark">Filtrar</button>
        <a href="<?= base_url('muestra_ventas') ?>" class="btn btn-outline-secondary">Limpiar</a>
    </div>
</form>
</div>

<?php if (empty($v_ventas_cabecera)): ?>
    <div class="alert alert-info text-center">No se encontraron ventas con esos filtros.</div>
<?php endif ?>


<<div class="container-fluid justify-content-center">

    <div class="container-fluid d-flex justify-content-center">
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="text-center w-50 alert alert-success alert-dismissible fade show" role="alert">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif ?>
    </div>

    <div class="text-center p-4">
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped ml-3">
                <thead>
                    <tr>
                        <th>Número de Venta</th>
                        <th>Fecha de Venta</th>
                        <th>Nombre Usuario</th>
                        <th>Forma pago</th>
                        <th>Total</th>
                        <th>Ver detalle</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($v_ventas_cabecera as $venta_cabecera): ?>
                        <tr>
                            <td><?= $venta_cabecera['id_cabecera'] ?></td>
                            <td><?= $venta_cabecera['fecha'] ?></td>
                            <td><?= $venta_cabecera['nombre'] ?> <?= $venta_cabecera['apellido'] ?></td>
                            <td><?= ucfirst($venta_cabecera['forma_pago']) ?></td>
                            <td><?= $venta_cabecera['total_venta'] ?></td>
                            <td>
                                <button type="button" class="btn btn-primary btn-sm btn-detalle"
                                        data-url="<?= base_url('detalle_venta/' . $venta_cabecera['id_cabecera']) ?>">
                                    Ver detalle
                                </button>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal del detalle -->
<div class="modal fade" id="modalDetalle" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalle de Venta</h5>
                
            </div>
            <div class="modal-body" id="modalDetalleBody">
                Cargando...
            </div>
            
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.btn-detalle').forEach(function (btn) {
    btn.addEventListener('click', function () {
        const body = document.getElementById('modalDetalleBody');
        body.innerHTML = 'Cargando...';

        const modal = new bootstrap.Modal(document.getElementById('modalDetalle'));
        modal.show();

        fetch(btn.dataset.url)
            .then(function (r) { return r.text(); })
            .then(function (html) { body.innerHTML = html; })
            .catch(function () { body.innerHTML = 'No se pudo cargar el detalle.'; });
    });
});
</script>