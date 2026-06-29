<?php
require_once 'includes/db.php';
header('Content-Type: application/json; charset=utf-8');
ob_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_end_clean();
    echo json_encode(['success' => false, 'message' => 'طلب غير صحيح']);
    exit;
}

function clean($v) {
    return htmlspecialchars(trim($v ?? ''), ENT_QUOTES, 'UTF-8');
}

$action = clean($_POST['action'] ?? '');

// ============ VERIFY ============
if ($action === 'verify') {
    $id_number = clean($_POST['id_number'] ?? '');
    $pin       = clean($_POST['pin']       ?? '');

    if (!$id_number || !$pin) {
        ob_end_clean();
        echo json_encode(['success' => false, 'message' => 'يرجى إدخال رقم الهوية والرمز السري']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM beneficiaries WHERE id_number = ? LIMIT 1");
        $stmt->execute([$id_number]);
        $row = $stmt->fetch();
    } catch (PDOException $e) {
        ob_end_clean();
        echo json_encode(['success' => false, 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
        exit;
    }

    if (!$row) {
        ob_end_clean();
        echo json_encode(['success' => false, 'message' => 'رقم الهوية غير مسجّل في قاعدة البيانات']);
        exit;
    }

    if (!password_verify($pin, $row['pin_hash'])) {
        ob_end_clean();
        echo json_encode(['success' => false, 'message' => 'الرمز السري غير صحيح']);
        exit;
    }

    unset($row['pin_hash']);
    ob_end_clean();
    echo json_encode(['success' => true, 'data' => $row]);
    exit;
}

// ============ UPDATE ============
if ($action === 'update') {
    $id_number = clean($_POST['id_number'] ?? '');
    if (!$id_number) {
        ob_end_clean();
        echo json_encode(['success' => false, 'message' => 'معرّف غير صحيح']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("
            UPDATE beneficiaries SET
                phone        = ?, phone2       = ?, whatsapp     = ?,
                city         = ?, neighborhood = ?, landmark     = ?,
                camp         = ?, address      = ?, housing_type = ?,
                needs        = ?, notes        = ?, updated_at   = NOW()
            WHERE id_number  = ?
        ");
        $stmt->execute([
            clean($_POST['phone']        ?? ''),
            clean($_POST['phone2']       ?? ''),
            clean($_POST['whatsapp']     ?? ''),
            clean($_POST['city']         ?? ''),
            clean($_POST['neighborhood'] ?? ''),
            clean($_POST['landmark']     ?? ''),
            clean($_POST['camp']         ?? ''),
            clean($_POST['address']      ?? ''),
            clean($_POST['housing_type'] ?? ''),
            clean($_POST['needs']        ?? ''),
            clean($_POST['notes']        ?? ''),
            $id_number
        ]);
        ob_end_clean();
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        ob_end_clean();
        echo json_encode(['success' => false, 'message' => 'خطأ في التحديث: ' . $e->getMessage()]);
    }
    exit;
}

// ============ FORGOT PIN ============
if ($action === 'forgot_verify') {
    $id_number   = clean($_POST['id_number']   ?? '');
    $phone       = clean($_POST['phone']       ?? '');
    $first_name  = clean($_POST['first_name']  ?? '');
    $grandfather = clean($_POST['grandfather'] ?? '');

    if (!$id_number || !$phone || !$first_name || !$grandfather) {
        ob_end_clean();
        echo json_encode(['success' => false, 'message' => 'يرجى تعبئة جميع الحقول']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM beneficiaries WHERE id_number = ? LIMIT 1");
        $stmt->execute([$id_number]);
        $row = $stmt->fetch();
    } catch (PDOException $e) {
        ob_end_clean();
        echo json_encode(['success' => false, 'message' => 'خطأ في قاعدة البيانات: ' . $e->getMessage()]);
        exit;
    }

    if (!$row) {
        ob_end_clean();
        echo json_encode(['success' => false, 'message' => 'رقم الهوية غير مسجّل']);
        exit;
    }

    // التحقق من رقم الهاتف
    if (trim($row['phone']) !== $phone) {
        ob_end_clean();
        echo json_encode(['success' => false, 'message' => 'بيانات التحقق غير صحيحة']);
        exit;
    }

    // التحقق من الاسم الأول واسم الجد
    $parts     = explode(' ', trim($row['full_name']));
    $storedFirst = mb_strtolower($parts[0] ?? '');
    $storedGrand = mb_strtolower($parts[2] ?? '');

    if ($storedFirst !== mb_strtolower($first_name) || $storedGrand !== mb_strtolower($grandfather)) {
        ob_end_clean();
        echo json_encode(['success' => false, 'message' => 'بيانات التحقق غير صحيحة']);
        exit;
    }

    // توليد رمز جديد
    $newPin  = str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
    $newHash = password_hash($newPin, PASSWORD_BCRYPT);

    try {
        $upd = $pdo->prepare("UPDATE beneficiaries SET pin_hash = ?, updated_at = NOW() WHERE id_number = ?");
        $upd->execute([$newHash, $id_number]);
        ob_end_clean();
        echo json_encode(['success' => true, 'new_pin' => $newPin, 'name' => $row['full_name']]);
    } catch (PDOException $e) {
        ob_end_clean();
        echo json_encode(['success' => false, 'message' => 'خطأ في تحديث الرمز: ' . $e->getMessage()]);
    }
    exit;
}

ob_end_clean();
echo json_encode(['success' => false, 'message' => 'إجراء غير معروف']);
