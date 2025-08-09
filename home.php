<?php
session_start();
require_once 'my_basse.php';

if (!isset($_SESSION['user'])) {
    header('Location: connexion.php');
    exit;
}

// Récupérer uniquement les 6 dernières images avec titres uniques
$qu = $conn->prepare("
    SELECT * FROM images 
    WHERE titre IS NOT NULL AND titre != ''
    GROUP BY titre 
    ORDER BY id_image DESC 
    LIMIT 6
");
$qu->execute();
$res = $qu->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mon Portfolio Créatif</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="csss.css" />
  <style>
    .bg-purple { background-color: #6f42c1 !important; color: white; }
    .animate { opacity: 0; transform: translateY(20px); transition: all 0.5s ease; }
    .animate.animate { opacity: 1; transform: translateY(0); }
    .delay-1 { transition-delay: 0.2s; }
    .delay-2 { transition-delay: 0.4s; }
    .delay-3 { transition-delay: 0.6s; }
  </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-light sticky-top">
  <div class="container">
    <a class="navbar-brand" href="#"><img src="logo_1.webp" alt="Logo" height="40" /> BOTOLAPRO</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link active" href="#home" style="color: rgb(55, 12, 76);">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="projects.php">Projets</a></li>
      </ul>
      <div class="d-flex flex-column flex-lg-row gap-2">
        <a href="partage_de_travail.php" target="_blank" class="btn btn-behance">Partager votre travail</a>
        <a href="mon_compte.php" target="_blank" class="btn btn-behance">Mon compte</a>
      </div>
    </div>
  </div>
</nav>

<!-- Carousel -->
<div class="carousel-container position-relative overflow-hidden">
  <div class="carousel-slide d-flex" style="transition: transform 0.5s ease;">
    <!-- Slide 1 -->
    <div class="carousel-item-with-content position-relative flex-shrink-0" style="width: 100%;">
      <img src="image1.webp" alt="Image 1" class="w-100" />
      <div class="carousel-overlay-content position-absolute top-50 start-50 translate-middle text-center text-white">
        <h2 class="carousel-title">Our 𝙇𝙄𝙊𝙉𝙎 of the BotolaProInwi</h2>
        <a href="https://www.instagram.com/p/DM5CR16ILpp/" class="btn btn-behance">Voir la publication</a>
      </div>
    </div>
    <!-- Slide 2 -->
    <div class="carousel-item-with-content position-relative flex-shrink-0" style="width: 100%;">
      <img src="image2.webp" alt="Image 2" class="w-100" />
      <div class="carousel-overlay-content position-absolute top-50 start-50 translate-middle text-center text-white">
        <h2 class="carousel-title">RS Berkane lift the 2024/2025</h2>
        <a href="https://www.instagram.com/p/DMfCgEUIfmb/" class="btn btn-behance">Voir la publication</a>
      </div>
    </div>
    <!-- Slide 3 -->
    <div class="carousel-item-with-content position-relative flex-shrink-0" style="width: 100%;">
      <img src="image1.webp" alt="Image 3" class="w-100" />
      <div class="carousel-overlay-content position-absolute top-50 start-50 translate-middle text-center text-white">
        <h2 class="carousel-title">Explorez mes Réalisations</h2>
        <a href="https://www.instagram.com/p/DM5CR16ILpp/" class="btn btn-behance">Voir la publication</a>
      </div>
    </div>
  </div>
  <button class="arrow left position-absolute top-50 start-0 translate-middle-y btn btn-link fs-1" onclick="moveSlide(-1)">&#10094;</button>
  <button class="arrow right position-absolute top-50 end-0 translate-middle-y btn btn-link fs-1" onclick="moveSlide(1)">&#10095;</button>
</div>

<!-- Section Projets -->
<section id="projects" class="py-5 bg-light">
  <div class="container py-5">
    <div class="text-center">
      <h2 class="section-title">Mes Projets Récents (Titres différents)</h2>
      <p class="lead mb-5">Découvrez une sélection de mes meilleurs travaux</p>
    </div>
    <div class="row">
      <?php foreach ($res as $index => $projet): ?>
        <?php
          $delayClass = $index % 3 === 1 ? 'delay-1' : ($index % 3 === 2 ? 'delay-2' : '');
          $badgeText = !empty($projet['categorie']) ? $projet['categorie'] : 'Projet';
          $badgeColor = match(strtolower($badgeText)) {
            'ui/ux' => 'bg-primary',
            'branding' => 'bg-success',
            'web design' => 'bg-info',
            'illustration' => 'bg-warning',
            'produit' => 'bg-danger',
            'animation' => 'bg-purple',
            default => 'bg-secondary'
          };
        ?>
        <div class="col-md-6 col-lg-4 animate <?= $delayClass ?>">
          <div class="project-card card h-100 shadow-sm">
            <div class="position-relative">
              <img src="<?= htmlspecialchars($projet['image']) ?>" class="project-img card-img-top" alt="<?= htmlspecialchars($projet['titre']) ?>" />
              <div class="project-overlay position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center" style="background: rgba(0,0,0,0.5); opacity: 0; transition: opacity 0.3s;">
                <a href="projects.php" class="btn btn-behance">Voir en détail</a>
              </div>
            </div>
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="card-title mb-0"><?= htmlspecialchars($projet['titre']) ?></h5>
                <span class="badge <?= $badgeColor ?>"><?= htmlspecialchars($badgeText) ?></span>
              </div>
              <p class="card-text text-muted"><?= htmlspecialchars($projet['description']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-5 animate delay-3">
      <a href="projects.php" target="_blank" class="btn btn-behance btn-lg px-5">
        <img src="logo_blanc.webp" alt="Logo" height="30" /> Voir plus projets
      </a>
    </div>
  </div>
</section>

<!-- Footer -->
<footer>
  <div class="container text-center">
    <h3 class="mb-4">Restons en contact</h3>
    <p class="mb-5">N'hésitez pas à me contacter pour discuter de nouveaux projets ou collaborations.</p>
    <div class="social-links mb-5">
      <a href="https://www.facebook.com/thebotolapro" class="social-icon"><i class="fab fa-facebook"></i></a>
      <a href="https://www.instagram.com/thebotolapro/" class="social-icon"><i class="fab fa-instagram"></i></a>
      <a href="https://x.com/thebotolapro" class="social-icon"><i class="fab fa-twitter"></i></a>
    </div>
    <p class="mb-0">&copy; 2023 البطولة الاحترافية BOTOLAPRO. Tous droits réservés.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Scroll animation
  document.addEventListener('DOMContentLoaded', () => {
    const animateElements = document.querySelectorAll('.animate');
    const animateOnScroll = () => {
      animateElements.forEach(el => {
        if (el.getBoundingClientRect().top < window.innerHeight - 100) {
          el.classList.add('animate');
        }
      });
    };
    animateOnScroll();
    window.addEventListener('scroll', animateOnScroll);

    // Overlay hover
    document.querySelectorAll('.project-card .position-relative').forEach(card => {
      card.addEventListener('mouseenter', () => {
        const overlay = card.querySelector('.project-overlay');
        if (overlay) overlay.style.opacity = 1;
      });
      card.addEventListener('mouseleave', () => {
        const overlay = card.querySelector('.project-overlay');
        if (overlay) overlay.style.opacity = 0;
      });
    });
  });

  // Carousel
  let currentIndex = 0;
  function showSlide(index) {
    const slide = document.querySelector('.carousel-slide');
    const totalSlides = slide.children.length;
    currentIndex = (index + totalSlides) % totalSlides;
    slide.style.transform = `translateX(-${currentIndex * 100}%)`;
  }
  function moveSlide(step) { showSlide(currentIndex + step); }
  setInterval(() => moveSlide(1), 5000);
  showSlide(0);
</script>
</body>
</html>
