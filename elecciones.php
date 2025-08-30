<?
	include './partials/header.php';
	//include './recibir_votos_p.php'
?>

<div class="col-md-10">
		<h2 class="text-center"><span class="subrayado_rojo">Registro de Administradores de Instituciones</span></h2>
		<br>
		<table class="table table-striped table-condensed" width="100%" id="tabla" style="font-size:12px">
			<thead>
				<tr>
					<th class="text-left"><h4>Nombre Completo</h4></th>
					<th class="text-center"><h4>Institucion</h4></th>
                    <th class="text-center"><h4>Nómina Cargada</h4></th>
                    <th class="text-center"><h4>Votos</h4></th>                   
                    <th class="text-center"><h4>Participación</h4></th>                   
				</tr>
			</thead>
			<tbody class="text-center">
				<?
					$system->sql = "SELECT * from users where nivel = 2";
					foreach ($system->sql() as $row) 
					{	
					$system->sql = "SELECT count(*) as total from nomina where id_user = ".$row->id."";
					$total = $system->sql(); 
					$system->sql = "SELECT Count(*) AS votos FROM nomina
									INNER JOIN users ON users.id = nomina.id_user WHERE id_user = '.$row->id.' and nomina.check_voto = '1'";
					$totalvotos = $system->sql(); 
                        
                    $cal = ((float)$totalvotos[0]->votos * 100) / $total[0]->total;    

                    $porc_parti =  number_format(round($cal,2),2,",","."); 
                        
						echo '<tr data-nomina="'.$row->id.'">
								<td align="left">'.$row->nombre_completo.'</td>
								<td><span class="badge letras_chicas" style="background-color: #337ab7;">'.substr($row->nombre_empresa, 0, 80).'</span></td>';						

 											
								
								if ($total[0]->total > 0)
								{
									
								echo '<td><span class="badge letras_chicas" style="background-color: DARKGREEN;">'.$total[0]->total.'</span></td>';
								}
								if ($total[0]->total == 0)
								{
								echo '<td><span class="badge letras_chicas" style="background-color: DARKRED;">'.$total[0]->total.'</span></td>';
								}
								
								if ($totalvotos[0]->votos > 0){
								echo '<td><span class="badge letras_chicas" style="background-color: DARKGREEN;">'.$totalvotos[0]->votos.'</span></td>';
								
								}
									else
									{
										echo '<td><span class="badge letras_chicas" style="background-color: DARKRED;">0</span></td>';
									}		
                                echo '<td><span class="badge letras_chicas" style="background-color: DARKORANGE;">'.$porc_parti.' %</span></td></tr>';
					}
				?>
				</tbody>
		</table>
	</div>
<?
	include './partials/footer.php';
?>
<script>
	$(function(){
		
		$("#tabla").dataTable({
 
 			language: {url : './assets/json/esp.json'

			}
		})
        
	
			})

</script>