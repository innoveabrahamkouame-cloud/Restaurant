<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Commande Validée - Le Gourmet</title>

<!-- Bootstrap et FontAwesome -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Montserrat:wght@400;500&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Montserrat', sans-serif;
    background: linear-gradient(135deg, #fff5f0, #f8f1ec);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.validation-card {
    background: #fff;
    padding: 3rem 2rem;
    border-radius: 25px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    text-align: center;
    max-width: 600px;
}
.validation-card h1 {
    font-family: 'Playfair Display', serif;
    color: #8d6748;
    margin-bottom: 1rem;
}
.validation-card p {
    color: #6e4f38;
    font-size: 1.1rem;
    margin-bottom: 2rem;
}
.btn-glam {
    border-radius: 30px;
    padding: 12px 25px;
    font-weight: 600;
    margin: 0 10px;
    transition: all 0.3s ease;
}
.btn-menu { background-color: #8d6748; color: #fff; }
.btn-menu:hover { background-color: #6e4f38; }
.btn-follow { background-color: #d4a373; color: #fff; }
.btn-follow:hover { background-color: #b36e3a; }
</style>
</head>
<body>
    <div class="validation-card">
        <i class="fas fa-gem fa-4x mb-3" style="color:#8d6748;"></i>
        <h1>Commande Validée !</h1>
        <p>
            Félicitations ! Votre commande a été confirmée avec succès.  
            Nous vous remercions pour votre confiance et espérons vous revoir bientôt.
        </p>
        <p>
            Découvrez nos suggestions exclusives pour compléter votre expérience gastronomique.
        </p>
        <div>
            <a href="{{ route('menu') }}" class="btn btn-glam btn-menu">Revenir au Menu</a>
            <button class="btn btn-glam btn-follow" onclick="fermerSite()">Quitter le site</button>
        </div>
    </div>

<script>
  // Vider le panier côté client
  localStorage.removeItem('cart');

  function fermerSite() {
      if (confirm("Voulez-vous vraiment quitter le site ?")) {
          window.open('', '_self');
          window.close();
      }
  }
</script>

</body>
</html>
