<?php
session_start();
require_once 'my_basse.php';

if (!isset($_SESSION['user'])) {
    header('HTTP/1.1 403 Forbidden');
    exit('Accès interdit');
}

if (!isset($_GET['titre'])) {
    exit('Titre manquant');
}

$titre = $_GET['titre'];

// جلب الصور للمستخدم و المشروع المطلوب
$stmt = $conn->prepare("SELECT image FROM images WHERE titre = ? AND id_user = ?");
$stmt->execute([$titre, $_SESSION['user']['id_user']]);
$images = $stmt->fetchAll(PDO::FETCH_COLUMN);

if (empty($images)) {
    exit('Aucune image trouvée pour ce projet');
}

// إنشاء ملف ZIP مؤقت
$zip = new ZipArchive();
$zipName = tempnam(sys_get_temp_dir(), 'proj_') . '.zip';

if ($zip->open($zipName, ZipArchive::CREATE) !== TRUE) {
    exit("Impossible de créer l'archive ZIP");
}

// إضافة الصور إلى الأرشيف
foreach ($images as $imagePath) {
    if (file_exists($imagePath)) {
        // داخل zip نخلي الاسم فقط بدون مسار كامل
        $zip->addFile($imagePath, basename($imagePath));
    }
}

$zip->close();

// إرسال ملف ZIP للتحميل
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="projet_' . preg_replace('/[^a-z0-9_-]/i', '_', $titre) . '.zip"');
header('Content-Length: ' . filesize($zipName));

readfile($zipName);

// حذف الملف المؤقت
unlink($zipName);
exit;
