<h2 class="text-center">Factura</h2>
<hr>
<h5>Número de factura: <?= $cabecera_id ?></h5>
<div class="row">
    <div class="col-md-6">
        <h5>Emisor:</h5>
        <p>Tienda GLOW UP S.A</p>
        <p>Dirección: Argentina, Cts 3400, AR</p>
    </div>
    <div class="col-md-6">
        <h5>Cliente:</h5>
        <p>Nombre y Apellido: <?= $nombre_apellido ?></p>
    </div>
</div>
<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Descripción</th>
                <th>Cantidad</th>
                <th>Precio unitario</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ventas_detalle as $item) : ?>
                <?php if ($item['venta_id'] == $cabecera_id) : ?>
                    <tr>
                        <?php foreach ($productos as $producto) : ?>
                            <?php if ($producto['id_producto'] == $item['producto_id']) : ?>
                                <td><?= $producto['nombre_prod'] ?></td>
                            <?php endif ?>
                        <?php endforeach ?>
                        <td><?= $item['cantidad'] ?></td>
                        <td><?= $item['precio'] ?></td>
                        <td><?= $item['cantidad'] * $item['precio'] ?></td>
                    </tr>
                <?php endif ?>
            <?php endforeach ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-end">Total:</td>
                <td><?= $total ?></td>
            </tr>
        </tfoot>
    </table>
</div>