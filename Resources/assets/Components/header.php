<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title><?=isset($title)?$title:"MagtimusPro"?></title>

  <!-- General CSS Files -->
  <link rel="stylesheet" href="<?=resource("modules/bootstrap/css/bootstrap.min.css")?>">
  <link rel="shortcut icon" href="<?=resource("img/favicon.ico")?>" type="image/x-icon">

  <link rel="stylesheet" href="<?=resource("modules/sweetalert/sweetalert2.css")?>">
  <link rel="stylesheet" href="<?=resource("modules/font-awesome/css/font-awesome.css")?>">
  <link rel="stylesheet" href="<?=resource("modules/datatables/datatables.min.css")?>">
  <link rel="stylesheet" href="<?=resource("modules/select2/css/select2.min.css")?>">
  
  
  <!-- Template CSS Principal-->
  <link rel="stylesheet" href="<?=resource("css/main.css")?>">
  <!-- Template CSS-->
  <?=isset($header)?$header:""?>

</head>
<body class="<?=isset($class)?$class:""?>">

