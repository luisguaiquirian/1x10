<?php

require_once('Connections/conn_registro.php');

    $objGsmIn       = new COM ("ActiveXperts.GsmIn");
        


    $objGsmIn->Device        = "COM10";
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
      				
              


///////NUEVO MENSAJE

$mensaje_mayuscula = strtoupper($mensaje);
if (substr($mensaje_mayuscula,0,5) == "FINAL")
{

$mystring = strtoupper($mensaje);
$findme   = 'ER ';
$pos = strpos($mystring, $findme);
$candidato = substr_count($mystring, $findme);
if ($candidato ==1) 
        {

                  
                  if ($pos > 9)
                  {
                    $pos2 = $pos-9;
                    $pos= $pos-$pos2;
                  }

        $candidato="ER";
        $centro= substr($mystring,6,$pos);
        $votantes = substr($mystring, 19,8);


                        $sql = "SELECT * from sucre_sms_gob.recibir_centros where cod_centro = '$centro'";
                        $resultado = mysql_query($sql, $conn_registro); 
                        if (mysql_num_rows($resultado)==0)
                          {
                               $sql = "INSERT INTO sucre_sms_gob.recibir_centros (tiempo,telefono,mensaje,cod_centro,er) VALUES ('$tiempo','$telefono','$mensaje','$centro','$votantes');";
                                mysql_query($sql, $conn_registro);
                          }
                          else
                          {
                                 $sql = "UPDATE sucre_sms_gob.recibir_centros SET tiempo='$tiempo',telefono='$telefono',mensaje='$mensaje',cod_centro='$centro',er='$votantes' WHERE cod_centro = '$centro' ;";
                                mysql_query($sql, $conn_registro); 
                          }

        }

        $mystring = strtoupper($mensaje);
        $findme   = 'OP ';
        $pos = strpos($mystring, $findme);
        $candidato = substr_count($mystring, $findme);
        if ($candidato ==1) 
        {

                  
                  if ($pos > 9)
                  {
                    $pos2 = $pos-9;
                    $pos= $pos-$pos2;
                  }

        $candidato="OP";
        $centro= substr($mystring,6,$pos);
        $votantes = substr($mystring, 19,8);


                        $sql = "SELECT * from sucre_sms_gob.recibir_centros where cod_centro = '$centro'";
                        $resultado = mysql_query($sql, $conn_registro);
                        if (mysql_num_rows($resultado)==0)
                          {
                               $sql = "INSERT INTO sucre_sms_gob.recibir_centros (tiempo,telefono,mensaje,cod_centro,op) VALUES ('$tiempo','$telefono','$mensaje','$centro', '$votantes');";
                                mysql_query($sql, $conn_registro);
                          }
                          else
                          {
                                $sql = "UPDATE sucre_sms_gob.recibir_centros SET tiempo='$tiempo',telefono='$telefono',mensaje='$mensaje',cod_centro='$centro',op='$votantes' WHERE cod_centro = '$centro' ;";
                                mysql_query($sql, $conn_registro); 
                          }

        }
        }
        ////
        else
        {


        ///////NUEVO MENSAJE -- DETALLE
        $mystring = strtoupper($mensaje);
        $findme   = 'ER ';
        $pos = strpos($mystring, $findme);
        $candidato = substr_count($mystring, $findme);
        if ($candidato ==1) 
        {

                  
                  if ($pos > 9)
                  {
                    $pos2 = $pos-9;
                    $pos= $pos-$pos2;
                  }

        $candidato="ER";
        $centro= substr($mystring,0,$pos);
        $votantes = substr($mystring, 13,8);


                               $sql = "INSERT INTO sucre_sms_gob.recibir_centros_detalle (tiempo,telefono,mensaje,cod_centro,er) VALUES ('$tiempo','$telefono','$mensaje','$centro','$votantes');";
                                mysql_query($sql, $conn_registro);
        }


        $mystring = strtoupper($mensaje);
        $findme   = 'OP ';
        $pos = strpos($mystring, $findme);
        $candidato = substr_count($mystring, $findme);
        if ($candidato ==1) 
        {

                  
                  if ($pos > 9)
                  {
                    $pos2 = $pos-9;
                    $pos= $pos-$pos2;
                  }

        $candidato="OP";
        $centro= substr($mystring,0,$pos);
        $votantes = substr($mystring, 13,8);


                               $sql = "INSERT INTO sucre_sms_gob.recibir_centros_detalle (tiempo,telefono,mensaje,cod_centro,op) VALUES ('$tiempo','$telefono','$mensaje','$centro', '$votantes');";
                                mysql_query($sql, $conn_registro);

        }
}

////




