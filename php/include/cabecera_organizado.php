<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'Sitio de Anuncios'; ?></title>
    <link rel="stylesheet" type="text/css" href="<?php echo $base_url; ?>css/styles.css">
    <?php if(isset($css_file)): ?>
    <link rel="stylesheet" type="text/css" href="<?php echo $base_url; ?>css/<?php echo $css_file; ?>.css" title="Estilo principal">
    <?php endif; ?>
</head>
