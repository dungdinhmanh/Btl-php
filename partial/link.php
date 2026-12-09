<?php
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$isAdminPage = basename($scriptPath) === 'admin.php' || str_contains($scriptPath, '/admin/');
$assetPrefix = str_contains($scriptPath, '/admin/') ? '../' : '';
?>
<link rel="stylesheet" href="<?= $assetPrefix ?>css/style.css?v=<?= (int) filemtime(__DIR__ . '/../css/style.css') ?>" />
<link rel="icon" href="<?= $assetPrefix ?>assets/favicon.png" />
<link
    href="../lib/bootstrap/css/bootstrap.min.css"
    rel="stylesheet"
    crossorigin="anonymous"
/>
<?php if ($isAdminPage): ?>
	<link rel="stylesheet" href="<?= $assetPrefix ?>css/admin.css?v=<?= (int) filemtime(__DIR__ . '/../css/admin.css') ?>" />
<?php endif; ?>
<link
    rel="stylesheet"
    href="../lib/css/bootstrap-icons.min.css"
/>
<link
    rel="stylesheet"
    href="../lib/css/chakra-petch.css"
/>
<script
    src="../lib/js/bootstrap.bundle.min.js"
    crossorigin="anonymous">
</script>
<script
    src="../lib/js/jquery.min.js"
    crossorigin="anonymous">
</script>