$mystring = $mensaje;
$findme   = ':';
$pos = strpos($mystring, $findme);
$two_dots = substr_count($mensaje, ':');


    if ($two_dots ==1) 
    {
// !== false)
        $centro= substr($mensaje,0,$pos);
        $mensaje = substr($mensaje, 1, strlen($mensaje));
        $cedulas  = substr($mensaje,$pos);
        $matriz_ced = explode(",", $cedulas);
        $cantidad = count($matriz_ced);

//echo $cantidad;strlen($mensaje);

            if ($cantidad >0)
            {
              
              for ($i=0; $i<=$cantidad-1;$i++)
              {
               

               $centro_coma = substr_count($centro, ',');
               if ($centro_coma>0)
               {
                $i=$cantidad;

                $ced= $matriz_ced[$i];
                  $tipo =  "Cedula";



                  $sql="INSERT into sucre_sms_gob.recibir_cedulas (tiempo,telefono,mensaje,centro,cedula)values('$tiempo','$telefono ','$mensaje','No Valido,'No valido')";
                  //echo $sql;echo "<br>";
                  mysql_query($sql, $conn_registro);


               }
               else
               {

                  $ced= $matriz_ced[$i];

                  $sql= "select * from sucre_sms_gob.recibir_cedulas where cedula = '$ced' ";
                      $resultado = mysql_query($sql, $conn_registro);
                      if (mysql_num_rows($resultado) ==0)
                      {
                        
                  $tipo =  "Cedula";
                  $sql="insert into sucre_sms_gob.recibir_cedulas (tiempo,telefono,mensaje,centro,cedula)values('$tiempo','$telefono ','$mensaje','$centro','$ced')";
                  //echo $sql;echo "<br>";
                  mysql_query($sql, $conn_registro);
                      }
               }
              }
            }

      }
else

{

              $mystring = $mensaje;
              $findme   = ' ';
              $pos = strpos($mystring, $findme);
              $total_mensaje = strlen($mensaje);  


              
              if ($pos == 9)
              {
                $centro= substr($mystring, 0,9); 
                if (is_numeric($centro))
                {  
                  $votantes = substr($mystring, 10,$total_mensaje-10); 
                }
                else
                {
                $tipo =  "No valido";
                $sql="insert into sucre_sms_gob.recibir (tiempo,telefono,mensaje,centro,votantes,tipo)values('$tiempo','$telefono ','$mensaje','$centro','0','$tipo')";
                mysql_query($sql, $conn_registro); 
                exit;
                }
              
              }
                              

              
              if (is_numeric($votantes)) 
              {
              $sql="insert into sucre_sms_gob.recibir (tiempo,telefono,mensaje,centro,votantes,tipo)values('$tiempo','$telefono ','$mensaje','$centro',$votantes,'CV')";
              mysql_query($sql, $conn_registro);
              }


//////////////////////////////////////////////////////STATUS DE CENTROS DE VOTACIÓN

              $status= $votantes; 
              $status=strtoupper($status);

              if (trim($status) == "GUARIMBA") 
              {
              $sql="insert into sucre_sms_gob.recibir_status (tiempo,telefono,mensaje,centro,status)values('$tiempo','$telefono ','$mensaje','$centro','$status')";
              mysql_query($sql, $conn_registro);
              }

              if (trim($status) == "ABIERTO") 
              {
              $sql="insert into sucre_sms_gob.recibir_status (tiempo,telefono,mensaje,centro,status)values('$tiempo','$telefono ','$mensaje','$centro','$status')";
              mysql_query($sql, $conn_registro);
              }

              if (trim($status) == "CERRADO") 
              {
              $sql="insert into sucre_sms_gob.recibir_status (tiempo,telefono,mensaje,centro,status)values('$tiempo','$telefono ','$mensaje','$centro','$status')";
              mysql_query($sql, $conn_registro);
              }

              if (trim($status) == "FULL") 
              {
              $sql="insert into sucre_sms_gob.recibir_status (tiempo,telefono,mensaje,centro,status)values('$tiempo','$telefono ','$mensaje','$centro','$status')";
              mysql_query($sql, $conn_registro);
              }
              
              if (trim($status) == "COLA") 
              {
              $sql="insert into sucre_sms_gob.recibir_status (tiempo,telefono,mensaje,centro,status)values('$tiempo','$telefono ','$mensaje','$centro','$status')";
              mysql_query($sql, $conn_registro);
              }

              if (trim($status) == "VACIO") 
              {
              $sql="insert into sucre_sms_gob.recibir_status (tiempo,telefono,mensaje,centro,status)values('$tiempo','$telefono ','$mensaje','$centro','$status')";
              mysql_query($sql, $conn_registro);
              }

              if (trim($status) == "FINALIZADO") 
              {
              $sql="insert into sucre_sms_gob.recibir_status (tiempo,telefono,mensaje,centro,status)values('$tiempo','$telefono ','$mensaje','$centro','$status')";
              mysql_query($sql, $conn_registro);
              }


if ($status != "GUARIMBA" and $status != "ABIERTO" and $status != "CERRADO" and $status != "VACIO" and $status != "FULL"  and $status != "COLA" and $status != "FINALIZADO"    )
{
  $sql="insert into recibir_status (tiempo,telefono,mensaje,centro,status)values('$tiempo','$telefono ','$mensaje','$centro','No Valido')";
    mysql_query($sql, $conn_registro);
}


}

            
					
      				$objGsmIn->GetNextMessage;
             				
					}
 

	    }
		}//cOLOCAR UN CIERRE DE IF AL TERMINAR
      	else
		{
        $result = $objGsmIn->GetErrorDescription($objGsmIn->LastError);
		echo "$result";echo "<br>";
  	}

mysql_close();

   
?>