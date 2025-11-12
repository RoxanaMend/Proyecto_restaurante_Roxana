<?php
/** @var yii\web\View $this */
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'My Restaurante - Inicio';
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
        }

        /* Hero Section */
        .hero {
            background-image: url('<?= Yii::getAlias("@web") ?>/img1/library.jpg');
            background-size: cover;
            background-position: center;
            height: 100vh;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.6);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 700px;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: bold;
        }

        .hero p {
            font-size: 1.2rem;
            margin-top: 10px;
        }

        .btn-custom {
            margin-top: 20px;
            font-size: 1.1rem;
            border-radius: 50px;
            padding: 12px 30px;
            transition: all 0.3s ease-in-out;
        }

        .btn-custom:hover {
            transform: scale(1.05);
        }

        /* Sección de información */
        .features {
            padding: 80px 20px;
            background: white;
        }

        .features h2 {
            font-weight: 700;
            margin-bottom: 50px;
        }

        .card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0px 10px 20px rgba(0,0,0,0.2);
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

    <!-- Hero principal -->
    <section class="hero">
        <div class="hero-content" data-animate>
            <h1>Bienvenido a My Restaurante 🍽️</h1>
            <p>Sabores únicos, ambiente elegante y atención de primera</p>
            <a href="<?= Url::to(['vuelos/index']) ?>" class="btn btn-success btn-lg btn-custom shadow">Reserva tu vuelo ✈️</a>
        </div>
    </section>

    <!-- Sección de características -->
    <section class="features text-center">
        <div class="container">
            <h2 class="text-success" data-animate>¿Por qué elegirnos?</h2>
            <div class="row">
                <div class="col-md-4 mb-4" data-animate>
                    <div class="card p-4 shadow-sm">
                        <h3 class="text-success">🍷 Alta cocina</h3>
                        <p>Platos elaborados con los mejores ingredientes y un toque gourmet incomparable.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-animate>
                    <div class="card p-4 shadow-sm">
                        <h3 class="text-success">🏡 Ambiente único</h3>
                        <p>Un espacio acogedor perfecto para reuniones, cenas románticas y eventos especiales.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4" data-animate>
                    <div class="card p-4 shadow-sm">
                        <h3 class="text-success">🎶 Música en vivo</h3>
                        <p>Cada semana te ofrecemos espectáculos y experiencias gastronómicas inolvidables.</p>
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
