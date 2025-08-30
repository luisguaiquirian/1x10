<?
	include './partials/header2.php';
	include './recibir_votos.php'
?>

	<div class="col-md-12">
		<h2 class="text-center"><span class="subrayado_rojo">Conteo de Votos institucional - Parlamentarias 2020</span></h2>
		
		<p id="aviso" class="alert alert-success text-center letras_chicas" style="display: none;">Registro Eliminado con Éxito&nbsp;<i class="fa fa-exclamation-circle"></i></p>

		<p id="aviso_error" class="alert alert-danger text-center letras_chicas" style="display: none;">No se puede eliminar este registro porque tiene registros asociados&nbsp;<i class="fa fa-exclamation-circle"></i></p>
		<br>
		<table data-order='[[ 3, "desc" ]]' data-page-length='100' class="table table-striped table-condensed" width="100%" id="tabla" style="font-size:12px">
			<thead>
				<tr>
					<th class="text-left"><h4>Nombre Completo</h4></th>
					<th class="text-center"><h4>Institucion</h4></th>
					
                    <th class="text-center"><h4>Nómina Cargada</h4></th>

                    <th class="text-center"><h4>Votos</h4></th>                   
				</tr>
			</thead>
			<tbody class="text-center">
				<?
                    //ini_set('max_execution_time', 1800); //300 seconds = 5 minutes
					$system->sql = "SELECT * from users where nivel = 2";
					foreach ($system->sql() as $row) 
					{	
					$system->sql = "SELECT count(*) as total from nomina where id_user = ".$row->id."";
					$total = $system->sql(); 
					$system->sql = "SELECT Count(*) AS votos FROM nomina
									INNER JOIN users ON users.id = nomina.id_user WHERE id_user = ".$row->id." and nomina.check_voto = 1";
					$totalvotos = $system->sql(); 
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

								echo '</tr>';
					}
				?>
		</table>
	<div class="modal fade" id="modal_1x10" tabindex="-1" role="dialog" aria-labelledby="edit" aria-hidden="true" data-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content form-horizontal">
            <div class="modal-header" style="background-color: darkred; color: white">
          		<span id="votantes"></span>
            </div><!-- /.modal-header -->
            <div class="modal-body">
            	<div class="row">
            	</div>
            	<table class="table table-striped table-condensed" data-page-length='5' id="tabla_1x10">
								<thead>
									<tr>
										<th class="text-center">Nombre Completo</th>
										<th class="text-center">Cédula</th>
										<th class="text-center">Teléfono</th>
									</tr>
								</thead>
								<tbody class="text-center">
									
								</tbody>
							</table>
            </div><!-- /.modal-body -->
            <div class="modal-footer">
               <button class="btn btn-default" data-dismiss="modal" class="close">cerrar&nbsp;&nbsp;<i class="fa fa-remove"></i></button>
            </div><!-- /.modal-footer -->
        </div><!-- /.modal-content -->    
    </div><!-- /.modal-dialog -->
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
					data: {action: 'eliminar', id: id},
				})
				.done(function(data){
					if(data.r)
					{
						tr.remove()
						$('#aviso').show('slow/400/fast',function(){
							setTimeout(function(){
								$("#aviso").hide('slow/400/fast')
							},1500)
							window.location.reload()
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
		$("#tabla").children('tbody').on('click','tr', function(e){
			
			$("#tabla_1x10").children('tbody').empty()

			var nomina = $(e.currentTarget).data().nomina

			$.ajax({
				url: 'operacion_presidentes.php',
				type: 'GET',
				data: {action: 'buscar_votantes', nomina: nomina},
				dataType: "JSON",
				success: function(data)
				{
					var filas = "",
							voto = "",
							empresa =""

					if(Object.keys(data).length > 0)
					{
						
						$.grep(data,function(i,e){
							empresa = '<h3 class="modal-title text-center">VOTANTES CONFIRMADOS<br />'+i.nombre_empresa+'</h3>'
							if(i.tipo_voto == 1)
							{
								voto = '<span class="badge letras_chicas" style="background-color: #078A22; color: #FFF;">Si</span>';
							}
							else
							{
								voto = '<span class="badge letras_chicas" style="background-color: darkred; color: #FFF;">No</span>';
							}

							filas+= '<tr><td>'+i.nombre_completo+'</td><td>'+i.cedula+'</td><td>'+i.telefono+'</td></tr>'
						})
						
						$("#votantes").html(empresa)
						$("#tabla_1x10 tbody").html(filas)
					}
					else
					{
						filas = '<tr><td colspan="5" class="alert-danger">No existen Votos Registrados en la Nómina</td></tr>'
					}

						$("#tabla_1x10 tbody").html(filas)

					$("#modal_1x10").modal('show')

				}	
			})
		})
	})
</script>