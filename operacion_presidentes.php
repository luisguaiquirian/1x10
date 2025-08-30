<?
	
	include 'class/system.php';
	$system = new System;

	switch ($_REQUEST['action']) 
	{
		case 'grabar':
			$system->where = "user like '$_POST[user]' or cedula = '$_POST[cedula]'";
			$system->table = 'users';
			if($system->count() > 0)
			{
				$data = ['r' => false];
				echo json_encode($data);
			}
			else
			{
				$system->table = 'users';
				unset($_POST['action']);
				unset($_POST['id_modificar']);
				$respuesta = $system->guardar($_POST);
				echo json_encode($respuesta);
			}
				
		break;

		case 'modificar':
				$system->table = 'users';
				$system->where = "id = ".$_POST['id_modificar'];
				unset($_POST['action']);
				unset($_POST['id_modificar']);

				$respuesta = $system->modificar($_POST);
				$respuesta['modificar'] = 1;
				echo json_encode($respuesta);
		break;
		case 'modificar_num':
				$system->table = 'telefonos';
				$system->where = "id = ".$_POST['id_modificar']." and numero =".$_POST['numero'];
				unset($_POST['action']);
				unset($_POST['id_modificar']);

				$respuesta = $system->modificar($_POST);
				$respuesta['modificar'] = 1;
				echo json_encode($respuesta);
		break;	

		case 'descartar_num':
				$system->table = 'mensajes';
				$system->where = "id = ".$_POST['id'];
				unset($_POST['action']);
				unset($_POST['id']);
				$respuesta = $system->modificar($_POST);
				$respuesta['modificar'] = 1;
				echo json_encode($respuesta);
		break;		
        case 'actualizar_total_nomina':
                      
            if ($_POST['nominareal'] < $_POST['nomina']){
            
				$data = ["r" => false];
				echo json_encode($data);            
				} 
			else
            {
				$system->table = 'users';
				$system->where = "id = ".$_POST['id'];
				unset($_POST['action']);
				unset($_POST['nomina']);
				unset($_POST['nominar']);
                unset($_POST['id']);
				$respuesta = $system->modificar($_POST);
				$respuesta['modificar'] = 1;
				echo json_encode($respuesta);
		}
		break;
		
		case 'buscar_parroquia':
			$system->sql = "SELECT id_parroquia, parroquia from parroquias where id_municipio = $_GET[mun] and id_estado = 17";
			echo json_encode($system->sql());
		break;
		
		case 'buscar_sector':
			$system->sql = "SELECT * from sectores where id_parroquia2 = $_GET[parr] and id_municipio2 = $_GET[mun] ORDER BY sector";
			echo json_encode($system->sql());
		break;

		case 'buscar_urbanismo':
			$system->sql = "SELECT * from urbanismos where id_parroquia3 = $_GET[parr] and id_municipio3 = $_GET[mun] and sector_barrio2 = $_GET[sect] ORDER BY urbanismo2";
			echo json_encode($system->sql());
		break;


		case 'buscar_ctro_votacion':
			
			$system->sql = "SELECT CODIGO, NOMBRE from tabla_mesa_2018";

			echo json_encode($system->sql());
		break;
        
        case 'buscar_muni':
			
			$system->sql = "SELECT * from municipios where id_estado = 17";

			echo json_encode($system->sql());
		break;

		case 'buscar_persona':
				$system->sql = "SELECT * from rep_sucre where cedula = ".$_GET['ced'];

				echo json_encode($system->sql());
			
		break;

		case 'buscar_1x10':
			
			$system->sql = "SELECT 1x10.*, tabla_mesa_2018.NOMBRE from 1x10
											INNER JOIN nomina ON nomina.id = 1x10.nomina_id
											INNER JOIN tabla_mesa_2018 ON tabla_mesa_2018.CODIGO = 1x10.ctro_votacion
											WHERE nomina.id = $_GET[nomina]";

			echo json_encode($system->sql());
		break;

		case 'buscar_votantes':
			
			$system->sql = "SELECT
									nomina.cedula,
									nomina.nombre_completo,
									users.nombre_empresa,
									nomina.telefono
									FROM
									nomina
									INNER JOIN users ON users.id = nomina.id_user
									WHERE
									users.id =  $_GET[nomina] AND nomina.check_voto = 1";

			echo json_encode($system->sql());
		break;
		
		case 'buscar_priorizados':
			
			$system->sql = "SELECT
votantes.id,
votantes.telefono,
votantes.Codestado,
votantes.CodMunicipio,
votantes.CodParrquia,
votantes.Nacionalidad,
votantes.cedula,
votantes.nombre_apellido,
votantes.Fecha_Nacimiento,
votantes.Estado_civil,
votantes.Sexo,
votantes.cod_cv,
votantes.CV_Viejo,
votantes.Mesa,
votantes.fecha,
votantes.hora,
Count(*) AS votos,
tabla_mesa_2018.CODIGO,
tabla_mesa_2018.MUN,
tabla_mesa_2018.MUNICIPIO,
tabla_mesa_2018.PARROQUIA,
tabla_mesa_2018.NOMBRE,
tabla_mesa_2018.ELECTORES,
tabla_mesa_2018.META
FROM
votantes
INNER JOIN tabla_mesa_2018 ON votantes.cod_cv = tabla_mesa_2018.CODIGO
WHERE
tabla_mesa_2018.MUN = $_GET[nomina]
GROUP BY
votantes.cod_cv";

			echo json_encode($system->sql());
		break;
				
		case 'grabar_sector':
			unset($_POST['id_parroquia']);
			$system->table ='sectores';
			$sector = trim($_POST['sector']);
			$system->where = "sector like '$sector' and id_municipio2 = '$_POST[id_municipio2]' and id_parroquia2 = '$_POST[id_parroquia2]'";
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
		
		case 'grabar_urbanismo':
			$system->table ='urbanismos';
			$urbanismo = trim($_POST['urbanismo2']);
			$system->where = "urbanismo2 like '$urbanismo' and id_municipio3 = '$_POST[id_municipio3]' and id_parroquia3 = '$_POST[id_parroquia3]' and sector_barrio2 = '$_POST[sector_barrio2]'";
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
				$system->table ='urbanismos';
				echo json_encode($system->guardar($_POST));
			}
		break;
		
		case 'grabar_num':
			$system->table ='telefonos';
			$telefono = trim($_POST['numero']);
			$system->where = "numero = '$telefono'";
			if($system->count() > 0)
			{
				$data = ["r" => false];
				echo json_encode($data);
			}
			else
			{	
				unset($_POST['action']);
				unset($_POST['id_modificar']);
				$system->table ='telefonos';
				echo json_encode($system->guardar($_POST));
			}
		break;
		
		case 'eliminar':
			$data = [];
			$system->table = "nomina";
			$system->where = ' id_user = '.$_POST['id'];
			if($system->count() > 0)
			{
				$data = ['r' => false];
			}
			else
			{
				$system->table = "users";
				$system->where = "id = ".$_POST['id'];
				$system->eliminar();
				$data = ['r' => true];
			}

			echo json_encode($data);
		break;

		case 'eliminar_num':
				$system->table = "telefonos";
				$system->where = "id = ".$_POST['id'];
				$system->eliminar();
				$data = ['r' => true];
			echo json_encode($data);
		break;
		
		default:
			# code...
			break;
	}

?>