<?
	if(!isset($_SESSION))
	{
			session_start();
			print_r($_SESSION);
	}	
	switch ($_SESSION['nivel']) 
	{
		case '1':
			echo '<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
			<ul class="nav navbar-nav">
							<li><a href="escritorio_admin.php">Listado de Presidentes&nbsp;<i class="fa fa-user"></i></a></li>
							<li><a href="registrar_presidentes.php">Registrar Cuenta&nbsp;<i class="fa fa-user-plus"></i></a></li>
                <li class="dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown">Elecciones 2024  <b class="caret"></b></a>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="elecciones2024.php" target="_self">Voto Institucional&nbsp;<i class="fa fa-university"></i></a></li>
                        <li><a href="elecciones2024_nom.php" target="_self">Voto Detallado nomina&nbsp;<i class="fa fa-university"></i></a></li>						
                        <li><a href="elecciones2024_1x10.php" target="_self">Voto Detallado 1X10&nbsp;<i class="fa fa-university"></i></a></li>						
                    </ul>
                </li>				    
                <li class="dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown">Reportes <b class="caret"></b></a>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="reporteinst.php" target="_blank">Reporte General&nbsp;<i class="fa fa-file-pdf-o"></i></a>
                        </li>
                        <li><a href="form_reporte.php">Centros de Votación&nbsp;<i class="fa fa-file-pdf-o"></i></a>
                        </li>
                        <li><a href="form_reporte_nomina.php">Nómina por Centro de Votación&nbsp;<i class="fa fa-file-pdf-o"></i></a>
                        </li>
                    </ul>
                </li>					
            </ul>
			<div>';
		break;
		//  <li><a href="docs/planilla_1x10_institucionalll.pdf" target="_blank">Descargar Planilla&nbsp;<i class="fa fa-file-text-o"></i></a></li>
		case '2':
			echo '<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
					<ul class="nav navbar-nav">
							<li><a href="escritorio_presidentes.php">Listado de Nomina&nbsp;<i class="fa fa-user"></i></a></li>
							<li><a href="registrar_nomina.php">Registrar Nómina&nbsp;<i class="fa fa-user-plus"></i></a></li>
							<li><a href="censo_1x10.php">Censo 1x10&nbsp;<i class="fa fa-users"></i></a></li>
							<li><a href="docs/planilla_1x10_institucional.pdf" target="_blank">Descargar Planilla&nbsp;<i class="fa fa-file-text-o"></i></a></li>
							<li><a href="#" data-toggle="modal" data-target="#act_tnomina">Actualizar Total Nómina&nbsp;<i class="fa fa-file-text-o"></i></a></li>
                <li class="dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown">Reportes <b class="caret"></b></a>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="reporte_nomina.php" target="_blank">Imprimir Nómina&nbsp;<i class="fa fa-file-pdf-o"></i></a>
                        </li>
                        <li><a href="reporte_1x10.php" target="_blank">Imprimir 1X10&nbsp;<i class="fa fa-file-pdf-o"></i></a>
                        </li>
                    </ul>
                </li>				    
				    </ul>
					<div>';
		break;
        
        case '3':
			echo '<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
			<ul class="nav navbar-nav">
							<li><a href="escritorio_admin.php">Listado de Presidentes&nbsp;<i class="fa fa-user"></i></a></li>
							<li><a href="registrar_presidentes.php">Registrar Cuenta&nbsp;<i class="fa fa-user-plus"></i></a></li>			    
                <li class="dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown">Reportes <b class="caret"></b></a>
                    <ul class="dropdown-menu" role="menu">
                        <li><a href="reporteinst.php" target="_blank">Reporte General&nbsp;<i class="fa fa-file-pdf-o"></i></a>
                        </li>
                        <li><a href="form_reporte.php">Centros de Votación&nbsp;<i class="fa fa-file-pdf-o"></i></a>
                        </li>
                        <li><a href="form_reporte_nomina.php">Nómina por Centro de Votación&nbsp;<i class="fa fa-file-pdf-o"></i></a>
                        </li>
                    </ul>
                </li>					
            </ul>
			<div>';
		break;
	}

		
