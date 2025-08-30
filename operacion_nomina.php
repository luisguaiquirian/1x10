<?
	if(!isset($_SESSION))
	{
		session_start();
	}

	include './class/system.php';

	$system = new System;

	switch ($_REQUEST['action']) 
	{
		case 'buscar_nomina':
				$system->sql = "SELECT * from rep_sucre where cedula = ".$_GET['ced'];

				echo json_encode($system->sql());
		break;

		case'grabar':
			unset($_POST['id_modificar']);
			unset($_POST['action']);
			$system->table ="nomina";
			$system->where = "cedula = ".$_POST['cedula'];
			if($system->count() > 0)

            {
                  
            $system->sql = "SELECT
                            users.nombre_empresa
                            FROM
                            users
                            INNER JOIN nomina ON users.id = nomina.id_user
                            WHERE
                            nomina.cedula = ".$_POST['cedula'];
            $empresa = $system->sql();                
                $data[] = array('r' => false, "nombre_empresa" => $empresa[0]->nombre_empresa);
				echo json_encode($data);
				
			}
			else
			{	
				$_POST['fecha_nacimiento'] = date('Y-m-d', strtotime($_POST['fecha_nacimiento']));
				$system->table ='nomina';
				echo json_encode($system->guardar($_POST));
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
			
			$system->table = "nomina";
			$system->where = "id = ".$_POST['id_modificar'];
			$_POST['fecha_nacimiento'] = date('Y-m-d', strtotime($_POST['fecha_nacimiento']));
			unset($_POST['action']);
			unset($_POST['id_modificar']);

			$respuesta = $system->modificar($_POST);
			$respuesta['modificar'] = 1;
			echo json_encode($respuesta);
		break;

		case 'votar':
			
			$system->table = "nomina";
			$system->where = "id = ".$_POST['id'];
			$_POST['check_voto'] = '1';
			unset($_POST['action']);
			unset($_POST['id']);

			$respuesta = $system->modificar($_POST);
			$respuesta['modificar'] = 1;
			echo json_encode($respuesta);
		break;
		
		case 'eliminar':
			$data = [];
			$system->table = "1x10";
			$system->where = ' nomina_id = '.$_POST['id'];
			if($system->count() > 0)
			{
				$data = ['r' => false];
			}
			else
			{
				$system->table = "nomina";
				$system->where = "id = ".$_POST['id'];
				$system->eliminar();
				$data = ['r' => true];
			}

			echo json_encode($data);
		break;
	}
?>