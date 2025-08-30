<?php

	if(!isset($_SESSION))
	{
		session_start();
	}	
		
	include './conexion/connection.php';


	Class System extends Conexion
	{

		 private $connMysql = "" ;

		 public $campos;

		 public $values; 

		 public $table;

		 public $sql;

		 public $where = null;

		 public function __construct()
		 {
		 		
		 }

// ================== FUNCIONES ESTÁTICAS ============================================================

		 static function validar_logueo()
		 {
		 		if(!isset($_SESSION['user_id']))
		 		{
		 			header('location: index.php');
		 		}
		 }


//=================== FUNCIONES PÚBLICAS =============================================================

		 public function login($user, $pass)
		 {
		 		$this->connMysql = $this->conectarMysql();
		 		// Función que se encarga de validar el login
		 		$sql = "SELECT * from users where user = :user and password = :pass";
		 		$res = $this->connMysql->prepare($sql);
		 		$res->bindParam(':user', $user, PDO::PARAM_STR);
		 		$res->bindParam(':pass', $pass, PDO::PARAM_STR);
		 		$res->execute();
		 		
		 		$total = $res->rowCount();

		 		if($total > 0)
		 		{
		 			$rs = $res->fetchObject(__CLASS__);
		 			switch ($rs->nivel) 
		 			{
		 				case '1':
		 					$_SESSION['user_id'] = $rs->id;
				 			$_SESSION['nivel'] = $rs->nivel;
				 			$_SESSION['user'] = $rs->user;
				 			$res = null;
				 			$this->connMysql = null;		
				 			header('location: escritorio_admin.php');
		 				break;
		 				
		 				case '2':
		 					$_SESSION['user_id'] = $rs->id;
				 			$_SESSION['nivel'] = $rs->nivel;
				 			$_SESSION['user'] = $rs->user;
				 			$_SESSION['municipio'] = $rs->id_municipio;
				 			$_SESSION['parroquia'] = $rs->id_parroquia;
				 			$_SESSION['empresa'] = $rs->nombre_empresa;
				 			$res = null;
				 			$this->connMysql = null;		
				 			header('location: escritorio_presidentes.php');
		 				break;

                        case '3':
		 					$_SESSION['user_id'] = $rs->id;
				 			$_SESSION['nivel'] = $rs->nivel;
				 			$_SESSION['user'] = $rs->user;
				 			$_SESSION['municipio'] = $rs->id_municipio;
				 			$_SESSION['parroquia'] = $rs->id_parroquia;
				 			$_SESSION['empresa'] = $rs->nombre_empresa;
				 			$res = null;
				 			$this->connMysql = null;		
				 			header('location: escritorio_admin.php');
		 				break;
		 			}
		 			
		 			
		 		}
		 		else
		 		{
		 			
		 			$res = null;
		 			$this->connMysql = null;
		 			header('location: index.php?r=0');
		 		}
		 }

		 public function sql()
		 {
		 		$this->connMysql = $this->conectarMysql();

		 		$res = $this->connMysql->prepare($this->sql);

		 		$res->execute();

		 		$data = [];

 				while ($rs = $res->fetchObject(__CLASS__))
		 		{
		 			$data[] = $rs;
		 		}
		 		$res = null;

		 		$this->connMysql = null;

		 		return $data;
		 }

		 public function guardar($arreglo)
		 {

			 	// Función global para realizar un insert
		 		$this->connMysql = $this->conectarMysql();	

		 		$keys = "";
		 		$values = "";

		 		foreach ($arreglo as $key => $value) 
		 		{
		 			$keys .= $key.",";
		 			$values .= '"'.$value.'"'.",";
		 		}
		 		
		 		$keys = substr($keys, 0,strlen($keys) -1);
		 		$values = substr($values, 0,strlen($values) -1);

			 	$sql = 'INSERT INTO '.$this->table.' ('.$keys.') VALUES ('.$values.')';

			 	$res = $this->connMysql->prepare($sql);
				;
			 	if($res->execute())
			 	{
			 		$this->connMysql = null;

			 		$res = null;

			 		$this->table = null;

				 	$data = ['r' => true];
					
			 	}
			 	else
			 	{
			 		$this->connMysql = null;

			 		$res = null;

				 	$this->table = null;

				 	$data = ['r' => false,'sql' => $sql];
			 	}
			 	return $data;
		 }

		 public function modificar($arreglo)
		 {
		 	
		 	$this->connMysql = $this->conectarMysql();	

		 	$campos = " SET ";

		 	foreach ($arreglo as $key => $value) {
		 		$campos .= $key."=".'"'.$value.'", ';
		 	}
		 	
		 	$campos = substr($campos, 0, strlen($campos)- 2);

		 	$sql = "UPDATE ".$this->table.$campos."WHERE ".$this->where;

		 	$res = $this->connMysql->prepare($sql);
			$res->execute();
			$this->connMysql = null;

			if($res->execute())
			 	{
			 		$this->connMysql = null;

			 		$res = null;

			 		$this->table = null;

				 	$data = ['r' => true];
			 	}
			 	else
			 	{
			 		$this->connMysql = null;

			 		$res = null;

				 	$this->table = null;

				 	$data = ['r' => false,'sql' => $sql];
			 	}
			 	
			 	return $data;
		 }

		 public function eliminar()
		 {
		 		$this->connMysql = $this->conectarMysql();

				$sql = "DELETE from ".$this->table." WHERE ".$this->where;

				$res = $this->connMysql->prepare($sql);
				$res->execute();
				$this->connMysql = null;
		 }

		 public function find_plus($id)
		 {

		 		$this->connMysql = $this->conectarMysql();
		 		
		 			$sql = "SELECT $this->table.*, cv.nombre_centro, s.sector, u.urbanismo2 FROM ".$this->table."
					INNER JOIN centro_votaciones AS cv ON $this->table.ctro_votacion = cv.ctro_prop
					INNER JOIN sectores AS s ON $this->table.sector_barrio = s.id_sector
					INNER JOIN urbanismos AS u ON $this->table.urbanismo = u.id_urbanismo
					WHERE $this->table.id = ".$id;
					 		 		
		 		$res = $this->connMysql->prepare($sql);

		 		$res->execute();

 				$rs = $res->fetchObject(__CLASS__);
		 		
		 		$res = null;

		 		$this->connMysql = null;
		 		$this->table = null;

		 		return $rs;
		 }

		 public function find($id)
		 {
		 		$this->connMysql = $this->conectarMysql();

		 		$sql = "SELECT * from ".$this->table." WHERE id = ".$id;

		 		$res = $this->connMysql->prepare($sql);

		 		$res->execute();

 				$rs = $res->fetchObject(__CLASS__);
		 		
		 		$res = null;

		 		$this->connMysql = null;
		 		$this->table = null;

		 		return $rs;
		 }
		 public function find_numero($id)
		 {
		 		$this->connMysql = $this->conectarMysql();

		 		$sql = "SELECT * from ".$this->table." WHERE id = ".$id;

		 		$res = $this->connMysql->prepare($sql);

		 		$res->execute();

 				$rs = $res->fetchObject(__CLASS__);
		 		
		 		$res = null;

		 		$this->connMysql = null;
		 		$this->table = null;

		 		return $rs;
		 }
		 public function count()
		 {
		 		$this->connMysql = $this->conectarMysql();

		 		if($this->where)
		 		{

		 			$sql = "SELECT count(*) as total from ".$this->table." WHERE ".$this->where;
		 		}
		 		else
		 		{
		 			$sql = "SELECT count(*) as total from ".$this->table;	
		 		}
		 		
		 		$res = $this->connMysql->prepare($sql);
		 		$res->execute();
		 		$rs = $res->fetchObject(__CLASS__);
		 		$this->table = null;
		 		$this->where = null;
		 		return $rs->total;
		 }

		 public function cols_boostrap($cantidad)
		 {
		 		$col = "";

		 		if($cantidad >= 4)
		 		{
		 			$col = 3;
		 		}
		 		else
		 		{
		 			$col = 12 / $cantidad;
		 		}

		 		return $col;
		 }


	}
?>