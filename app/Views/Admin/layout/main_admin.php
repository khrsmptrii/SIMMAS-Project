<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'SIMMAS' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<body class="d-flex">

    <!-- Include Sidebar -->
    <?= $this->include('Admin/layout/sidebar') ?>

    <!-- Content -->
    <div class="flex-grow-1 p-4">
        <?= $this->renderSection('content') ?>
    </div>

</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    setTimeout(() => {
        let flash = document.getElementById('flashMessage');
        if (flash) {
            // pakai class fade out bootstrap
            flash.classList.remove('show');
            flash.classList.add('fade');
        }
    }, 5000); // 5000 ms = 5 detik
</script>


</html>