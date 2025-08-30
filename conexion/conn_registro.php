<?php

$hostname_conn_registro = "localhost";
$database_conn_registro = "1x10";
$username_conn_registro = "root";
$password_conn_registro = "Ch4N64m4";

$conn_registro = mysql_pconnect($hostname_conn_registro, $username_conn_registro, $password_conn_registro) or trigger_error(mysql_error(),E_USER_ERROR); 
mysql_select_db($database_conn_registro, $conn_registro);
mysql_query("SET NAMES 'utf8'");
			

?>