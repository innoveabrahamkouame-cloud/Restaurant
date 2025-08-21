<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Réservation - Le Gourmet</title>

  <!-- Bootstrap + FontAwesome + Google Fonts -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&display=swap" rel="stylesheet" />

  <style>
    body {
      font-family: 'Playfair Display', serif;
      background-color: #fefaf7;
      color: #3b3b3b;
    }

    .custom-navbar {
      background-color: #f3e9e4;
    }

    .form-section {
      max-width: 700px;
      margin: 0 auto;
      background-color: white;
      padding: 3rem;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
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

    .form-label {
      font-weight: bold;
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg custom-navbar shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ url('/') }}">Le Gourmet</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav gap-3">
        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/menu') }}">Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/commande') }}">Commandes</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/login') }}">Connexion</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/register') }}">Inscription</a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="py-5">
  <div class="container">
    <div class="form-section">
      <h2 class="text-center mb-4">Réserver une table</h2>

      <form method="POST" action="{{ route('reservation.store') }}">
        @csrf

        <div class="mb-3">
          <label for="nom" class="form-label">Nom complet</label>
          <input type="text" class="form-control" id="nom" name="nom" required>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Adresse e-mail</label>
          <input type="email" class="form-control" id="email" name="email" required>
        </div>

        <div class="mb-3">
          <label for="telephone" class="form-label">Téléphone</label>
          <input type="tel" class="form-control" id="telephone" name="telephone" required>
        </div>

        <div class="mb-3">
          <label for="date" class="form-label">Date</label>
          <input type="date" class="form-control" id="date" name="date" required>
        </div>

        <div class="mb-3">
          <label for="heure" class="form-label">Heure</label>
          <input type="time" class="form-control" id="heure" name="heure" required>
        </div>

        <div class="mb-3">
          <label for="personnes" class="form-label">Nombre de personnes</label>
          <input type="number" class="form-control" id="personnes" name="personnes" min="1" max="20" required>
        </div>

        <div class="mb-4">
          <label for="message" class="form-label">Message (optionnel)</label>
          <textarea class="form-control" id="message" name="message" rows="3"></textarea>
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-gourmet btn-lg">
            <i class="fas fa-calendar-check me-2"></i>Valider la réservation
          </button>
        </div>
      </form>
    </div>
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
