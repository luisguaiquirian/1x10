<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body onload="setInterval('location.reload()',5000)">

</body>
</html>
<?php

require_once('conexion/conn_registro.php');

    $objGsmIn       = new COM ("ActiveXperts.GsmIn");

    $objGsmIn->Device        = "COM14";
    $objGsmIn->DeviceSpeed   = 19200;
    $objGsmIn->EnterPin('0000');

   If ($objGsmIn->LastError == 0) {
       $objGsmIn->DeleteAfterReceive=true;
       $objGsmIn->Receive;
       if($objGsmIn->LastError==0) {
   		$objGsmIn->GetFirstMessage;
   				while($objGsmIn->LastError==0) {
      				$tiempo   =$objGsmIn->MessageTime;
      				$telefono =  $objGsmIn->MessageSender;
      				$mensaje      =$objGsmIn->MessageData;
                    $fecha = date("Y/m/d");
                    $hora = date("h:i:sa");
					if (!empty($mensaje))
                    {
                        $data = trim($mensaje);
                        $str = strtoupper($data);
                        $nced = count(explode(" ", $str));

                        switch ($nced) 
                        {
                            
                            case '2':
                                $cedulas = explode(" ", $str);
                                $tipo = $cedulas[0];
                                $ci = $cedulas[1];
                                if($tipo == 'ACTIVAR'){
                                    $sql_act = "SELECT * from rep_sucre where cedula =".$ci;
                                    $resultado_act = mysql_query($sql_act, $conn_registro);
                                     $row_act = mysql_fetch_array($resultado_act);
    
                                     if(!empty($row_act)){
                                        $sql1 = "SELECT * from telefonos where ctro_votacion = '".$row_act[cod_cv]."'";
                                        $resultado1 = mysql_query($sql1, $conn_registro);
                                         $row1 = mysql_fetch_array($resultado1);
    
                                         if(empty($row1)){
                                            $sql2 = "INSERT INTO telefonos (numero,nombre,ctro_votacion,municipio,estado) VALUES ('".$telefono."','".$row_act['nombre_apellido']."','".$row_act['cod_cv']."','".$row_act['CodMunicipio']."','".$row_act['Codestado']."');";
                                            mysql_query($sql2, $conn_registro);

                                            //Respuesta de activacion de número telefónico

                                            $objGsmOut = new COM( "ActiveXperts.GsmOut" );
                                            $puerto = 'COM14';
                                            $velocidad = 0;
                                            $estado = 0;
                                            $objGsmOut->Device              = $puerto;
                                            $objGsmOut->MessageRecipient    = $telefono; 
                                            $objGsmOut->MessageData         = "Activacion Exitosa";  
                                            
                                            if($objGsmOut->LastError == 0){
                                                $objGsmOut->Send();
                                            }

                                         }else{
                                            $sql8 = "INSERT INTO nulos (telefono,mensaje) VALUES ('".$telefono."','".$mensaje."');";
                                            mysql_query($sql8, $conn_registro); 

                                            //Respuesta de rechazo
                                            $objGsmOut = new COM( "ActiveXperts.GsmOut" );
                                            $puerto = 'COM14';
                                            $velocidad = 0;
                                            $estado = 0;
                                            $objGsmOut->Device              = $puerto;
                                            $objGsmOut->MessageRecipient    = $telefono; 
                                            $objGsmOut->MessageData         = "Ya se encuentra registrado un numero de telefono asociado a esta UBCH, cumuniquese con soporte tecnico a los numeros: 04264926947 / 04167940769 / 04167846181";  
                                            
                                            if($objGsmOut->LastError == 0){
                                                $objGsmOut->Send();
                                            }
                                         }
                                     }else{
                                        $sql9 = "INSERT INTO nulos (telefono,mensaje) VALUES ('".$telefono."','".$mensaje."');";
                                        mysql_query($sql9, $conn_registro);

                                        //Respuesta de rechazo
                                        $objGsmOut = new COM( "ActiveXperts.GsmOut" );
                                        $puerto = 'COM14';
                                        $velocidad = 0;
                                        $estado = 0;
                                        $objGsmOut->Device              = $puerto;
                                        $objGsmOut->MessageRecipient    = $telefono; 
                                        $objGsmOut->MessageData         = "Usted no esta inscrito en Registro Electoral Permanente, Verifique el numero de cedula";  
                                        
                                        if($objGsmOut->LastError == 0){
                                            $objGsmOut->Send();
                                        }
                                     }
                                }else{
                                    $sql10 = "INSERT INTO nulos (telefono,mensaje) VALUES ('".$telefono."','".$mensaje."');";
                                    mysql_query($sql10, $conn_registro);

                                    //Respuesta de rechazo
                                    $objGsmOut = new COM( "ActiveXperts.GsmOut" );
                                    $puerto = 'COM14';
                                    $velocidad = 0;
                                    $estado = 0;
                                    $objGsmOut->Device              = $puerto;
                                    $objGsmOut->MessageRecipient    = $telefono; 
                                    $objGsmOut->MessageData         = "Error de activacion, debe enviar la palabra activar dejar un espacio y seguido su numero de cedula";  
                                    
                                    if($objGsmOut->LastError == 0){
                                        $objGsmOut->Send();
                                    }
                                }

                            
                            break;
   
                           case '3':

                                $cedulas = explode(" ", $str);
                                $tipo = $cedulas[0];
                                $ci = $cedulas[1];
                                $votos = $cedulas[2];
                                $sql1 = "SELECT * from telefonos where numero =".$telefono;
                                $resultado1 = mysql_query($sql1, $conn_registro);
                                $row1 = mysql_fetch_array($resultado1);
                                if(!empty($row1)){

                                    if($tipo == "G" OR $tipo == "A" OR $tipo == "C" OR $tipo == "D" OR $tipo == "DL" OR $tipo == "CL"){


                                        $sql3 = "SELECT * from rep_sucre where cedula =".$ci;
                                        $resultado3 = mysql_query($sql3, $conn_registro); 
                                        $row3 = mysql_fetch_array($resultado3);

                                        $sql30 = "SELECT * FROM cargos WHERE tipo = '$tipo'";
                                        $resultado30 = mysql_query($sql30, $conn_registro); 
                                        $row30 = mysql_fetch_array($resultado30);

                                        if(!empty($row3)){
                                            $sqlg = "SELECT * FROM postulados where cedula =".$ci;
                                            $resulg = mysql_query($sqlg, $conn_registro);
                                            $rowg = mysql_fetch_array($resulg);

                                            if(empty($rowg)){
                                                $sql4 = "INSERT INTO postulados (cedula,nombre,cant_votos,tipo,municipio,estado) VALUES ('".$ci."','".$row3['nombre_apellido']."','".$votos."','".$tipo."','".$row3['CodMunicipio']."','".$row3['Codestado']."');";
                                                mysql_query($sql4, $conn_registro); 
            
                                                $sql4 = "INSERT INTO postulados_g (cedula,nombre,cant_votos,tipo,cod_cv,municipio,estado) VALUES ('".$ci."','".$row3['nombre_apellido']."','".$votos."','".$tipo."','".$row3['cod_cv']."','".$row3['CodMunicipio']."','".$row3['Codestado']."');";
                                                mysql_query($sql4, $conn_registro); 

                                                $sql30 = "SELECT * from cargos where tipo ='".$tipo."'";
                                                $resultado30 = mysql_query($sql30, $conn_registro); 
                                                $row30 = mysql_fetch_array($resultado30);

                                                //Respuesta postulación exitosa
                                                $objGsmOut = new COM( "ActiveXperts.GsmOut" );
                                                $puerto = 'COM14';
                                                $velocidad = 0;
                                                $estado = 0;
                                                $objGsmOut->Device              = $puerto;
                                                $objGsmOut->MessageRecipient    = $telefono; 
                                                $objGsmOut->MessageData         = $row3['nombre_apellido']." ha sido postulado exitosamente como ".$row30['cargo'];  
                                                
                                                    if($objGsmOut->LastError == 0){
                                                        $objGsmOut->Send();
                                                    }
                                            }else{
                                                if($tipo == $rowg['tipo']){
                                                    $suma = $rowg['cant_votos']+$votos;              
                                                    $sqlu = "UPDATE postulados SET cant_votos = $suma WHERE id= $rowg[id]";
                                                    mysql_query($sqlu, $conn_registro); 

                                                    $sql4 = "INSERT INTO postulados_g (cedula,nombre,cant_votos,tipo,cod_cv,municipio,estado) VALUES ('".$ci."','".$row3['nombre_apellido']."','".$votos."','".$tipo."','".$row3['cod_cv']."','".$row3['CodMunicipio']."','".$row3['Codestado']."');";
                                                    mysql_query($sql4, $conn_registro);

                                                    
                                                    //Respuesta regiso de votos
                                                    $objGsmOut = new COM( "ActiveXperts.GsmOut" );
                                                    $puerto = 'COM14';
                                                    $velocidad = 0;
                                                    $estado = 0;
                                                    $objGsmOut->Device              = $puerto;
                                                    $objGsmOut->MessageRecipient    = $telefono; 
                                                    $objGsmOut->MessageData         = "Se han registrado ".$votos." votos"." para ".$row3['nombre_apellido']." al cargo de ".$row30['cargo'];  
                                                    
                                                        if($objGsmOut->LastError == 0){
                                                            $objGsmOut->Send();
                                                        }

                                                }else{

                                                    $sqlg = "SELECT * FROM postulados where tipo = '".$tipo."' AND cedula =".$ci;
                                                    $resulg = mysql_query($sqlg, $conn_registro);
                                                    $rowg = mysql_fetch_array($resulg);

                                                    if(!empty($rowg)){
                                                        $suma = $rowg['cant_votos']+$votos;              
                                                        $sqlu = "UPDATE postulados SET cant_votos = $suma WHERE id= $rowg[id]";
                                                        mysql_query($sqlu, $conn_registro);
                                                        
                                                        //Respuesta regiso de votos
                                                        $objGsmOut = new COM( "ActiveXperts.GsmOut" );
                                                        $puerto = 'COM14';
                                                        $velocidad = 0;
                                                        $estado = 0;
                                                        $objGsmOut->Device              = $puerto;
                                                        $objGsmOut->MessageRecipient    = $telefono; 
                                                        $objGsmOut->MessageData         = "Se han registrado ".$votos." votos"." para ".$rowg['nombre']." al cargo de ".$row30['cargo'];  
                                                        
                                                            if($objGsmOut->LastError == 0){
                                                                $objGsmOut->Send();
                                                            }

                                                    }else{

                                                        $sql4 = "INSERT INTO postulados (cedula,nombre,cant_votos,tipo,municipio,estado) VALUES ('".$ci."','".$row3['nombre_apellido']."','".$votos."','".$tipo."','".$row3['CodMunicipio']."','".$row3['Codestado']."');";
                                                        mysql_query($sql4, $conn_registro); 
                    
                                                        $sql4 = "INSERT INTO postulados_g (cedula,nombre,cant_votos,tipo,cod_cv,municipio,estado) VALUES ('".$ci."','".$row3['nombre_apellido']."','".$votos."','".$tipo."','".$row3['cod_cv']."','".$row3['CodMunicipio']."','".$row3['Codestado']."');";
                                                        mysql_query($sql4, $conn_registro); 

                                                        //Respuesta postulación exitosa
                                                        $objGsmOut = new COM( "ActiveXperts.GsmOut" );
                                                        $puerto = 'COM14';
                                                        $velocidad = 0;
                                                        $estado = 0;
                                                        $objGsmOut->Device              = $puerto;
                                                        $objGsmOut->MessageRecipient    = $telefono; 
                                                        $objGsmOut->MessageData         = $row3['nombre_apellido']." ha sido postulado exitosamente como ".$row30['cargo'];  
                                                        
                                                            if($objGsmOut->LastError == 0){
                                                                $objGsmOut->Send();
                                                            }

                                                    }

                                                    
  
                                                }

                                            }
                                        }else{
                                            $sql8 = "INSERT INTO nulos (telefono,mensaje) VALUES ('".$telefono."','".$mensaje."');";
                                            mysql_query($sql8, $conn_registro);

                                            //Respuesta de rechazo no inscrito en el CNE
                                            $objGsmOut = new COM( "ActiveXperts.GsmOut" );
                                            $puerto = 'COM14';
                                            $velocidad = 0;
                                            $estado = 0;
                                            $objGsmOut->Device              = $puerto;
                                            $objGsmOut->MessageRecipient    = $telefono; 
                                            $objGsmOut->MessageData         = "El postulado no esta inscrito en el REP, Verifique el numero de cedula";  
                                            
                                                if($objGsmOut->LastError == 0){
                                                    $objGsmOut->Send();
                                                }
                                        }

                                    }else{
                                        $sql8 = "INSERT INTO nulos (telefono,mensaje) VALUES ('".$telefono."','".$mensaje."');";
                                        mysql_query($sql8, $conn_registro);

                                        //Respuesta rechazo tipo de cargo
                                        $objGsmOut = new COM( "ActiveXperts.GsmOut" );
                                        $puerto = 'COM14';
                                        $velocidad = 0;
                                        $estado = 0;
                                        $objGsmOut->Device              = $puerto;
                                        $objGsmOut->MessageRecipient    = $telefono; 
                                        $objGsmOut->MessageData         = "El tipo de cargo a postular no coinside";  
                                        
                                            if($objGsmOut->LastError == 0){
                                                $objGsmOut->Send();
                                            }
                                    }

                                }else{
                                    $sql8 = "INSERT INTO nulos (telefono,mensaje) VALUES ('".$telefono."','".$mensaje."');";
                                    mysql_query($sql8, $conn_registro);

                                    //Respuesta rechazo tipo de cargo
                                    $objGsmOut = new COM( "ActiveXperts.GsmOut" );
                                    $puerto = 'COM14';
                                    $velocidad = 0;
                                    $estado = 0;
                                    $objGsmOut->Device              = $puerto;
                                    $objGsmOut->MessageRecipient    = $telefono; 
                                    $objGsmOut->MessageData         = "Su numero de telefono no esta activado aun para reportar las postulaciones";  
                                    
                                        if($objGsmOut->LastError == 0){
                                            $objGsmOut->Send();
                                        }
                                }

                            break;

                            default:
                            $sql8 = "INSERT INTO nulos (telefono,mensaje) VALUES ('".$telefono."','".$mensaje."');";
                            mysql_query($sql8, $conn_registro);

                            //Respuesta rechazo tipo de cargo
                            $objGsmOut = new COM( "ActiveXperts.GsmOut" );
                            $puerto = 'COM14';
                            $velocidad = 0;
                            $estado = 0;
                            $objGsmOut->Device              = $puerto;
                            $objGsmOut->MessageRecipient    = $telefono; 
                            $objGsmOut->MessageData         = 'Debe enviar un mensaje: cargo cedula Cant. de votos. Ejem: G 12345678 30';  
                            
                                if($objGsmOut->LastError == 0){
                                    $objGsmOut->Send();
                                }
                        }
  
                        $sql20 = "INSERT INTO mensajes (telefono,mensaje) VALUES ('".$telefono."','".$mensaje."');";
                        mysql_query($sql20, $conn_registro);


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