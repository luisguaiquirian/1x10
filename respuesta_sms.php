				<?	
                                            $objGsmOut = new COM( "ActiveXperts.GsmOut" );
                                            $puerto = 'COM9';
                                            $velocidad = 0;
                                            $estado = 0;

                                            $objGsmOut->Device              = $puerto;
                                            $objGsmOut->MessageRecipient    = '$telefono'; 
                                            $objGsmOut->MessageData         = "Activación Exitosa";  
                                            
                                            if($objGsmOut->LastError == 0){
                                                $objGsmOut->Send();
                                            }
                                            
                                            ?>