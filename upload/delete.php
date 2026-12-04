<?php
include 'conn.php';

// รับเฉพาะ POST เพื่อไม่ให้ลบได้จากการเปิดลิงก์
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int)$_POST['id'];

// หาไฟล์ของแถวนี้ก่อนลบ
$stmt = mysqli_prepare($conn, "SELECT filename FROM pdf_data WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($row) {
    $stmt = mysqli_prepare($conn, "DELETE FROM pdf_data WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);

    // ลบไฟล์จริง เฉพาะเมื่อไม่มีแถวอื่นใช้ไฟล์เดียวกันอยู่
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS c FROM pdf_data WHERE filename = ?");
    mysqli_stmt_bind_param($stmt, 's', $row['filename']);
    mysqli_stmt_execute($stmt);
    $count = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['c'];
    if ((int)$count === 0) {
        delete_pdf($row['filename']);
    }
}

header('Location: index.php?msg=' . urlencode('Deleted successfully.'));
exit;
