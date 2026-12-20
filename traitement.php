<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: contact.html");
  exit;
}

$nom = htmlspecialchars(trim($_POST["nom"] ?? ""), ENT_QUOTES, "UTF-8");
$prenom = htmlspecialchars(trim($_POST["prenom"] ?? ""), ENT_QUOTES, "UTF-8");
$preference = htmlspecialchars(trim($_POST["preference"] ?? ""), ENT_QUOTES, "UTF-8");
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Message envoyé — Grégoire Le Gars</title>
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
    <header class="site-header">
      <nav aria-label="Navigation principale">
        <ul class="navigation">
          <li><a href="index.html">Accueil</a></li>
          <li><a href="CV.html">CV</a></li>
          <li><a href="present.html">Présentation vidéo</a></li>
          <li><a href="movie.html">Favourite movie</a></li>
          <li><a href="contact.html">Contact</a></li>
        </ul>
      </nav>
    </header>
    <main class="page-container">
      <section class="content-card status-card">
        <p class="eyebrow">Confirmation</p>
        <h1>Message reçu</h1>
        <p>Merci <?= $prenom ?> <?= $nom ?>, votre message concernant la rubrique <strong><?= $preference ?></strong> a bien été enregistré.</p>
        <a class="button" href="index.html">Retour à l’accueil</a>
      </section>
    </main>
    <footer class="site-footer">
      <div class="footer-inner">
        <p>Le Gars Grégoire · Chaville, France</p>
        <p><a href="mailto:glegars92@gmail.com">glegars92@gmail.com</a></p>
      </div>
    </footer>
  </body>
</html>