<?php

	if(!isset($_SESSION))
	{
		session_start();
	}	

	if(isset($_GET['logout']))
	{
		$_SESSION = [];
	}

	$mensaje = "";

	if(isset($_POST['usuario']))
	{
			require_once 'class/system.php';
			$system = new System;

			$system->login($_POST['usuario'],$_POST['password']);
	}

	if(isset($_GET['r']))
	{
		$mensaje = 'Error en sus credenciales por favor intentelo de nuevo.';
	}

?>
<html>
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
	  </head>


	<body class="hold-transition">
		
        <img class="img-responsive" src="imagenes/banner-p.jpg" width="1440" height="135">
      
    <nav class="navbar navbar-default">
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
	            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
	                <ul class="nav navbar-nav navbar-right">
	                    <li><a href="#">Recuperar Contraseña</a></li>
	                </ul>
	            </div>
	        </div>
	    </nav>

	<div class="container">
	    <div class="row">
	    <div class="login-logo">
	    	<?
	    		if($mensaje != "")
	    		{
	    			echo '<p class="text-center alert alert-danger" id="aviso">'.$mensaje.'</p>';
	    		}
	    	?>
	      </div><!-- /.login-logo -->
	        <div class="col-md-8 col-md-offset-2"> 
	            <div class="panel panel-default">
	                <div class="panel-heading"><strong>Login</strong></div>
	                <div class="panel-body">
                    <div class="col-md-12"><h2 class="text-warning text-center">LABORES DE MANTENIMIENTO</h2></div>
              <div class="col-md-12"><h2 class="text-warning text-center">EL SISTEMA ESTARÁ DISPONIBLE EN BREVES MOMENTOS</h2></div>
              <br>      
              <iframe width="700" height="222" src="https://w2.countingdownto.com/1920103" frameborder="0"></iframe>
                    
<!--	                    <form class="form-horizontal" role="form" method="POST" action="<? echo $_SERVER['PHP_SELF']; ?>">

	                        <div class="form-group">
	                            <label for="usuario" class="col-md-4 control-label">Usuario</label>

	                            <div class="col-md-6">
	                                <input id="usuario" type="usuario" class="form-control" name="usuario">
	                            </div>
	                        </div>

	                        <div class="form-group">
	                            <label for="password" class="col-md-4 control-label">Password</label>
	                            <div class="col-md-6">
	                                <input id="password" type="password" class="form-control" name="password">
	                            </div>
	                        </div>
	                        <div class="form-group">
	                            <div class="col-md-6 col-md-offset-4">
	                                <button type="submit" class="btn btn-primary">
	                                    <i class="fa fa-btn fa-sign-in"></i> Entrar
	                                </button>
	                            </div>
	                        </div>
	                    </form>	<br>
--><!--<div class="col-md-12 text-center warning text-primary">
<h3 class="alert-warning">
MIENTRAS SE TERMINAN LOS AJUSTES DEL SISTEMA DESCARGUE LA SIGUIENTE PLANILLA Y ENTREGUE AL PERSONAL DE SU NÓMINA PARA QUE ACTIVEN SU 1X10
</h3>
<H2 class="alert-danger">
<a href="docs/planilla_1x10_institucional.pdf" title="Planilla 1x10 Institucional" target="_blank">DESCARGUE AQUI</a>
</H2>
</div> -->                       
                        
                        </div><!-- /.login-box -->
	                </div>
	            </div>
	        </div>
	    </div>
	</div>
	<script src="./assets/js/jQuery-2.1.4.min.js'"></script>
	        <!-- Bootstrap 3.3.5 -->
	<script src="./assets/js/bootstrap.min.js"></script>
	</body>
</html>

<script>
    $(function(){
        let mensaje = '<?php echo $mensaje; ?>'
        
        if(mensaje != "")
        {

        	let aviso = $('#aviso')

        	setTimeout(function(){
        		aviso.hide('slow')
        	}, 2000)
        }
    });
</script>