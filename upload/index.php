<?php
include("conn.php");

$query = mysqli_query($conn, "SELECT * FROM pdf_data ORDER BY id");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF Files</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
</head>

<body>

    <div class="container" style="margin-top:30px">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        File from database
                    </div>
                    <div class="card-body">
                        <?php if (isset($_GET['msg'])) { ?>
                            <div class="alert alert-success"><?php echo e($_GET['msg']); ?></div>
                        <?php } ?>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Details name</th>
                                        <th>File name</th>
                                        <th class="text-center">Edit</th>
                                        <th class="text-center">Delete</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($result = mysqli_fetch_assoc($query)) { ?>
                                        <tr>
                                            <td><?php echo e($result['id']); ?></td>
                                            <td><?php echo e($result['username']); ?></td>
                                            <td>
                                                <!-- คลิกชื่อไฟล์เพื่อเปิด PDF -->
                                                <a href="pdf/<?php echo e(rawurlencode($result['filename'])); ?>" target="_blank">
                                                    <?php echo e($result['filename']); ?>
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                <a href="edit.php?id=<?php echo (int)$result['id']; ?>" title="Edit">
                                                    <img src="img/2280532.png" width="32" height="32" alt="Edit">
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                <!-- ลบด้วย POST และถามยืนยันก่อน -->
                                                <form method="post" action="delete.php" class="d-inline"
                                                    onsubmit="return confirm('Delete this file?');">
                                                    <input type="hidden" name="id" value="<?php echo (int)$result['id']; ?>">
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php } ?>

                                    <?php if (mysqli_num_rows($query) === 0) { ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">No files yet</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                        <a href="upload.php" class="btn btn-primary mb-3">Go to upload</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>
