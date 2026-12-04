<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'test_db';

// PHP 8.1+ ให้ mysqli โยน exception เมื่อเกิด error จึงต้องใช้ try/catch
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect($host, $user, $password, $database);
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
?>
    <script>
        alert("Connection Unsuccessful!!!");
    </script>
<?php
    exit;
}

// โฟลเดอร์เก็บไฟล์ PDF
define('PDF_DIR', __DIR__ . '/pdf/');

// escape ข้อความก่อนแสดงผลใน HTML
function e($text)
{
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

/**
 * ตรวจสอบและบันทึกไฟล์ PDF ที่อัปโหลด
 * คืนค่า [ชื่อไฟล์ที่บันทึก, null] ถ้าสำเร็จ หรือ [null, ข้อความ error] ถ้าล้มเหลว
 */
function save_pdf($file)
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, 'Please choose a PDF file.'];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [null, 'Upload error (code ' . $file['error'] . ').'];
    }

    // ตรวจนามสกุล
    $original = basename($file['name']);
    if (strtolower(pathinfo($original, PATHINFO_EXTENSION)) !== 'pdf') {
        return [null, 'File must be uploaded in PDF format!'];
    }

    // ตรวจเนื้อไฟล์ว่าเป็น PDF จริง (ไฟล์ PDF ขึ้นต้นด้วย %PDF-)
    $handle = fopen($file['tmp_name'], 'rb');
    $header = $handle ? fread($handle, 5) : '';
    if ($handle) {
        fclose($handle);
    }
    if ($header !== '%PDF-') {
        return [null, 'File must be uploaded in PDF format!'];
    }

    // ลบอักขระที่ใช้ในชื่อไฟล์ไม่ได้
    $base = pathinfo($original, PATHINFO_FILENAME);
    $base = trim(preg_replace('/[\\\\\/:*?"<>|\x00-\x1F]/u', '_', $base));
    if ($base === '' || $base === '.' || $base === '..') {
        $base = 'file';
    }

    // ถ้าชื่อซ้ำ ให้เติม _1, _2, ... เพื่อไม่ให้ทับไฟล์เดิม
    $file_name = $base . '.pdf';
    $i = 1;
    while (file_exists(PDF_DIR . $file_name)) {
        $file_name = $base . '_' . $i . '.pdf';
        $i++;
    }

    if (!move_uploaded_file($file['tmp_name'], PDF_DIR . $file_name)) {
        return [null, 'Could not save the file on the server.'];
    }

    return [$file_name, null];
}

// ลบไฟล์ PDF ออกจากโฟลเดอร์ (เฉพาะชื่อไฟล์ ไม่ยอมให้มี path)
function delete_pdf($file_name)
{
    $path = PDF_DIR . basename($file_name);
    if ($file_name !== '' && is_file($path)) {
        unlink($path);
    }
}
