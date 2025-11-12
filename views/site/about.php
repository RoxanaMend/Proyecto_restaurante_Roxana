<?php
/** @var yii\web\View $this */
use yii\helpers\Html;

$this->title = 'Sobre Nosotros - My Restaurante';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= Html::encode($this->title) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Estilos personalizados -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Sección de portada */
        .about-hero {
            background-image: url('<?= Yii::getAlias("@web") ?>/img1/12.jpg');
            background-size: cover;
            background-position: center;
            height: 60vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            position: relative;
            text-align: center;
        }

        .about-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.6);
        }

        .about-hero-content {
            position: relative;
            z-index: 2;
        }

        .about-hero h1 {
            font-size: 3rem;
            font-weight: bold;
        }

        .about-hero p {
            font-size: 1.2rem;
        }

        /* Sección de información */
        .about-section {
            padding: 80px 20px;
        }

        .about-section h2 {
            font-weight: 700;
            margin-bottom: 30px;
            color: #198754;
        }

        .about-section p {
            font-size: 1.1rem;
            color: #555;
        }

        .mission {
            background-color: #f3f7f6;
            padding: 60px 20px;
        }

        .mission h2 {
            color: #198754;
        }

        .card-team {
            border: none;
            border-radius: 15px;
            transition: 0.3s ease;
        }

        .card-team:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .card-team img {
            border-radius: 15px 15px 0 0;
            height: 240px;
            object-fit: cover;
        }

        footer {
            background-color: #343a40;
            color: #ccc;
            padding: 15px 0;
            text-align: center;
        }

        /* Animaciones suaves */
        [data-animate] {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-in-out;
        }

        [data-animate].visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>

    <!-- Sección hero -->
    <section class="about-hero">
        <div class="about-hero-content" data-animate>
            <h1>Conoce más sobre <span class="text-success">My Restaurante</span></h1>
            <p>Pasión por la cocina, compromiso con la calidad</p>
        </div>
    </section>

    <!-- Sección de historia -->
    <section class="about-section container">
        <div class="row">
            <div class="col-md-6" data-animate>
                <img src="<?= Yii::getAlias('@web') ?>/img1/library.jpg" class="img-fluid rounded shadow" alt="Restaurante">
            </div>
            <div class="col-md-6 d-flex align-items-center" data-animate>
                <div>
                    <h2>Nuestra historia</h2>
                    <p>
                        Fundado en 2010, <strong>My Restaurante</strong> nació con la idea de ofrecer experiencias gastronómicas únicas, fusionando la cocina tradicional con técnicas modernas. 
                        Desde nuestros inicios, nos hemos destacado por nuestro ambiente acogedor y el compromiso con la calidad en cada plato.
                    </p>
                    <p>
                        Hoy somos un referente culinario reconocido por la dedicación de nuestro equipo y el cariño de nuestros clientes.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Misión y visión -->
    <section class="mission text-center">
        <div class="container">
            <div data-animate>
                <h2>💚 Nuestra misión</h2>
                <p>
                    Crear momentos inolvidables a través de la gastronomía, ofreciendo platos que inspiran emociones y promueven el bienestar.
                </p>
            </div>
            <div class="mt-5" data-animate>
                <h2>🌟 Nuestra visión</h2>
                <p>
                    Ser un restaurante líder a nivel nacional, reconocido por su innovación culinaria, servicio excepcional y sostenibilidad.
                </p>
            </div>
        </div>
    </section>

    <!-- Equipo -->
    <section class="about-section container text-center">
        <h2 data-animate>👨‍🍳 Nuestro equipo</h2>
        <div class="row">
            <div class="col-md-4 mb-4" data-animate>
                <div class="card card-team shadow-sm">
                    <img src="<?= Yii::getAlias("@web") ?>/img1/m2.jfif" alt="Chef principal" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title text-success">Carla Mendez</h5>
                        <p class="card-text">Chef principal con más de 15 años de experiencia en gastronomía internacional.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-animate>
                <div class="card card-team shadow-sm">
                    <img src="<?= Yii::getAlias("@web") ?>/img1/m.jfif" alt="Gerente" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title text-success">María López</h5>
                        <p class="card-text">Gerente general, encargada de coordinar la experiencia de servicio y atención al cliente.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-animate>
                <div class="card card-team shadow-sm">
                    <img src="<?= Yii::getAlias("@web") ?>/img1/h.jfif" alt="Sous Chef" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title text-success">Andrés Torres</h5>
                        <p class="card-text">Sous Chef creativo, especializado en cocina fusión y diseño de nuevos menús.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <small>© <?= date('Y') ?> My Restaurante | Todos los derechos reservados</small>
    </footer>

    <!-- JS Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JS Animaciones -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const animados = document.querySelectorAll("[data-animate]");
            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("visible");
                    }
                });
            }, { threshold: 0.2 });

            animados.forEach(el => observer.observe(el));
        });
    </script>
</body>
</html>