<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Devint</title>
    <link rel="stylesheet" href="../public/css/main.css">

</head>
<body class="home">
<body>

<?php require ROOT . "/app/views/partials/header.php"; ?>

<main>
    <?php require $viewPath; ?>
</main>

<?php require ROOT . "/app/views/partials/footer.php"; ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128/examples/js/loaders/GLTFLoader.js"></script>
<script src="../public/js/hero.js"></script>

</body>
</html>