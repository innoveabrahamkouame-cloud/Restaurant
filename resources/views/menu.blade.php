<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menu</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500&display=swap" rel="stylesheet">

  <style>
    body { font-family: 'Playfair Display', serif; background-color: #fefaf7; color: #3b3b3b; }
    .custom-navbar { background-color: #f3e9e4; border-bottom: 1px solid #e6dcd6; }
    .custom-navbar .navbar-brand { color: #8d6748; font-size: 2rem; }
    .custom-navbar .nav-link { color: #3b3b3b; }
    .custom-navbar .nav-link:hover { color: #b97d6c; }
    .cart-icon { position: relative; font-size: 1.5rem; cursor: pointer; color: #3b3b3b; }
    .cart-count { position: absolute; top: -8px; right: -10px; background-color: #d9534f; color: white; font-size: 0.8rem; padding: 2px 6px; border-radius: 50%; }
    h1 { font-family: 'Playfair Display', serif; text-align: center; margin: 3rem 0; color: #6e4f38; }
    .card { border: none; border-radius: 20px; overflow: hidden; margin-bottom: 2rem; transition: transform 0.3s; }
    .card:hover { transform: translateY(-5px); }
    .card img { width: 100%; height: 200px; object-fit: cover; border-radius: 20px; }
    .btn-order { background-color: #d4a373; color: #fff; border-radius: 25px; padding: 10px 20px; font-weight: 600; border: none; transition: 0.3s; }
    .btn-order:hover { background-color: #b67a4f; color: #fff; }
    .search-input { border-radius: 25px; padding: 5px 15px; border: 1px solid #ccc; width: 200px; }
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
      <ul class="navbar-nav gap-3 align-items-center">
        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}"><i class="fas fa-home me-1"></i>Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/menu') }}"><i class="fas fa-utensils me-1"></i>Menu</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/panier') }}"><i class="fas fa-concierge-bell me-1"></i>Commandes</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/login') }}"><i class="fas fa-user me-1"></i>Connexion</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/register') }}"><i class="fas fa-user-plus me-1"></i>Inscription</a></li>
        <li class="nav-item">
          <input type="text" id="search" class="search-input" placeholder="Rechercher un plat...">
        </li>
        <li class="nav-item">
          <div class="cart-icon" onclick="location.href='{{ route('panier') }}'">
              <i class="fas fa-shopping-cart"></i>
              <span class="cart-count" id="cart-count">{{ $cartCount ?? 0 }}</span>
          </div>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Header -->
<div class="menu-header">
  <h1>Menu - Nos délicieux plats</h1>
</div>

<!-- Menu Cards -->
<div class="container">
  <div class="row g-4" id="menu-cards">

    @foreach($menus as $menu)
      <div class="col-md-4 menu-item">
        <div class="card">
          <img src="{{ $menu->image }}" class="card-img-top" alt="{{ $menu->titre }}">
          <div class="card-body">
            <h5 class="card-title">{{ $menu->titre }}</h5>
            <p class="card-text text-muted">{{ $menu->description }}</p>
            <p class="fw-bold">{{ number_format($menu->prix, 0, ',', ' ') }} FCFA</p>
            
            <!-- Formulaire pour ajouter au panier -->
            <form action="{{ route('panier.add', $menu->id) }}" method="POST">
              @csrf
              <button type="submit" class="btn btn-order w-100">Commander</button>
            </form>
          </div>
        </div>
      </div>
    @endforeach

  </div>
</div>

<!-- FOOTER -->
<footer class="text-center py-4 mt-5 border-top">
  <p class="mb-1 fw-semibold">Le Gourmet © 2025</p>
  <p class="text-muted small">Savourez l'excellence</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Recherche dynamique
  document.getElementById('search').addEventListener('input', function() {
    const query = this.value.toLowerCase();
    document.querySelectorAll('.menu-item').forEach(item => {
      const title = item.querySelector('.card-title').innerText.toLowerCase();
      item.style.display = title.includes(query) ? '' : 'none';
    });
  });
</script>

</body>
</html>
