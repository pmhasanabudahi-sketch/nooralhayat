<?php
require_once 'includes/db.php';
header('Content-Type: application/json; charset=utf-8');

// منع أي output قبل JSON
ob_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_end_clean();
    echo json_encode(['success' => false, 'message' => 'طلب غير صحيح']);
    exit;
}

function clean($v) {
    return htmlspecialchars(trim($v ?? ''), ENT_QUOTES, 'UTF-8');
}

$full_name      = clean($_POST['full_name']      ?? '');
$id_number      = clean($_POST['id_number']      ?? '');
$birthdate      = clean($_POST['birthdate']      ?? '');
$marital_status = clean($_POST['marital_status'] ?? '');
$education      = clean($_POST['education']      ?? '');
$family_members = intval($_POST['family_members'] ?? 0);
$country_code   = clean($_POST['country_code']   ?? '');
$phone          = clean($_POST['phone']          ?? '');
$phone2         = clean($_POST['phone2']         ?? '');
$whatsapp       = clean($_POST['whatsapp']       ?? '');
$husband_name   = clean($_POST['husband_name']   ?? '');
$husband_id     = clean($_POST['husband_id']     ?? '');
$death_date     = clean($_POST['death_date']     ?? '');
$city           = clean($_POST['city']           ?? '');
$neighborhood   = clean($_POST['neighborhood']   ?? '');
$landmark       = clean($_POST['landmark']       ?? '');
$camp           = clean($_POST['camp']           ?? '');
$address        = clean($_POST['address']        ?? '');
$housing_type   = clean($_POST['housing_type']   ?? '');
$needs          = clean($_POST['needs']          ?? '');
$notes          = clean($_POST['notes']          ?? '');
$pin            = clean($_POST['pin']            ?? '');

// التحقق من الحقول المطلوبة
if (!$full_name || !$id_number || !$phone || !$city) {
    ob_end_clean();
    echo json_encode(['success' => false, 'message' => 'يرجى تعبئة جميع الحقول المطلوبة (الاسم، الهوية، الهاتف، المدينة)']);
    exit;
}

// التحقق من تسجيل مسبق
try {
    $check = $pdo->prepare("SELECT id FROM beneficiaries WHERE id_number = ?");
    $check->execute([$id_number]);
    if ($check->fetch()) {
        ob_end_clean();
        echo json_encode(['success' => false, 'message' => 'رقم الهوية مسجّل مسبقاً. استخدم صفحة تحديث البيانات.']);
        exit;
    }
} catch (PDOException $e) {
    ob_end_clean();
    echo json_encode(['success' => false, 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
    exit;
}

// تشفير الرمز السري
$pin_hash = password_hash($pin, PASSWORD_BCRYPT);

// رفع وضغط الصور
function compressAndSave($tmpPath, $destPath, $mimeType, $maxWidth = 1000, $quality = 80) {
    if (!function_exists('imagecreatefromjpeg')) {
        return copy($tmpPath, $destPath);
    }
    $src = null;
    switch ($mimeType) {
        case 'image/jpeg': $src = @imagecreatefromjpeg($tmpPath); break;
        case 'image/png':  $src = @imagecreatefrompng($tmpPath);  break;
        case 'image/gif':  $src = @imagecreatefromgif($tmpPath);  break;
        default: return copy($tmpPath, $destPath);
    }
    if (!$src) return copy($tmpPath, $destPath);

    $w = imagesx($src);
    $h = imagesy($src);
    if ($w > $maxWidth) {
        $newH = intval($h * $maxWidth / $w);
        $dst  = imagecreatetruecolor($maxWidth, $newH);
        if ($mimeType === 'image/png') {
            imagecolortransparent($dst, imagecolorallocatealpha($dst, 0, 0, 0, 127));
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
        }
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $maxWidth, $newH, $w, $h);
        imagedestroy($src);
        $src = $dst;
    }
    $result = false;
    switch ($mimeType) {
        case 'image/jpeg': $result = imagejpeg($src, $destPath, $quality); break;
        case 'image/png':  $result = imagepng($src, $destPath, intval((100 - $quality) / 10)); break;
        case 'image/gif':  $result = imagegif($src, $destPath); break;
    }
    imagedestroy($src);
    return $result;
}

function uploadFile($field, $prefix) {
    if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $file    = $_FILES[$field];
    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
    if (!in_array($file['type'], $allowed)) return null;
    if ($file['size'] > 3 * 1024 * 1024) return null;

    $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $name = $prefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $dir  = __DIR__ . '/assets/uploads/';

    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $dest = $dir . $name;

    if (in_array($file['type'], ['image/jpeg', 'image/png', 'image/gif'])) {
        compressAndSave($file['tmp_name'], $dest, $file['type']);
    } else {
        move_uploaded_file($file['tmp_name'], $dest);
    }
    return file_exists($dest) ? $name : null;
}

$id_photo   = uploadFile('id_photo',   'id');
$cert_photo = uploadFile('cert_photo', 'cert');

// الحفظ في قاعدة البيانات
try {
    $stmt = $pdo->prepare("
        INSERT INTO beneficiaries
            (full_name, id_number, birthdate, marital_status, education, family_members,
             country_code, phone, phone2, whatsapp,
             husband_name, husband_id, death_date,
             city, neighborhood, landmark, camp, address, housing_type, needs, notes,
             id_photo, cert_photo, pin_hash, ip_address, created_at)
        VALUES
            (?,?,?,?,?,?,  ?,?,?,?,  ?,?,?,  ?,?,?,?,?,?,?,?,  ?,?,?,?,NOW())
    ");
    $stmt->execute([
        $full_name, $id_number,
        ($birthdate  ?: null),
        $marital_status, $education, $family_members,
        $country_code, $phone, $phone2, $whatsapp,
        $husband_name, $husband_id,
        ($death_date ?: null),
        $city, $neighborhood, $landmark, $camp, $address,
        $housing_type, $needs, $notes,
        $id_photo, $cert_photo,
        $pin_hash,
        $_SERVER['REMOTE_ADDR'] ?? ''
    ]);
    ob_end_clean();
    echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
} catch (PDOException $e) {
    ob_end_clean();
    echo json_encode(['success' => false, 'message' => 'خطأ في حفظ البيانات: ' . $e->getMessage()]);
}
