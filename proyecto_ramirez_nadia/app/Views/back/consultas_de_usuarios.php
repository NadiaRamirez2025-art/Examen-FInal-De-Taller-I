<div class="container my-3">
<form method="get" action="<?= base_url('listar_consultas') ?>" class="row g-2 align-items-end mb-3">
    <div class="col-md-2">
        <label class="form-label">Fecha desde</label>
        <input type="date" name="desde" class="form-control" value="<?= esc($filtros['desde'] ?? '') ?>">
    </div>
    <div class="col-md-2">
        <label class="form-label">Fecha hasta</label>
        <input type="date" name="hasta" class="form-control" value="<?= esc($filtros['hasta'] ?? '') ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">Nombre, email o usuario</label>
        <input type="text" name="q" class="form-control" value="<?= esc($filtros['q'] ?? '') ?>">
    </div>
    <div class="col-md-2">
        <label class="form-label">Motivo</label>
        <input type="text" name="motivo" class="form-control" value="<?= esc($filtros['motivo'] ?? '') ?>">
    </div>
    <div class="col-md-1">
        <label class="form-label">Estado</label>
        <select name="respondido" class="form-select">
            <option value="">Todas</option>
            <option value="NO" <?= ($filtros['respondido'] ?? '') === 'NO' ? 'selected' : '' ?>>Pendientes</option>
            <option value="SI" <?= ($filtros['respondido'] ?? '') === 'SI' ? 'selected' : '' ?>>Respondidas</option>
        </select>
    </div>
    <div class="col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-dark">Filtrar</button>
        <a href="<?= base_url('listar_consultas') ?>" class="btn btn-outline-secondary">Limpiar</a>
    </div>
</form>
</div>

<?php if (empty($consultas)): ?>
    <div class="alert alert-info text-center">No se encontraron consultas con esos filtros.</div>
<?php endif ?>

<div class="container-fluid justify-content-center">
    <div class="text-center">
   
    </div>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="mt-3 mb-3 ms-3 me-3 h4 text-center alert alert-success alert-dismissible">
            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            <?= session()->getFlashdata('success') ?>
            
        </div>
    <?php endif; ?>
    <div class="text-center p-4">
        
        <div class="table-responsive">
   
            <?php if (!empty($consultas)): ?>
            <table class="table table-bordered table-hover table-striped ml-3">
                <thead>
                    <tr>           
                        <th>Usuario Registrado</th>
                        <th>Usuario No Registrado</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Fecha Envio</th>
                        <th>Motivo de Consulta</th>
                        <th>Consulta</th>
                        <th>Estado de Consulta</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($consultas as $consulta): ?>
                        <tr>
                           
                            <td><?php echo esc($consulta['usuario']); ?></td>

                            <td>
                                <?php echo empty($consulta['usuario']) ? '<span class="text-danger fw-bold">USUARIO NO REGISTRADO</span>' : '-'; ?>
                            </td>
                            <td><?php echo esc($consulta['nombre_emisor']); ?></td>
                            <td><?php echo esc($consulta['email']); ?></td>
                            <td><?php echo esc($consulta['fecha_envio']); ?></td>
                            <td><?php echo esc($consulta['motivo']); ?></td>
                            <td><?php echo esc($consulta['mensaje']); ?></td>
                            
                            <td>
                                <?php if ($consulta['respondido'] == 'NO'): ?>
                                    <span class="badge bg-warning text-dark">Pendiente</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Respondido</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php if ($consulta['respondido'] == 'NO'): ?>
                                    <a href="<?= base_url('estado_consulta/' . $consulta['id_mensaje'] . '/SI'); ?>" 
                                    class="btn btn-danger btn-sm">
                                    <i class="bi bi-chat-left-dots"></i> Responder
                                    </a>
                                <?php else: ?>
                                    <a href="<?= base_url('estado_consulta/' . $consulta['id_mensaje'] . '/NO'); ?>" 
                                    class="btn btn-success btn-sm">
                                    <i class="bi bi-chat-left-check-fill"></i> Respondido
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
            </table>
                    <?php else: ?>
                <p>No se encontraron consultas.</p>
            <?php endif; ?>
        </div>
    </div>
</div>


