<?
	if(!isset($_SESSION))
	{
		session_start();
	}

	include './class/system.php';

	$system = new System;

	switch ($_REQUEST['action']) 
	{
		case 'buscar_personal':
			$system->sql = "SELECT * from rep_sucre where cedula = ".$_GET['ced'];
			echo json_encode($system->sql());
		break;

		case'grabar':
			unset($_POST['id_modificar']);
			unset($_POST['action']);
			
			$system->table ="1x10";
			$system->where = "cedula = ".$_POST['cedula'];
			if($system->count() > 0)
			{
				$data = ['r' => false];
				echo json_encode($data);
			}
			else
			{	
				$_POST['fecha_nacimiento'] = date('Y-m-d', strtotime($_POST['fecha_nacimiento']));
				$system->table ="1x10";
				$respuesta = $system->guardar($_POST);
				$respuesta['nomina_id'] = $_POST['nomina_id'];
				echo json_encode($respuesta);
			}
			
		break;
		case 'grabar_sector':
			$system->table ='sectores';
			$system->where = "sector like '$_POST[sector]'";
			if($system->count() > 0)
			{
				$data = ["r" => false];
				echo json_encode($data);
			}
			else
			{	
				unset($_POST['action']);				
				unset($_POST['id_municipio']);
				unset($_POST['id_parroquia']);
				$system->table ='sectores';
				echo json_encode($system->guardar($_POST));
			}
		break;
		case 'modificar':
			
			$system->table = "1x10";
			$system->where = "id = ".$_POST['id_modificar'];
			$_POST['fecha_nacimiento'] = date('Y-m-d', strtotime($_POST['fecha_nacimiento']));

			unset($_POST['action']);
			unset($_POST['id_modificar']);

			$respuesta = $system->modificar($_POST);
			$respuesta['modificar'] = 1;
			$respuesta['nomina_id'] = $_POST['nomina_id'];
			echo json_encode($respuesta);
		break;
		
		case 'eliminar':
			$system->table = "1x10";
			$system->where = "id = ".$_POST['id'];
			$system->eliminar();
		break;

		case 'votar':
			
			$system->table = "1x10";
			$system->where = "id = ".$_POST['id'];
			$_POST['check_voto'] = '1';
			unset($_POST['action']);
			unset($_POST['id']);

			$respuesta = $system->modificar($_POST);
			$respuesta['modificar'] = 1;
			echo json_encode($respuesta);
		break;
	}
?>