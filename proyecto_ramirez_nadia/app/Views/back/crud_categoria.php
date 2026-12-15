<div class="container my-3">
    <form method="get" action="<?= base_url('crud_categoria') ?>"
          class="row g-2 align-items-end justify-content-center">

        <div class="col-md-5">
            <label class="form-label">Nombre de la categoría</label>
            <input type="text" name="q" class="form-control"
                   value="<?= esc($filtros['q'] ?? '') ?>">
        </div>

        <div class="col-md-3">
            <label class="form-label">Estado</label>
            <select name="estado" class="form-select">
                <option value="">Todas</option>
                <option value="NO" <?= ($filtros['estado'] ?? '') === 'NO' ? 'selected' : '' ?>>Activas</option>
                <option value="SI" <?= ($filtros['estado'] ?? '') === 'SI' ? 'selected' : '' ?>>Eliminadas</option>
            </select>
        </div>

        <div class="col-md-auto d-flex gap-2">
            <button type="submit" class="btn btn-dark">Buscar</button>
            <a href="<?= base_url('crud_categoria') ?>" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    </form>
</div>

<?php if (session()->has('mensaje')): ?>
    <div class="alert alert-success" role="alert">
        <?= session('mensaje') ?>
    </div>
<?php endif; ?>
<div class="container-fluid p-2 mt-10">
        <div class="d-flex justify-content-end gap-2">
        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalAgregarCategoria">
        <i class="bi bi-plus-circle"></i> Agregar Categoría
    </button>
    </div>

    <div class="mt-2 table-responsive">
        <table class="table table-success table-striped" id="crudcategoria">
            <thead>
                <tr>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if($categorias): ?>
                    <?php foreach($categorias as $categoria): ?>
                        <?php $eliminada = $categoria['categoria_eliminada']; ?>
                        <tr>
                            <td><?php echo $categoria['descripcion']; ?></td>
                            <td>
                                <?php if ($eliminada == 'NO'): ?>
                                    <span class="badge bg-success">Activa</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Eliminada</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($eliminada == 'NO'): ?>
                                    <button type="button" 
                                        class="btn btn-primary btn-sm" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEditarCategoria"
                                        data-bs-id="<?= $categoria['id_categoria']; ?>"
                                        data-bs-descripcion="<?= $categoria['descripcion']; ?>">
                                    <i class="bi bi-pencil-square"></i> Editar
                                    </button>
                                    
                                    <a href="<?php echo base_url('estado_Categoria/' . $categoria['id_categoria'] . '/SI');?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('¿Seguro que desea eliminar esta categoría?')">
                                        <i class="bi bi-trash"></i> Eliminar
                                    </a>
                                <?php else: ?>
                                    <a href="<?php echo base_url('estado_Categoria/' . $categoria['id_categoria'] . '/NO');?>" 
                                       class="btn btn-success btn-sm" 
                                       onclick="return confirm('¿Desea reestablecer esta categoría?')">
                                        <i class="bi bi-arrow-counterclockwise"></i> Reestablecer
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

<div class="modal fade" id="modalAgregarCategoria" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Nueva Categoría</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <form action="<?php echo base_url('guardarCategoria'); ?>" method="POST">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nombre de la Categoría</label>
            <input type="text" name="descripcion" class="form-control" required placeholder="Ej: Rimel ">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
      </form>
      
    </div>
  </div>
</div>

<!-- Ventana flotante para el botón "editar"-->

<div class="modal fade" id="modalEditarCategoria" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Categoría</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?php echo base_url('actualizarCategoria'); ?>" method="POST">
        <div class="modal-body">
          <input type="hidden" name="id_categoria" id="edit_id">
          
          <div class="mb-3">
            <label class="form-label">Descripción</label>
            <input type="text" name="descripcion" class="form-control" id="edit_descripcion" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Actualizar Cambios</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
    const modalEditar = document.getElementById('modalEditarCategoria');
    modalEditar.addEventListener('show.bs.modal', event => {
        // Botón que disparó el modal
        const button = event.relatedTarget;
        
        // Extraer info de los atributos data-bs-*
        const id = button.getAttribute('data-bs-id');
        const descripcion = button.getAttribute('data-bs-descripcion');
        
        // Actualizar los inputs del modal
        modalEditar.querySelector('#edit_id').value = id;
        modalEditar.querySelector('#edit_descripcion').value = descripcion;
    });
</script>