<!-- Portada Principal (Hero Banner) -->
<section class="hero-card p-4 p-lg-5 rounded-4 shadow-sm mb-4 text-white overflow-hidden">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-3 fw-semibold">
                Evidencia de Desempeño &bull; Unidad 3
            </span>
            <h1 class="display-5 fw-bold mb-3">MishiHogar: Refugio y Adopción Felina</h1>
            <p class="lead mb-4 opacity-90">
                Plataforma web para la gestión integral de refugios de gatos, control de adopciones
                y seguimiento médico veterinario. Adopta un gato y dale un hogar lleno de cariño.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="index.php?route=catalog" class="btn btn-warning btn-lg fw-semibold px-4">
                    Ver Catálogo de Gatos
                </a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="index.php?route=cats" class="btn btn-outline-light btn-lg px-4">
                        Ir al Panel Admin
                    </a>
                <?php else: ?>
                    <a href="index.php?route=login" class="btn btn-outline-light btn-lg px-4">
                        Acceso Administrativo
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-5 text-center">
            <img src="resources/img/portada.svg" alt="Portada MishiHogar" class="img-fluid rounded-4 shadow hero-cover-img">
        </div>
    </div>
</section>

<section class="row row-cols-1 row-cols-md-3 g-4 mb-4">
    <div class="col">
        <div class="card h-100 border-0 shadow-sm rounded-4 cat-card">
            <div class="card-body p-4">
                <span class="badge bg-mishi-soft text-mishi rounded-pill mb-2 px-3 py-2">Sección Pública</span>
                <h2 class="h5 fw-bold text-mishi">Catálogo de Adopción</h2>
                <p class="small text-muted mb-0">
                    Explora los gatitos disponibles, conoce su raza, edad, estado de salud y personalidad antes de adoptar.
                </p>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100 border-0 shadow-sm rounded-4 cat-card">
            <div class="card-body p-4">
                <span class="badge bg-mishi-soft text-mishi rounded-pill mb-2 px-3 py-2">Acceso Protegido</span>
                <h2 class="h5 fw-bold text-mishi">Control de Gatos y Fotos</h2>
                <p class="small text-muted mb-0">
                    Módulo CRUD completo para registrar nuevos rescates, subir sus fotografías y actualizar su estado de adopción.
                </p>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card h-100 border-0 shadow-sm rounded-4 cat-card">
            <div class="card-body p-4">
                <span class="badge bg-mishi-soft text-mishi rounded-pill mb-2 px-3 py-2">Acceso Protegido</span>
                <h2 class="h5 fw-bold text-mishi">Historial Veterinario</h2>
                <p class="small text-muted mb-0">
                    Lleva el registro de vacunas, esterilizaciones, tratamientos médicos y observaciones por cada felino.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Portadukis -->
<section class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-mishi text-white py-3 px-4">
        <h2 class="h5 mb-0 fw-bold">Portada Digital Institucional</h2>
        <img src="/public/resources/img/logoupe.jpeg" alt="Logo UPEMOR" class="img-fluid float-end ms-3" style="max-height: 50px;">
    </div>
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-lg-7">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0">
                        <strong class="text-mishi">Institución:</strong> Universidad Politécnica del Estado de Morelos (UPEMOR)
                    </li>
                    <li class="list-group-item px-0">
                        <strong class="text-mishi">Carrera:</strong> Ingeniería en Tecnologías de la Información e Innovación Digital
                    </li>
                    <li class="list-group-item px-0">
                        <strong class="text-mishi">Asignatura:</strong> Aplicaciones Web &mdash; Unidad 3: Desarrollo del Back-end
                    </li>
                    <li class="list-group-item px-0">
                        <strong class="text-mishi">Docente:</strong> Nancy Zúñiga Escobedo.
                    </li>
                    <li class="list-group-item px-0">
                        <strong class="text-mishi">Repositorio Público en GitHub:</strong>
                        <a href="https://github.com/TU-USUARIO/mishihogar" target="_blank" rel="noopener" class="fw-semibold text-decoration-none">
                            Mishi Hogar
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-lg-5">
                <div class="bg-mishi-soft rounded-4 p-3 h-100">
                    <h3 class="h6 fw-bold text-mishi mb-3">Integrantes del Equipo</h3>
                    <ol class="list-group list-group-numbered list-group-flush rounded-3 overflow-hidden">
                        <li class="list-group-item bg-white">Fabian Sayid Flores Hernandez</li>
                        <li class="list-group-item bg-white">Joana Gonzalez Villazana</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>
