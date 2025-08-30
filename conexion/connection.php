<?php

class Conexion
{

	public function conectarMysql()
	{
			$conn = new PDO('mysql:host='.'localhost'.'; dbname='.'1x10', 'root', 'Ch4N64m4', array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
			return $conn;
	}

}

			

?>