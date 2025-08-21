<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Confirmation de Commande - Le Gourmet</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500&display=swap" rel="stylesheet">

  <style>
    body { font-family: 'Montserrat', sans-serif; background: #fdf6f0; }
    h1 { font-family: 'Playfair Display', serif; color: #6e4f38; text-align: center; margin: 2rem 0; }
    .form-container { max-width: 700px; margin: auto; background: #fff; padding: 2rem; border-radius: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
    label { font-weight: 600; color: #6e4f38; }
    .btn-validate { background-color: #8d6748; color: #fff; border-radius: 25px; padding: 12px 30px; font-weight: 600; display: block; margin: 2rem auto 0; }
    .btn-validate:hover { background-color: #6e4f38; }
    .cart-summary { margin-bottom: 1.5rem; }
    .cart-item { display: flex; justify-content: space-between; border-bottom: 1px solid #eee; padding: 0.5rem 0; }
  </style>
</head>
<body>

<div class="container">
  <h1>Confirmation de Commande</h1>
  <div class="form-container">
    <form action="{{ route('commande.validation') }}" method="POST">
      @csrf

      <!-- Informations client -->
      <div class="mb-3">
        <label for="name" class="form-label">Nom complet</label>
        <input type="text" name="name" class="form-control" id="name" placeholder="Votre nom complet" required>
      </div>
      <div class="mb-3">
        <label for="address" class="form-label">Adresse de livraison</label>
        <input type="text" name="address" class="form-control" id="address" placeholder="Votre adresse" required>
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Adresse Email</label>
        <input type="email" name="email" class="form-control" id="email" placeholder="exemple@gmail.com" required>
      </div>
      <div class="mb-3">
        <label for="phone" class="form-label">Numéro de téléphone</label>
        <input type="tel" name="phone" class="form-control" id="phone" placeholder="+221 77 123 45 67" required>
      </div>

      <!-- Récapitulatif du panier -->
      <div class="cart-summary">
        <h5>Récapitulatif du panier :</h5>
        @if(count($cart) === 0)
          <p>Votre panier est vide.</p>
        @else
          @foreach($cart as $item)
            <div class="cart-item">
              <span>{{ $item['titre'] }} x {{ $item['quantite'] }}</span>
              <span>{{ number_format($item['prix'] * $item['quantite'], 0, ',', ' ') }} FCFA</span>
            </div>
          @endforeach
          <div class="cart-item" style="font-weight:bold; border-top:1px solid #ccc; margin-top:0.5rem;">
            <span>Total</span>
            <span>{{ number_format($total, 0, ',', ' ') }} FCFA</span>
          </div>
        @endif
      </div>

      <!-- Montant total -->
      <div class="mb-3">
        <label for="amount" class="form-label">Montant de l'achat</label>
        <input type="text" name="amount" class="form-control" id="amount" value="{{ number_format($total, 0, ',', ' ') }} FCFA" readonly>
      </div>

      <!-- Mode de paiement -->
      <div class="mb-3">
        <label for="payment" class="form-label">Mode de paiement</label>
        <select class="form-select" name="payment" id="payment" required>
          <option value="">Choisissez...</option>
          <option value="carte">Carte bancaire</option>
          <option value="mobile">Paiement Mobile (Orange Money, Wave...)</option>
          <option value="livraison">Paiement à la livraison</option>
        </select>
      </div>

      <!-- Champ caché pour le panier -->
      <input type="hidden" name="cart_data" value="{{ json_encode($cart) }}">

      <button type="submit" class="btn btn-validate">Valider la commande</button>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
