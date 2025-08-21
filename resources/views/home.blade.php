<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Bienvenue - Le Gourmet</title>

  <!-- Bootstrap + FontAwesome + Google Fonts -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
  
  <style>
    body {
      font-family: 'Playfair Display', serif;
      background-color: #fefaf7;
      color: #3b3b3b;
    }

    .custom-navbar {
      background-color: #f3e9e4;
      border-bottom: 1px solid #e6dcd6;
    }

    .custom-navbar .navbar-brand {
      color: #8d6748;
      font-size: 2rem;
    }

    .custom-navbar .nav-link {
      color: #3b3b3b;
    }

    .custom-navbar .nav-link:hover {
      color: #b97d6c;
    }

    .hero {
      background: url('https://images.unsplash.com/photo-1541542684-4e7c56e9e3c2?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
      height: 90vh;
      position: relative;
      color: white;
    }

    .hero::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0, 0, 0, 0.5);
    }

    .hero-content {
      position: relative;
      z-index: 2;
    }

    .hero h1 {
      font-size: 4rem;
    }

    .btn-gourmet {
      background-color: #8d6748;
      color: white;
      border-radius: 25px;
      padding: 10px 25px;
      font-weight: bold;
    }

    .btn-gourmet:hover {
      background-color: #6e4f38;
    }

    .section-title {
      font-size: 2.5rem;
      margin-bottom: 2rem;
      color: #8d6748;
    }

    .specialite-card img {
      border-radius: 15px;
      transition: transform 0.3s ease;
    }

    .specialite-card:hover img {
      transform: scale(1.03);
    }

    footer {
      background-color: #f3e9e4;
      color: #3b3b3b;
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg custom-navbar shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Le Gourmet</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav gap-3">
        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}"><i class="fas fa-home me-1"></i>Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/menu') }}"><i class="fas fa-utensils me-1"></i>Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('commande.create') }}"><i class="fas fa-concierge-bell me-1"></i>Commandes</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/login') }}"><i class="fas fa-user me-1"></i>Connexion</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/register') }}"><i class="fas fa-user-plus me-1"></i>Inscription</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero d-flex align-items-center justify-content-center text-center">
  <div class="hero-content">
    <h1 class="mb-3">Bienvenue chez Le Gourmet</h1>
    <p class="lead mb-4">Une expérience culinaire d'exception, à chaque bouchée.</p>
    <a href="#specialites" class="btn btn-gourmet btn-lg">Nos spécialités</a>
  </div>
</section>

<!-- SECTION SPÉCIALITÉS -->
<section id="specialites" class="py-5 container">
  <h2 class="text-center section-title">Nos Spécialités</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card shadow-sm specialite-card h-100">
        <img src="https://th.bing.com/th/id/OIP.LxsrLGsRlgfiAHrhQuFJRAHaFj?w=230&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3" class="card-img-top" alt="plat 1">
        <div class="card-body">
          <h5 class="card-title">Poulet Yassa</h5>
          <p class="card-text">Poulet mariné au citron et oignons caramélisés, servi avec riz parfumé.</p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm specialite-card h-100">
        <img src="https://www.cuisinedecheznous.net/wp-content/uploads/2020/11/121165542_810354756447807_3147525691648875175_n.jpg" class="card-img-top" alt="plat 2">
        <div class="card-body">
          <h5 class="card-title">Poisson Braisé</h5>
          <p class="card-text">Poisson frais grillé aux épices africaines, accompagné de bananes plantains frites.</p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow-sm specialite-card h-100">
        <img src="https://tse1.mm.bing.net/th/id/OIP.aV3xfLxwKfNJeIOoySuqAgAAAA?pid=ImgDet&w=184&h=184&c=7&dpr=1.3&o=7&rm=3" class="card-img-top" alt="plat 3">
        <div class="card-body">
          <h5 class="card-title">Salade Exotique</h5>
          <p class="card-text">Salade fraîche aux fruits tropicaux et vinaigrette légère.</p>
        </div>
      </div>
    </div>
  </div>

  <div class="text-center mt-5">
    <a href="{{ url('/reservation') }}" class="btn btn-gourmet btn-lg"><i class="fas fa-calendar-check me-2"></i>Réserver une table</a>
  </div>
</section>

<!-- FOOTER -->
<footer class="text-center py-4 mt-5 border-top">
  <p class="mb-1 fw-semibold">Le Gourmet © 2025</p>
  <p class="text-muted small">Savourez l'excellence</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
