<div class="container my-3">
    <form method="get" action="<?= base_url('crea_producto') ?>"
          class="row g-2 align-items-end justify-content-center">

        <div class="col-md-4">
            <label class="form-label">Nombre del producto</label>
            <input type="text" name="nombre" class="form-control" value="<?= esc($filtros['nombre']) ?>">
        </div>

        <div class="col-md-3">
            <label class="form-label">Categoría</label>
            <select name="categoria_id" class="form-select">
                <option value="">Todas</option>
                <?php foreach ($categorias as $c): ?>
                    <option value="<?= $c['id_categoria'] ?>" <?= $filtros['categoria_id'] == $c['id_categoria'] ? 'selected' : '' ?>>
                        <?= esc($c['descripcion']) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <div class="col-md-auto d-flex gap-2">
            <button class="btn btn-dark">Buscar</button>
            <a href="<?= base_url('crea_producto') ?>" class="btn btn-outline-secondary">Limpiar</a>
        </div>
    </form>
</div>

<?php if (session()->has('mensaje')): ?>
    <div class="alert alert-success" role="alert">
        <?= session('mensaje') ?>
    </div>
<?php endif; ?>
<div class = "container-fluid mt-2">
    <div class= "d-flex justify-content-end">
        <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalAltaProducto">
    <i class="bi bi-plus-circle"></i> Agregar nuevo producto
</button>
    </div>
<div class="mt-3">
    <div class= "table-responsive">
        <table class= "table table-success table-striped" id="users-list">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Precio de Venta</th>
                    <th>Stock</th>
                    <th>Imagen</th>
                    <th>Accion</th>
                </tr>
            </thead>
<tbody>
    <?php if($producto): ?>

        <?php foreach($producto as $prod): ?>
            <?php $eliminado = $prod['eliminado']; ?>   
                  <tr>
                    <td><?php echo $prod['nombre_prod']; ?></td>
                    <td><?php echo $prod['precio']; ?></td>
                    <td><?php echo $prod['precio_vta']; ?></td>
                    <td>
                        <?php if ($prod['stock'] <= $prod['stock_min']): ?>
                            <span class="text-danger fw-bold">
                                <?php echo $prod['stock']; ?> <small class="badge bg-danger">Poco stock</small>
                                <br>
                                
                            </span>
                                <?php else: ?>
                                <span class="text-success fw-bold">
                                <?php echo $prod['stock']; ?><small class="badge bg-success"> <i class="bi bi-check-circle"></i> Alto stock </small>

                                <br>
                            </span>
                        <?php endif; ?>
                    </td>
                    <?php $imagen= $prod['imagen']; ?>
            <td> <img height="70px" width="85px"src="<?=base_url()?>/assets/img/<?=$imagen?>"></td>
            <td>
                <a href="<?= base_url('editar/' . $prod['id_producto']); ?>" class="btn btn-primary btn-sm">Editar</a>

                <?php if ($prod['eliminado'] == 'NO'): ?>
                    <a href="<?= base_url('estado_producto/' . $prod['id_producto'] . '/SI'); ?>" 
                    class="btn btn-danger btn-sm" onclick="return confirm('¿Desea eliminar el producto?')">
                    <i class="bi bi-trash"></i> Eliminar
                    </a>
                <?php else: ?>
                    <a href="<?= base_url('estado_producto/' . $prod['id_producto'] . '/NO'); ?>" 
                    class="btn btn-success btn-sm" onclick="return confirm('¿Desea restaurar el producto?')">
                    <i class="bi bi-arrow-counterclockwise"></i> Restaurar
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

                <!--Modal de "agregar producto nuevo" -->         
 <div class="modal fade" id="modalAltaProducto" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Agregar Nuevo Producto</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <form action="<?= base_url('store') ?>" method="POST" enctype="multipart/form-data">
        <div class="modal-body">
            
            <div class="mb-3">
                <label class="form-label">Nombre del Producto</label>
                <input type="text" name="nombre_prod" class="form-control" value="<?= old('nombre_prod') ?>" required>
                <?php if (session('validation') && session('validation')->hasError('nombre_prod')): ?>
                    <div class="text-danger small mt-1"><?= session('validation')->getError('nombre_prod') ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Categoría</label>
                <select class="form-control" name="categoria" id="categoria" required>
                    <option value="">Seleccionar Categoria</option>
                    <?php foreach ($categorias as $categoria) { ?>
                        <option value="<?php echo $categoria['id_categoria']; ?>" <?= old('categoria') == $categoria['id_categoria'] ? 'selected' : '' ?>>
                            <?php echo $categoria['id_categoria'] . ". " . $categoria['descripcion']; ?>
                        </option>
                    <?php } ?>
                </select>
                <?php if (session('validation') && session('validation')->hasError('categoria')): ?>
                    <div class="text-danger small mt-1"><?= session('validation')->getError('categoria') ?></div>
                <?php endif; ?>
            </div>

            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label">Precio Costo</label>
                    <input type="number" name="precio" class="form-control" value="<?= old('precio') ?>" min="1" required>
                    <?php if (session('validation') && session('validation')->hasError('precio')): ?>
                        <div class="text-danger small mt-1"><?= session('validation')->getError('precio') ?></div>
                    <?php endif; ?>
                </div>
                    <!--Tal vez este en el futuro se calcule solo-->
                    
                <div class="mb-3">
                <label class="form-label">Precio de Venta</label>
                <input type="number" name="precio_vta" class="form-control" value="<?= old('precio_vta') ?>" min="1" required>
                <?php if (session('validation') && session('validation')->hasError('precio_vta')): ?>
                    <div class="text-danger small mt-1"><?= session('validation')->getError('precio_vta') ?></div>
                <?php endif; ?>
            </div>

                <div class="col-6 mb-3">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" class="form-control" value="<?= old('stock') ?>" min="1" required>
                    <?php if (session('validation') && session('validation')->hasError('stock')): ?>
                        <div class="text-danger small mt-1"><?= session('validation')->getError('stock') ?></div>
                    <?php endif; ?>
                </div>
            
            <div class="col-6 mb-3">
                <label class="form-label">Stock Mínimo</label>
                <input type="number" name="stock_min" class="form-control" value="<?= old('stock_min') ?>" min="0" required>
                <?php if (session('validation') && session('validation')->hasError('stock_min')): ?>
                    <div class="text-danger small mt-1"><?= session('validation')->getError('stock_min') ?></div>
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <label class="form-label">Imagen</label>
                <input type="file" name="imagen" class="form-control" required>
                <?php if (session('validation') && session('validation')->hasError('imagen')): ?>
                    <div class="text-danger small mt-1"><?= session('validation')->getError('imagen') ?></div>
                <?php endif; ?>
            </div>

        </div>

        
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-success">Guardar Producto</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        <?php if (session('validation')): ?>
            var miModal = new bootstrap.Modal(document.getElementById('modalAltaProducto'));
            miModal.show();
        <?php endif; ?>
    });
</script>

