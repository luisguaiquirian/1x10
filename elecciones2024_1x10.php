<?
	include './partials/header2.php';
 
?>

<div class="col-md-12">
		<h2 class="text-center"><span class="subrayado_rojo">Participacion Institucional 2024 - Voto detallado</span></h2>
		<br>
		<table class="table table-striped table-condensed" data-order='[[ 3, "desc" ]]' data-page-length='10' width="100%" id="tabla" style="font-size:12px">
        <thead>
				<tr>
					<th class="text-left"><h4>Nombre Completo</h4></th>
					<th class="text-center"><h4>Cédula</h4></th>
					<th class="text-center"><h4>Responsable</h4></th>
                    <th class="text-center"><h4>Institución</h4></th>                   
				</tr>
			</thead>
			<tbody class="text-center">
				<?
                    //ini_set('max_execution_time', 50); //300 seconds = 5 minutes
					$system->sql = "SELECT
                                    1x10.nombre_completo,
                                    1x10.cedula,
                                    nomina.nombre_completo AS responsable,
                                    users.nombre_empresa
                                    FROM
                                    users
                                    INNER JOIN nomina ON users.id = nomina.id_user
                                    INNER JOIN 1x10 ON nomina.id = 1x10.nomina_id
                                    WHERE
                                    1x10.check_voto = '1'";
					foreach ($system->sql() as $row) 
					{
                            echo '<tr>
                                    <td align="left">'.$row->nombre_completo.'</td>
                                    <td><span class="badge letras_chicas" style="background-color: #337ab7;">'.$row->cedula.'</span></td>						
                                    <td><span class="badge letras_chicas" style="background-color: #337ab7;">'.$row->responsable.'</span></td>					
                                    <td><span class="badge letras_chicas" style="background-color: #337ab7;">'.$row->nombre_empresa.'</span></td></tr>';						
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