
<div class="container my-3">
<form method="get" action="<?= base_url('crud_usuario') ?>" class="row g-2 align-items-end mb-3">
    <div class="col-md-4">
        <label class="form-label">Nombre, apellido, usuario o email</label>
        <input type="text" name="q" class="form-control" value="<?= esc($filtros['q']) ?>">
    </div>
    <div class="col-md-3">
        <label class="form-label">Perfil</label>
        <select name="perfil_id" class="form-select">
            <option value="">Todos</option>
            <option value="1" <?= $filtros['perfil_id'] == 1 ? 'selected' : '' ?>>Administrador</option>
            <option value="2" <?= $filtros['perfil_id'] == 2 ? 'selected' : '' ?>>Cliente</option>
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">Estado</label>
        <select name="baja" class="form-select">
            <option value="">Todos</option>
            <option value="NO" <?= $filtros['baja'] === 'NO' ? 'selected' : '' ?>>Activos</option>
            <option value="SI" <?= $filtros['baja'] === 'SI' ? 'selected' : '' ?>>De baja</option>
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-dark">Filtrar</button>
        <a href="<?= base_url('crud_usuario') ?>" class="btn btn-outline-secondary">Limpiar</a>
    </div>
</form>
</div>

<?php if (session()->has('mensaje')): ?>
    <div class="alert alert-success" role="alert">
        <?= session('mensaje') ?>
    </div>
<?php endif; ?>

<div class="container-fluid mt-5">
    <div class="mt-3">
        <div class="table-responsive">
            <table class="table tabla-usuarios" id="users-list-vistaCrudUsuario">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Nombre completo</th>
                        <th>Email</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if($usuario): ?>
                        <?php foreach($usuario as $user): ?>
                            <?php $baja = $user['baja']; ?>

                            <tr>
                                <td><?= $user['usuario']; ?></td>
                                <td><?= $user['nombre']; ?> <?= $user['apellido']; ?></td>
                                <td><?= $user['email']; ?></td>

                                <td>
                                    <?php if ($baja == 'NO'): ?>
                                        <span class="badge bg-success">Activo</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactivo</span>
                                    <?php endif; ?>
                                </td>           
                                <td>
                                    <?php if ($baja == 'NO'): ?>
                                        <a href="<?= base_url('estadoUsuario/' . $user['id_usuario'] . '/SI');?>"
                                        class="btn btn-danger btn-sm">
                                        <i class="bi bi-person-x"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= base_url('estadoUsuario/' . $user['id_usuario'] . '/NO');?>"
                                        class="btn btn-success btn-sm">
                                        <i class="bi bi-person-check"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
