<?php
include 'conn.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

// ดึงข้อมูลเดิม
$stmt = mysqli_prepare($conn, "SELECT * FROM pdf_data WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$row) {
    header('Location: index.php');
    exit;
}

$error = null;

if (isset($_POST['submit'])) {
    $name = trim($_POST['name'] ?? '');
    $file_name = $row['filename'];
    $new_file = null;

    if ($name === '') {
        $error = 'Please enter your name.';
    } elseif (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] !== UPLOAD_ERR_NO_FILE) {
        // เลือกไฟล์ใหม่มาด้วย: ตรวจและบันทึก
        [$new_file, $error] = save_pdf($_FILES['pdf_file']);
        if ($error === null) {
            $file_name = $new_file;
        }
    }

    if ($error === null) {
        try {
            $stmt = mysqli_prepare($conn, "UPDATE pdf_data SET username = ?, filename = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, 'ssi', $name, $file_name, $id);
            mysqli_stmt_execute($stmt);

            // เปลี่ยนไฟล์แล้ว ลบไฟล์เก่าทิ้ง (ถ้าไม่มีแถวอื่นใช้อยู่)
            if ($new_file !== null) {
                $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS c FROM pdf_data WHERE filename = ?");
                mysqli_stmt_bind_param($stmt, 's', $row['filename']);
                mysqli_stmt_execute($stmt);
                if ((int)mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['c'] === 0) {
                    delete_pdf($row['filename']);
                }
            }

            header('Location: index.php?msg=' . urlencode('Updated successfully.'));
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($new_file !== null) {
                delete_pdf($new_file);
            }
            $error = 'Could not save to database. Try again!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit PDF</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container" style="margin-top:30px">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h4>Edit PDF #<?php echo $id; ?></h4>
                    </div>

                    <div class="card-body">
                        <?php if ($error !== null) { ?>
                            <div class="alert alert-danger text-center">
                                <strong>Failed!</strong> <?php echo e($error); ?>
                            </div>
                        <?php } ?>

                        <form method="post" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" class="form-control" name="name"
                                    value="<?php echo e($_POST['name'] ?? $row['username']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>
                                    Current file:
                                    <a href="pdf/<?php echo e(rawurlencode($row['filename'])); ?>" target="_blank">
                                        <?php echo e($row['filename']); ?>
                                    </a>
                                </label>
                                <input type="file" name="pdf_file" class="form-control" accept=".pdf,application/pdf">
                                <small class="form-text text-muted">Leave empty to keep the current file.</small>
                            </div>
                            <div class="form-group">
                                <input type="submit" class="btn btn-primary" name="submit" value="Save">
                                <a href="index.php" class="btn btn-secondary">Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
