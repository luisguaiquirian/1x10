<?
	include './partials/header.php';
	$system->table = 'nomina';
	$system->where = 'id_user = '.$_SESSION['user_id'];
	$nomina = $system->count();
?>
    <div class="col-md-12">
		<h2 class="text-center"><span class="subrayado_rojo">Censo 1 x 10</span></h2>
        <br>
        </div>
<div class="col-md-12">
	<table class="table table-striped table-condensed" id="tabla">
			<thead>
				<tr>
					<th class="text-center">Nombre Completo</th>
					<th class="text-center">Cédula</th>
					<th class="text-center">Teléfono</th>
					<th class="text-center">Cargo</th>
					<th class="text-center">1x10</th>
					<th class="text-center">Imprimir</th>
				</tr>
			</thead>
			<tbody class="text-center">
				<?
					$system->sql = "SELECT *, (SELECT count(*) from 1x10 where nomina_id = nomina.id) as votantes from nomina where id_user = $_SESSION[user_id]";
					foreach ($system->sql() as $row) 
					{

						$votantes = '<a href="1x10_vista.php?id='.$row->id.'" class="btn btn-danger btn-sm">'.$row->votantes.'&nbsp;&nbsp;<i class="fa fa-user"></i></a>';

						$imprimir = '<a href="1x10_reporte.php?id='.$row->id.'" class="btn btn-success btn-sm" target="_blank"><i class="fa fa-print"></i></a>';

						echo '<tr>
								<td>'.$row->nombre_completo.'</td>
								<td>'.$row->cedula.'</td>
								<td>'.$row->telefono.'</td>
								<td>'.$row->cargo.'</td>
								<td>'.$votantes.'</td>
								<td>'.$imprimir.'</td>
							</tr>';
					}
				?>
			</tbody>
		</table>
      </div>
<?php include './partials/modal_nomina_real.php' ?>
        
<?
	include './partials/footer.php';
?>
<script>
	$(function(){
		
		$("#tabla").dataTable({
			language: {url : './assets/json/esp.json'}
		})

      $("#actualizar").click(function(){
        var grupo = $("#nominareal").val()
        if(grupo == "")  
        {
          alert("Debe indicar la cantidad de trabajadores de la nómina a su cargo");
          $("#nominareal").focus();
          return false;
        }
      });
		$("#form_registro2").submit(function(x){
			
			x.preventDefault()

			$.ajax({
				url: $(this).attr('action'),
				type: 'POST',
				data: $(this).serialize(),
				dataType: 'JSON',
				success: function(data)
				{
					if(data.r)
					{
						$("#div_escondido_s").show('slow/400/fast', function(){
							$("#form_registro2")[0].reset()
							
							setTimeout(function(){
							$("#div_escondido_s").hide('fast')
								},1500)
							setTimeout(function(){	
				            $("#act_tnomina").modal('hide');
							},1500)
							window.location.reload('panel-body')
						})
					}
					else
					{
						$("#div_escondido1s").show('slow/400/fast/',function(){
							setTimeout(function(){
								$("#div_escondido1s").hide('fast')
							},1500)
						})
					}

				}
			})
		})
	})
</script>