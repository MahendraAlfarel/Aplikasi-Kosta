<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title><?= $title; ?> - KOSTA</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="templatemo">
    <!-- 
	Medigo Template
	http://www.templatemo.com/preview/templatemo_460_medigo
    -->

    <!-- Google Fonts -->
    <link href="http://fonts.googleapis.com/css?family=PT+Serif:400,700,400italic,700itali" rel="stylesheet">
    <link href="http://fonts.googleapis.com/css?family=Raleway:400,900,800,700,500,200,100,600" rel="stylesheet">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="<?= base_url('css/user/bootstrap/bootstrap.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/user/misc.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/user/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/user/orange-scheme.css') ?>">

    <!-- JavaScripts -->
    <script src="<?= base_url('js/user/jquery-1.10.2.min.js') ?>"></script>
    <script src="<?= base_url('js/user/jquery-migrate-1.2.1.min.js') ?>"></script>

    <link rel="shortcut icon" href="" type="image/x-icon" />
</head>

<body>
    <?= $this->include('layout/user/header'); ?>

    <?= $this->renderSection('content'); ?>

    <?= $this->include('layout/user/footer'); ?>

    <!-- Scripts JS -->
    <script src="<?= base_url('js/user/min/plugins.min.js') ?>"></script>
    <script src="<?= base_url('js/user/min/medigo-custom.min.js') ?>"></script>
    <script src="<?= base_url('js/user/style.js') ?>"></script>
    <?php if (session()->getFlashdata('login')) : ?>
        <script>
            window.onload = function() {
                alert("<?= session()->getFlashdata('login'); ?>");
            }
        </script>
    <?php endif; ?>
</body>

</html>