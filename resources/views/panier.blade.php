<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Votre Panier - Le Gourmet</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500&display=swap" rel="stylesheet">

  <style>
    body { font-family: 'Montserrat', sans-serif; background: #fdf6f0; }
    h1 { font-family: 'Playfair Display', serif; color: #6e4f38; text-align: center; margin: 2rem 0; }
    .cart-container { max-width: 900px; margin: auto; background: #fff; padding: 2rem; border-radius: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
    .cart-item { border-bottom: 1px solid #eee; padding: 1rem 0; display: flex; justify-content: space-between; align-items: center; }
    .cart-item:last-child { border-bottom: none; }
    .total { font-size: 1.3rem; font-weight: bold; color: #8d6748; text-align: right; margin-top: 1.5rem; }
    .btn-confirm { background-color: #8d6748; color: #fff; border-radius: 25px; padding: 12px 30px; font-weight: 600; display: block; margin: 2rem auto 0; text-decoration: none; }
    .btn-confirm:hover { background-color: #6e4f38; }
    .btn-remove { background: none; border: none; color: red; cursor: pointer; font-size: 0.9rem; }
  </style>
</head>
<body>

<div class="container">
  <h1>Votre Panier</h1>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="cart-container">
    @if(count($cart) === 0)
      <p class="text-center text-muted">Votre panier est vide.</p>
    @else
      @foreach($cart as $item)
        <div class="cart-item">
          <div>
            <strong>{{ $item['titre'] }}</strong>  
            <span class="text-muted">x {{ $item['quantite'] }}</span>
          </div>
          <div>
            {{ number_format($item['prix'] * $item['quantite'], 0, ',', ' ') }} FCFA
            <form action="{{ route('panier.remove', $item['id']) }}" method="POST" style="display:inline;">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn-remove">Supprimer</button>
            </form>
          </div>
        </div>
      @endforeach

      <!-- Total général -->
      <p class="total">Total : {{ number_format($total, 0, ',', ' ') }} FCFA</p>

      <!-- Bouton de confirmation -->
      <a href="{{ route('commande.confirmation') }}" class="btn btn-confirm">Confirmer la commande</a>

      <!-- Bouton vider le panier -->
      <form action="{{ route('panier.clear') }}" method="POST" style="text-align:center; margin-top:10px;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-outline-danger">Vider le panier</button>
      </form>
    @endif
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
