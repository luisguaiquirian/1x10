<?
  include './class/system.php';
  
  System::validar_logueo();

  $system = new System;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Sistema de recolección de datos</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.5 -->
  <link rel="stylesheet" href="./assets/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="./assets/css/font-awesome.css">
  <link rel="stylesheet" href="./assets/css/style.css">
  <link rel="stylesheet" href="./assets/css/jquery.dataTables.css">
  <link rel="stylesheet" href="./assets/css/dataTables.bootstrap.css">
</head>
<body onload="setInterval('location.reload()',60000)">
<body>
	<header>
       <img class="img-responsive" src="imagenes/banner-p.jpg" width="100%">    
		<nav class="navbar navbar-inverse">
        <div class="container-fluid">
            <div class="navbar-header">

                 <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
                     <span class="sr-only">Toggle Navigation</span>
                     <span class="icon-bar"></span>
                     <span class="icon-bar"></span>
                     <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="#">Nomina 1x10</a>
             </div>
             <?
              include './partials/menu_nivel.php';
             ?>
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav navbar-right">
                    <li><a href="index.php?logout=1">Salir&nbsp;<i class="fa fa-power-off"></i></a></li>
                </ul>
            </div>
        </div>
    </nav>
	</header>
  <div class="row no-gutters">
      