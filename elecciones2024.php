<?
	include './partials/header2.php';
 					$system->sql = "SELECT SUM(ELECTORES) as electores from priorizados";
					$tot_elect = $system->sql();

					$system->sql = "SELECT Count(cedula) AS votos FROM votantes";
					$totalvotos = $system->sql(); 
  
					$system->sql = "SELECT Count(*) AS votos_ins FROM nomina WHERE check_voto = 1";
					$totalvotos_insti = $system->sql(); 

					
					$tvi = $totalvotos_insti[0]->votos_ins;	                    
                    $calc = ($totalvotos[0]->votos * 100) / $tot_elect[0]->electores;                  
                    $porc_part =  number_format(round($calc,2),2,",",".");
   
    
?>

<div class="col-md-12">
		<h2 class="text-center"><span class="subrayado_rojo">Participacion Institucional 2024</span></h2>
		<br>
		<table class="table table-striped table-condensed" data-order='[[ 3, "desc" ]]' data-page-length='10' width="100%" id="tabla" style="font-size:12px">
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
                    //ini_set('max_execution_time', 50); //300 seconds = 5 minutes
					$system->sql = "SELECT *,
									(SELECT municipio from municipios where id_estado = 17 and id_municipio = users.id_municipio) as municipio,
									(SELECT parroquia from parroquias where id_estado = 17 and id_municipio = users.id_municipio and id_parroquia = users.id_parroquia) as parroquia
									from users where nivel = 2";
					foreach ($system->sql() as $row) 
					{

                        $system->sql = "SELECT count(*) as total from nomina where id_user = ".$row->id."";
                        $total = $system->sql();

                        $system->sql = "SELECT Count(*) AS votos FROM nomina
                        INNER JOIN users ON users.id = nomina.id_user WHERE id_user = '.$row->id.' and nomina.check_voto = '1'";
                        $totalvotos = $system->sql();

                        if($totalvotos[0]->votos > 0){
                        $cal = $totalvotos[0]->votos * 100 / $total[0]->total;
                        $porc_parti =  number_format(round($cal,2),2,",","."); 
                        }else{
                            $porc_parti = 0.00;
                        }
                        
                            
                            echo '<tr>
                                    <td align="left">'.$row->nombre_completo.'</td>
                                    <td><span class="badge letras_chicas" style="background-color: #337ab7;">'.$row->nombre_empresa.'</span></td>';						
                                    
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
                                    if($porc_parti < 0){
                                        echo '<td><span class="badge letras_chicas" style="background-color: DARKORANGE;">0,00 %</span></td></tr>'; 
                                    } else{
                                        echo '<td><span class="badge letras_chicas" style="background-color: DARKORANGE;">'.$porc_parti.' %</span></td></tr>'; 
                                    }
                                               					
							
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
 
 			language: {url : './assets/json/esp.json'}
			
		})

		$(".eliminar").click(function(){
			var id = $(this).data().eliminar,
					tr = $(this).parent().parent(),
					agree = confirm('¿Esta seguro que desea eliminar este registro?')

			if(agree)
			{
				$.ajax({
					url: 'operacion_presidentes.php',
					type: 'POST',
					dataType: 'JSON',
					data: {action: 'eliminar_num', id: id},
				})
				.done(function(data){
					if(data.r)
					{
						tr.remove()
						$('#aviso').show('slow/400/fast',function(){
							setTimeout(function(){
								$("#aviso").hide('slow/400/fast')
							},1500)
						})	
					}
					else
					{
						$('#aviso_error').show('slow/400/fast',function(){
							setTimeout(function(){
								$("#aviso_error").hide('slow/400/fast')
							},1500)
						})		
					}					
				})
			}	
		})
	})
</script>