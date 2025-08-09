<?php
session_start();
require_once 'my_basse.php';




ini_set('upload_max_filesize', '512M');      // حجم الملف الواحد
ini_set('post_max_size', '1024M');           // الحجم الكلي للطلب
ini_set('max_execution_time', '300');        
ini_set('max_input_time', '300');            
ini_set('max_file_uploads', '100'); 

// التحقق من الجلسة
if (!isset($_SESSION['user'])) {
    header('Location: connexion.php');
    exit;
}

// حذف صورة
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("SELECT image FROM images WHERE id_image = ?");
    $stmt->execute([$id]);
    $image = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($image && file_exists($image['image'])) {
        unlink($image['image']);
    }

    $stmt = $conn->prepare("DELETE FROM images WHERE id_image = ?");
    $stmt->execute([$id]);

    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}

// رفع الصور
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['images'])) {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';

    $numImages = count($_FILES['images']['name']);

    if ($title && $description) {
        if ($numImages > 50) {
            $message = "<div class='alert alert-danger text-center'>الحد الأقصى هو 50 صورة فقط.</div>";
        } else {
            $uploaded = 0;
            foreach ($_FILES['images']['tmp_name'] as $index => $tmpName) {
                if ($_FILES['images']['error'][$index] === UPLOAD_ERR_OK) {
                    $fileName = basename($_FILES['images']['name'][$index]);
                    $target = "uploads/" . time() . "_" . uniqid() . "_" . $fileName;

                    if (move_uploaded_file($tmpName, $target)) {
                        $stmt = $conn->prepare("INSERT INTO images (titre, description, image, id_user) VALUES (?, ?, ?, ?)");
                        $stmt->execute([$title, $description, $target, $_SESSION['user']['id_user']]);
                        $uploaded++;
                    }
                }
            }
            $message = "<div class='alert alert-success text-center'>$uploaded صورة تم رفعها بنجاح</div>";
        }
    } else {
        $message = "<div class='alert alert-danger text-center'>العنوان والوصف ضروريين</div>";
    }
}

// جلب الصور
$stmt = $conn->query("SELECT * FROM images ORDER BY id_image DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$projects = [];
foreach ($rows as $row) {
    $key = md5($row['titre'] . '||' . $row['description']);
    if (!isset($projects[$key])) {
        $projects[$key] = [
            'title' => $row['titre'],
            'description' => $row['description'],
            'images' => []
        ];
    }
    $projects[$key]['images'][] = ['image' => $row['image'], 'id_image' => $row['id_image']];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Galerie de projets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="csss.css" rel="stylesheet">

    <style>
        .project-box {
            cursor: pointer;
            user-select: none;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .images-collapse {
            display: none;
            margin-top: 10px;
        }

        .images-collapse.show {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .images-collapse img {
            max-height: 150px;
            border-radius: 6px;
        }

        .delete-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            color: red;
            background: white;
            border-radius: 50%;
            padding: 3px 6px;
            font-size: 14px;
            text-decoration: none;
        }
    </style>
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light sticky-top bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="#">
      <img src="logo_1.webp" alt="Logo" height="40"> BOTOLAPRO
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link text-primary" href="home.php">Accueil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="projects.php">Projets</a>
        </li>
      </ul>
      <div class="d-flex gap-2">
        <a href="partage_de_travail.php" class="btn btn-outline-primary">Partager votre travail</a>
        <a href="mon_compte.php" class="btn btn-outline-dark">Mon compte</a>
      </div>
    </div>
  </div>
</nav>

<!-- CONTENU -->
<div class="container py-5">
    <h2 class="mb-4">Ajouter un projet</h2>

    <?= $message ?>

    <form method="POST" enctype="multipart/form-data" class="mb-5" id="uploadForm">
        <input type="text" name="title" class="form-control mb-3" placeholder="Titre du projet" required />
        <textarea name="description" class="form-control mb-3" placeholder="Description du projet" rows="3" required></textarea>
        <input type="file" name="images[]" id="imagesInput" accept="image/*" multiple class="form-control mb-3" required />
        <button type="submit" class="btn btn-primary">Publier</button>
    </form>

    <h3 class="mb-4">Vos projets</h3>

    <?php foreach ($projects as $key => $project): ?>
        <div class="project-box" onclick="toggleProject('<?= $key ?>')">
            <h5><?= htmlspecialchars($project['title']) ?></h5>
            <p><?= nl2br(htmlspecialchars($project['description'])) ?></p>
        </div>
        <div id="images-<?= $key ?>" class="images-collapse">
            <?php foreach ($project['images'] as $img): ?>
                <div class="position-relative">
                    <img src="<?= $img['image'] ?>" height="150">
                    <a href="?delete=<?= $img['id_image'] ?>" class="delete-btn" onclick="return confirm('Supprimer cette image ?')"><i class="fas fa-times"></i></a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</div>

<script>
function toggleProject(key) {
    const container = document.getElementById('images-' + key);
    if (container) {
        container.classList.toggle('show');
    }
}

// تحقق من عدد الصور قبل الإرسال
document.getElementById("uploadForm").addEventListener("submit", function(e) {
    const input = document.getElementById("imagesInput");
    if (input.files.length > 50) {
        e.preventDefault();
        alert("الحد الأقصى هو 50 صورة فقط.");
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
