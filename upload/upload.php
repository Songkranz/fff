<?php
include 'conn.php';

$error = null;

// ถ้ากดปุ่ม Submit
if (isset($_POST['submit'])) {
    $name = trim($_POST['name'] ?? '');

    if ($name === '') {
        $error = 'Please enter your name.';
    } else {
        // ตรวจและบันทึกไฟล์ลงโฟลเดอร์ pdf
        [$file_name, $error] = save_pdf($_FILES['pdf_file'] ?? []);

        if ($error === null) {
            // บันทึกลงฐานข้อมูลด้วย prepared statement (กัน SQL injection)
            try {
                $stmt = mysqli_prepare($conn, "INSERT INTO pdf_data(username, filename) VALUES(?, ?)");
                mysqli_stmt_bind_param($stmt, 'ss', $name, $file_name);
                mysqli_stmt_execute($stmt);
            } catch (mysqli_sql_exception $e) {
                // บันทึกฐานข้อมูลไม่สำเร็จ ให้ลบไฟล์ที่เพิ่งอัปโหลดทิ้ง
                delete_pdf($file_name);
                $error = 'Could not save to database. Try again!';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload PDF</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container" style="margin-top:30px">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-center">
                        <h4>Upload PDF</h4>
                    </div>

                    <div class="card-body">
                        <?php if (isset($_POST['submit']) && $error === null) { ?>
                            <!-- อัปโหลดสำเร็จ: แสดง alert เมื่อกดตกลงแล้วกลับไปหน้าหลัก -->
                            <script>
                                alert('Success! Data submitted successfully.');
                                window.location.href = 'index.php';
                            </script>
                        <?php } elseif ($error !== null) { ?>
                            <div class="alert alert-danger text-center">
                                <strong>Failed!</strong> <?php echo e($error); ?>
                            </div>
                        <?php } ?>

                        <strong>Fill UserName and Upload PDF</strong>
                        <form method="post" enctype="multipart/form-data">
                            <div class="form-input py-2">
                                <div class="form-group">
                                    <input type="text" class="form-control" placeholder="Enter your name" name="name"
                                        value="<?php echo e($_POST['name'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group">
                                    <input type="file" name="pdf_file" class="form-control" accept=".pdf,application/pdf" required>
                                </div>
                                <div class="form-group">
                                    <input type="submit" class="btn btn-primary" name="submit" value="Submit">
                                    <!-- ปุ่มกลับหน้าหลัก -->
                                    <a href="index.php" class="btn btn-secondary">Back</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
