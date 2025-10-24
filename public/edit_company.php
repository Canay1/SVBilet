<?php
include 'includes/auth.php';
require_role('admin');

if (!isset($_GET['id'])) {
    header('Location: admin_panel.php');
    exit;
}

$comp_id = $_GET['id'];
$stmt = $db->prepare("SELECT * FROM Bus_Company WHERE id = :id");
$stmt->execute([':id' => $comp_id]);
$comp = $stmt->fetch();

if (!$comp) {
    header('Location: admin_panel.php?msg=Firma bulunamadı');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $old_logo_path = $comp['logo_path'];
    $new_logo_path = $old_logo_path;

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
            $new_logo_path = $destination;
            if ($old_logo_path && file_exists($old_logo_path)) {
                unlink($old_logo_path); 
            }
        } else {
            echo '<p style="color:red;">Hata: Dosya yüklenemedi. İzinleri kontrol edin.</p>';
            return;
        }
    }

    try {
        $stmt = $db->prepare("UPDATE Bus_Company SET name = :name, logo_path = :logo_path WHERE id = :id");
        $stmt->execute([':name' => $name, ':logo_path' => $new_logo_path, ':id' => $comp_id]);
        if ($stmt->rowCount() > 0) {
            header('Location: admin_panel.php?msg=Firma güncellendi');
        } else {
            echo '<p style="color:red;">Hata: Firma güncellenemedi, ID eşleşmedi.</p>';
            if ($new_logo_path && $new_logo_path !== $old_logo_path && file_exists($new_logo_path)) {
                unlink($new_logo_path); 
            }
        }
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() == '23000') { 
            echo '<p style="color:red;">Hata: Firma adı zaten var.</p>';
            if ($new_logo_path && $new_logo_path !== $old_logo_path && file_exists($new_logo_path)) {
                unlink($new_logo_path); 
            }
        } else {
            echo '<p style="color:red;">Hata: Güncelleme başarısız. Detay: ' . htmlspecialchars($e->getMessage()) . '</p>';
            if ($new_logo_path && $new_logo_path !== $old_logo_path && file_exists($new_logo_path)) {
                unlink($new_logo_path); 
            }
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<h1>Firma Düzenle</h1>
<form method="POST" enctype="multipart/form-data">
    <label>Firma Adı: <input type="text" name="name" value="<?php echo htmlspecialchars($comp['name']); ?>" required></label><br>
    <label>Mevcut Logo: <?php echo $comp['logo_path'] ? '<img src="' . htmlspecialchars($comp['logo_path']) . '" width="100" alt="Logo">' : 'Yok'; ?></label><br>
    <label>Yeni Logo: <input type="file" name="logo" accept="image/jpeg,image/png"></label><br>
    <button type="submit">Güncelle</button>
</form>

<?php include 'includes/footer.php'; ?>