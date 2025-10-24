<?php
include 'includes/auth.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $logo_path = null;

    $upload_dir = 'uploads/';
    $absolute_upload_dir = __DIR__ . '/' . $upload_dir;

    if (!file_exists($absolute_upload_dir)) {
        if (!mkdir($absolute_upload_dir, 0755, true)) {
            echo '<p style="color:red;">Hata: Uploads dizini oluşturulamadı.</p>';
            return;
        }
    }

    if (!is_writable($absolute_upload_dir)) {
        echo '<p style="color:red;">Hata: Uploads dizinine yazma izni yok.</p>';
        return;
    }

    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['logo']['tmp_name'];
        $file_name = uniqid() . '.' . strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_types)) {
            echo '<p style="color:red;">Hata: Sadece JPG, JPEG, PNG formatları destekleniyor.</p>';
            return;
        }

        if ($_FILES['logo']['size'] > 2 * 1024 * 1024) { 
            echo '<p style="color:red;">Hata: Dosya boyutu 2MB’ı aşamaz.</p>';
            return;
        }

        $destination = $upload_dir . $file_name;
        if (move_uploaded_file($file_tmp, $destination)) {
            $logo_path = $destination;
        } else {
            echo '<p style="color:red;">Hata: Dosya yüklenemedi. İzinleri kontrol edin.</p>';
            return;
        }
    }

    try {
        $stmt = $db->prepare("INSERT INTO Bus_Company (name, logo_path, created_at) VALUES (:name, :logo_path, CURRENT_TIMESTAMP)");
        $stmt->execute([':name' => $name, ':logo_path' => $logo_path]);
        header('Location: admin_panel.php?msg=Firma eklendi');
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() == '23000') { 
            echo '<p style="color:red;">Hata: Bu firma adı zaten var.</p>';
            if ($logo_path && file_exists($logo_path)) {
                unlink($logo_path); 
            }
        } else {
            echo '<p style="color:red;">Hata: ' . htmlspecialchars($e->getMessage()) . '</p>';
            if ($logo_path && file_exists($logo_path)) {
                unlink($logo_path); 
            }
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<h1>Yeni Otobüs Firması Ekle</h1>
<form method="POST" enctype="multipart/form-data">
    <label>Firma Adı: <input type="text" name="name" required></label><br>
    <label>Logo: <input type="file" name="logo" accept="image/jpeg,image/png"></label><br>
    <button type="submit">Ekle</button>
</form>

<?php include 'includes/footer.php'; ?>