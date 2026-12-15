<style>
    .carousel-item img {
        transition: transform 0.3s ease-in-out;
    }

    .carousel-item img:hover {
        transform: scale(1.1); /* Puedes ajustar el valor según sea necesario */
    }
</style>

<div id="carouselExampleControls" class="carousel slide">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="assets/img/Presentación de portafolio artístico minimalista elegante blanco negro.png" class="d-block img-fluid mx-auto" style="max-width: 100%;" alt="carrucelC1">
            </div>
            <div class="carousel-item">
                <img src="assets/img/carrucelDior.png" class="d-block img-fluid mx-auto" style="max-width: 100%;" alt="carrucelC2">
            </div>
            <div class="carousel-item">
                <img src="assets/img/carrucelKylie.png" class="d-block img-fluid mx-auto" style="max-width: 100%;" alt="carrucelC3">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
             <span class="carousel-control-next-icon" aria-hidden="true"></span>
             <span class="visually-hidden">Next</span>
        </button>
    </div>


<div class="container-fluid bg-white text-dark py-4 mt-4">
    <div class="container">
        <h4 class="text-center" style="line-height: 1.5; max-width: 800px; margin: 0 auto;">ÚLTIMOS LANZAMIENTOS</h4>
    </div>
</div>

<!--contenedor de catalogos-->

<div class="container-fluid bg-white pb-5"> 
    <div class="row justify-content-center">
        
        <div class="col-sm-12 col-md-6 col-lg-3 mb-3 mt-5">
            <div class="card mx-auto border position-relative shadow-sm" style="border: 1px solid #e0e0e0 !important; background-color: #fff;">
                <img src="<?= base_url('assets/img/modeloBase.jpeg') ?>" class="card-img-top" alt="modeloBase">
                <a href="<?= base_url('categoria') ?>" class="btn btn-dark position-absolute bottom-0 start-50 translate-middle-x mb-3 text-white border-0" style="background-color: #000 !important; min-width: 140px;">
                    VER PRODUCTO
                </a>
            </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 mb-3 mt-5">
            <div class="card mx-auto border position-relative shadow-sm" style="border: 1px solid #e0e0e0 !important; background-color: #fff;">
                <img src="<?= base_url('assets/img/modeloGloss.jpeg') ?>" class="card-img-top" alt="modeloGloss">
                <a href="<?= base_url('categoria') ?>" class="btn btn-dark position-absolute bottom-0 start-50 translate-middle-x mb-3 text-white border-0" style="background-color: #000 !important; min-width: 140px;">
                    VER PRODUCTO
                </a>
            </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 mb-3 mt-5">
            <div class="card mx-auto border position-relative shadow-sm" style="border: 1px solid #e0e0e0 !important; background-color: #fff;">
                <img src="<?= base_url('assets/img/modeloLabial.jpeg') ?>" class="card-img-top" alt="modeloLabial">
                <a href="<?= base_url('categoria') ?>" class="btn btn-dark position-absolute bottom-0 start-50 translate-middle-x mb-3 text-white border-0" style="background-color: #000 !important; min-width: 140px;">
                    VER PRODUCTO
                </a>
            </div>
        </div>

        <div class="col-sm-12 col-md-6 col-lg-3 mb-3 mt-5">
            <div class="card mx-auto border position-relative shadow-sm" style="border: 1px solid #e0e0e0 !important; background-color: #fff;">
                <img src="<?= base_url('assets/img/modeloSombras.jpeg') ?>" class="card-img-top" alt="modeloSombras">
                <a href="<?= base_url('categoria') ?>" class="btn btn-dark position-absolute bottom-0 start-50 translate-middle-x mb-3 text-white border-0" style="background-color: #000 !important; min-width: 140px;">
                    VER PRODUCTO
                </a>
            </div>
        </div> 

    </div>
</div>