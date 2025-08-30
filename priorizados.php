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
<div class="col-md-2">
	
  <div id=contadores>

    <div class="col-md-12 well" style="margin-top: 2px;padding-bottom: 2px;margin-bottom: 2px;">
      <div class="col-md-5"><h5 style="vertical-align:  middle;" >Votantes Totales</h5></div>
      <div class="col-md-4"><span style="font-family: impact;font-size: 30px"><?php echo  $tot_elect[0]->electores; ?></span></div>
    </div>
    <div class="col-md-12 well" style="padding-bottom: 5px;margin-bottom: 5px;">
      <div class="col-md-6"><h5 style="vertical-align: middle;" >Votantes Actuales</h5></div>
      <div class="col-md-6"><span style="font-family: impact;font-size: 30px"><?php echo $totalvotos[0]->votos;//$totint; ?></span></div>
    </div>
    <div class="col-md-12 well" style="padding-bottom: 5px;margin-bottom: 5px;">
      <div class="col-md-7"><h5 style="vertical-align: middle;" >Porcentaje de Participación</h5></div>
      <div class="col-md-5"><span style="font-family: impact;font-size: 23px"><?php echo $porc_part. "%" ?></span></div>
    </div>
    <div class="col-md-12 well" style="padding-bottom: 5px;margin-bottom: 5px;">
      <div class="col-md-7"><h5 style="vertical-align: middle;" >Participación institucional</h5></div>
      <div class="col-md-5"><span style="font-family: impact;font-size: 23px"><?php echo $totalvotos_insti[0]->votos_ins; ?></span></div>
    </div>
 <!--   <div class="col-md-12 well" style="padding-bottom: 5px;margin-bottom: 5px;">
      <div class="col-md-8" id="time"><h5 style="vertical-align: middle;font-family: impact;font-size: 23px" >&nbsp;</h5>

      </div>
      
    </div>

    <div class="col-md-12 well" style="padding-bottom: 5px;margin-bottom: 5px;">
      <div class="col-md-8"><h5 style="vertical-align: middle;" >Oposición %</h5>
<span style="font-family: impact;font-size: 20px"><?php echo $op_porc ?> %</span>

      </div>

      
    </div> -->


  </div>
</div>
	<div class="col-md-10">
		<h2 class="text-center"><span class="subrayado_rojo">Centros Priorizados</span></h2>
		
		<p id="aviso" class="alert alert-success text-center letras_chicas" style="display: none;">Registro Eliminado con Éxito&nbsp;<i class="fa fa-exclamation-circle"></i></p>

		<p id="aviso_error" class="alert alert-danger text-center letras_chicas" style="display: none;">No se puede eliminar este registro porque tiene registros asociados&nbsp;<i class="fa fa-exclamation-circle"></i></p>
		<br>
		<table class="table table-striped table-condensed" data-order='[[ 6, "desc" ]]' data-page-length='100' width="100%" id="tabla" style="font-size:12px">
			<thead>
				<tr>
					<th class="text-center">Municipio</th>
					<th class="text-center">Parroqui</th>
                    <th class="text-center">Código</th>				
                    <th class="text-center">Nombre</th>				
                    <th class="text-center">Electores</th>				
                    <th class="text-center">Meta</th>				
                    <th class="text-center">Votos</th>				
                    <th class="text-center">Participación</th>				
                    </tr>
			</thead>
			<tbody class="text-center">
				<?
					$system->sql = "SELECT *,
COUNT(*) as votos
FROM
votantes
INNER JOIN tabla_mesa_2018 ON votantes.cod_cv = tabla_mesa_2018.CODIGO
GROUP BY
votantes.cod_cv";
					foreach ($system->sql() as $row) 
					{

                    $cal = ($row->votos * 100) / $row->META;                  
                    $porc_parti =  number_format(round($cal,2),2,",",".");                        
                        
$botones = '<a href="registrar_telefonos.php?modificar='.$row->id.'" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></a>&nbsp;<button class="btn btn-danger btn-sm eliminar" data-eliminar="'.$row->id.'"><i class="fa fa-trash"></i></button>';					
						echo '<tr>
								<td>'.$row->MUNICIPIO.'</td>
								<td>'.$row->PARROQUIA.'</td>
								<td>'.$row->CODIGO.'</td>
								<td>'.$row->NOMBRE.'</td>
								<td>'.$row->ELECTORES.'</td>
								<td>'.$row->META.'</td>
								<td>'.$row->votos.'</td>
								<td>'.$porc_parti."%".'</td>
                                </tr>';					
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