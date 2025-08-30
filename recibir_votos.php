<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body onload="setInterval('location.reload()',60000)">
    
</body>
</html>
<?php

require_once('conexion/conn_registro.php');

    $objGsmIn       = new COM ("ActiveXperts.GsmIn");
    $objGsmIn->Device        = "COM1";
    $objGsmIn->DeviceSpeed   = 19200;
    $objGsmIn->EnterPin('0000');

   If ($objGsmIn->LastError == 0) {
       $objGsmIn->DeleteAfterReceive=true;
       $objGsmIn->Receive;
       if($objGsmIn->LastError==0) {
   		$objGsmIn->GetFirstMessage;
   				while($objGsmIn->LastError==0) {
      				$tiempo      =$objGsmIn->MessageTime;
      				$telefono =$objGsmIn->MessageSender;
      				$mensaje      =$objGsmIn->MessageData;
                    $fecha = date("Y/m/d");
                    $hora = date("h:i:sa");
					if (!empty($mensaje))
                    {
                
            $sql7 = "SELECT numero FROM telefonos WHERE numero =".$telefono;
            $resultado7 = mysql_query($sql7, $conn_registro); 
            if (mysql_num_rows($resultado7)==0)
                {
                $sql8 = "INSERT INTO telefonos (numero,nombre,ctro_votacion,municipio,estado) VALUES ('".$telefono."','NO REGISTRADO','000000001','9','17');";
                mysql_query($sql8, $conn_registro);
            }
                        $data = trim($mensaje);
                        $nced = count(explode(" ", $data));
                        $cedulas = explode(" ", $data);
                        for ($x = 0; $x < $nced; $x++) 
                        {
			$sql1 = "SELECT cedula from nomina where cedula =".$cedulas[$x];
                        $resultado1 = mysql_query($sql1, $conn_registro); 
                            if (mysql_num_rows($resultado1)>0)
                            {
                                $sql = "UPDATE nomina SET check_voto =1 WHERE cedula =".$cedulas[$x];
                                mysql_query($sql, $conn_registro); 
                                
                            
                                $sql4 = "SELECT * from votantes where cedula =".$cedulas[$x];
                                $resultado4 = mysql_query($sql4, $conn_registro); 
                                $row4 = mysql_fetch_array($resultado4);
                                if(empty($row4))
                                {

                                $sql2 = "SELECT * from rep_sucre where cedula =".$cedulas[$x];
                                $resultado2 = mysql_query($sql2, $conn_registro); 
                                $row = mysql_fetch_array($resultado2);
                                
                                    if(!empty($row)){
                                    
                                $sql2 = "INSERT INTO votantes (telefono,Codestado,CodMunicipio,CodParrquia,Nacionalidad,cedula,nombre_apellido,Fecha_Nacimiento,Estado_civil,Sexo,cod_cv,CV_Viejo,Mesa,fecha,hora) VALUES ('".$telefono."','".$row['Codestado']."','".$row['CodMunicipio']."','".$row['CodParrquia']."','".$row['Nacionalidad']."','".$row['cedula']."','".$row['nombre_apellido']."','".$row['Fecha_Nacimiento']."','".$row['Estado_civil']."','".$row['Sexo']."','".$row['cod_cv']."','".$row['CV_Viejo']."','".$row['Mesa']."','".$fecha."','".$hora."');";
                                mysql_query($sql2, $conn_registro);   
                                    }
                                    else{			                 
                                        $sql = "INSERT INTO rechazados (numero,mensaje,nombre,fecha,hora) VALUES ('".$telefono."','".$cedulas[$x]."','RECHAZADO','".$fecha."','".$hora."');";
                                        mysql_query($sql, $conn_registro); 
                                    }
						      }
                            }
						      else
                              {
                                $sql5 = "SELECT * from votantes where cedula =".$cedulas[$x];
                                $resultado5 = mysql_query($sql5, $conn_registro); 
                                $row5 = mysql_fetch_array($resultado5);
                                if(empty($row5))
                                {  
                                  
                                $sql3 = "SELECT * from rep_sucre where cedula =".$cedulas[$x];
                                $resultado3 = mysql_query($sql3, $conn_registro); 
                                $row = mysql_fetch_array($resultado3);
                                    
                                    if(!empty($row)){
                                        
                            $sql3 = "INSERT INTO votantes (telefono,Codestado,CodMunicipio,CodParrquia,Nacionalidad,cedula,nombre_apellido,Fecha_Nacimiento,Estado_civil,Sexo,cod_cv,CV_Viejo,Mesa,fecha,hora) VALUES ('".$telefono."','".$row['Codestado']."','".$row['CodMunicipio']."','".$row['CodParrquia']."','".$row['Nacionalidad']."','".$row['cedula']."','".$row['nombre_apellido']."','".$row['Fecha_Nacimiento']."','".$row['Estado_civil']."','".$row['Sexo']."','".$row['cod_cv']."','".$row['CV_Viejo']."','".$row['Mesa']."','".$fecha."','".$hora."');";
                                mysql_query($sql3, $conn_registro);     
                                    }
                                    else{			                 
                                        $sql = "INSERT INTO rechazados (numero,mensaje,nombre,fecha,hora) VALUES ('".$telefono."','".$cedulas[$x]."','RECHAZADO','".$fecha."','".$hora."');";
                                        mysql_query($sql, $conn_registro); 
                                    }
							  }
                              }
                              }
                        

      				$objGsmIn->GetNextMessage;
             				
					}
                    
                    
  
	    }
		}
      	else
		{
        $result = $objGsmIn->GetErrorDescription($objGsmIn->LastError);
		echo $result;echo "<br>";
  	     }
   }
mysql_close();
?>