<div class="container py-5">
    <div class="row g-5"> <div class="col-lg-5">
            <h5 class="fw-bold text-uppercase mb-4" style="letter-spacing: 2px;">Contacto</h5>
            <hr class="mb-4" style="width: 50px; border-top: 2px solid #000; opacity: 1;">
            
            <div class="mb-4">
                <p class="mb-3"><i class="fas fa-envelope me-3"></i>tiendaOnline@gmail.com</p>
                <p class="mb-3"><i class="fas fa-phone me-3"></i>+ 0009 456 211 900</p>
                <p class="mb-4"><i class="fa-solid fa-shop me-3"></i>Argentina, Corrientes (3400)</p>
            </div>

            <div class="map-area shadow-sm rounded overflow-hidden border" style="height: 300px;">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d113251.48803130985!2d-58.89531121915647!3d-27.4892404098939!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94456b79d5bed36b%3A0xfa999f51fd92135!2sCorrientes!5e0!3m2!1ses-419!2sar!4v1700000000000" 
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border p-4 shadow-sm" style="border-color: #e0e0e0 !important;">
                <h2 class="fw-bold mb-4 text-center">CONTÁCTANOS</h2>

                <?php if (isset($mensaje)): ?>
                    <div class="alert alert-success border-0 rounded-0">
                        <?= $mensaje ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= base_url('enviar_consulta_cont') ?>" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Nombre</label>
                        <input type="text" class="form-control rounded-0" name="nombre_emisor" placeholder="Tu nombre" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Apellido</label>
                        <input type="text" class="form-control rounded-0" name="apellido" placeholder="Tu apellido" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small fw-bold">Email</label>
                        <input type="email" class="form-control rounded-0" name="email" placeholder="correo@ejemplo.com" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small fw-bold">Motivo</label>
                        <input type="text" class="form-control rounded-0" name="motivo" placeholder="Asunto de la consulta" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small fw-bold">Mensaje</label>
                        <textarea class="form-control rounded-0" name="mensaje" rows="4" placeholder="¿En qué podemos ayudarte?" required style="resize: none;"></textarea>
                    </div>
                    
                    <div class="col-md-12">
                        <div class="form-check small">
                            <input type="checkbox" class="form-check-input" id="termCheck" required>
                            <label class="form-check-label text-muted" for="termCheck">
                                Acepto los <a href="terminosyUsos" class="text-dark fw-bold">términos y condiciones de uso</a>.
                            </label>
                        </div>
                    </div>

                    <div class="col-md-12 text-center mt-4">
                        <button type="submit" class="btn btn-dark rounded-0 px-5 py-2 text-uppercase fw-bold" style="background-color: #000; border: none;">
                            Enviar Consulta
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>