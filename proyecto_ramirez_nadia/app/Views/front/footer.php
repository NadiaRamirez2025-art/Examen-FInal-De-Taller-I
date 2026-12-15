

<footer class="bg-dark text-white mt-5 pb-4">

    <?php if (session()->get('perfil_id') == 1): ?>

        <!-- Footer exclusivo para administrador -->
        <div class="text-center py-4">
            <p class="mb-0">
                Panel de Administración - © 2026 Tienda Glow Up
            </p>
        </div>

    <?php else: ?>

        <!-- Footer original para usuarios -->
        <div class="row text-center text-md-left">

            <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-warning">Ayuda</h5>
                <hr class="mb-4">
                <p><a href="terminosyUsos" target="blank" class="text-white" style="text-decoration:none">Terminos y Usos</a></p>
                <p><a href="comercializacion" target="blank" class="text-white" style="text-decoration:none">Comercializacion</a></p>
            </div>

            <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-warning">Sobre nosotros</h5>
                <hr class="mb-4">
                <p><a href="quienesSomos" target="blank" class="text-white" style="text-decoration:none">Quienes somos</a></p>
            </div>

            <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-warning">Contacto</h5>
                <hr class="mb-4">
                <p><a href="contacto" target="blank" class="text-white" style="text-decoration:none">Contacto</a></p>
            </div>

        </div>

    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</footer>

<script src="assets/js/bootstrap.bundle.min.js" integrity="" crossorigin=""></script>

<!-- CSS de Bootstrap -->
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap JavaScript y jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

</body>
</html>
