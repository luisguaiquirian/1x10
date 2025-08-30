<?
	include './partials/header.php';
	$dia = date("Y/m/d");
	$system->table = 'nomina';
	$system->where = 'id_user = '.$_SESSION['user_id'];
	$nomina = $system->count();		
    
    $system->table = 'nomina';
	$system->where = 'check_voto = 1 AND id_user = '.$_SESSION['user_id'];
	$tvn1 = $system->count();

	$system->table = 'users';
	$system->sql = "SELECT nominareal FROM users WHERE id = $_SESSION[user_id]";
	$declarada = $system->sql();	
    
    $system->table = 'nomina';
	$system->sql = "SELECT check_voto FROM nomina WHERE id_user = $_SESSION[user_id]";
	$check = $system->sql();


	$system->sql = "SELECT count(*) as trabajadores from 1x10 
										INNER JOIN nomina ON nomina.id = 1x10.nomina_id
										where nomina.id_user = $_SESSION[user_id];
										";
	$datos = $system->sql();

	$system->sql = "SELECT count(*) as trabajadores1x10 from 1x10 
										INNER JOIN nomina ON nomina.id = 1x10.nomina_id
										where nomina.id_user = $_SESSION[user_id] AND 1x10.check_voto = '1'
										";
	$tvn2 = $system->sql();

	$tvn = $tvn1 + $tvn2[0]->trabajadores1x10;

	$system->sql = "SELECT COUNT(nomina.id) as nomina
									 from nomina 
									WHERE nomina.tipo_voto = 1 and nomina.id_user = $_SESSION[user_id]";

	$votos_favor_nomina = $system->sql(); 

	 $system->sql = "SELECT COUNT(*) as trabajadores
									from 1x10 
									INNER JOIN nomina ON nomina.id = 1x10.nomina_id
									WHERE 1x10.tipo_voto = 1 and nomina.id_user = $_SESSION[user_id]";

	$votos_1x10_nomina_favor = $system->sql();

	$system->sql = "SELECT COUNT(nomina.id) as nomina
								 from nomina 
								WHERE nomina.tipo_voto = 0 and nomina.id_user = $_SESSION[user_id]";

	$votos_contra_nomina = $system->sql(); 

 	$system->sql = "SELECT COUNT(*) as trabajadores
								from 1x10 
								INNER JOIN nomina ON nomina.id = 1x10.nomina_id
								WHERE 1x10.tipo_voto = 0 and nomina.id_user = $_SESSION[user_id]";

	$votos_1x10_nomina_contra = $system->sql(); 

?>
    <link rel="stylesheet" type="text/css" href="./assets/css/personal.css">
	<link rel="stylesheet" href="./assets/css/select2.css">

	<div class="col-md-2">
	<br><br>
		<div class="col-md-12">
			<div class="panel panel-warning">
				<div class="panel-heading">
					<h5>Estadísticas del Sistema</h5>
				</div>
				<div class="panel-body">
					<ul class="list-group">
						<a href="#" class="list-group-item"><strong>Nomina:</strong> <span class="badge" style="background-color: orange;"><?= $nomina; ?></span></a>
					<a href="#" class="list-group-item"><strong>Declarada:</strong> <span class="badge" style="background-color: orange;"><?= $declarada[0]->nominareal; ?></span></a>
					  <a href="#" class="list-group-item"><strong>1 x10:</strong> <span class="badge" style="background-color: orange;"><?= $datos[0]->trabajadores; ?></span></a>
					  <a href="#" class="list-group-item"><strong>Votos <i class="fa fa-plus"></i></strong> : <span class="badge" style="background-color: orange;"><?= $votos_favor_nomina[0]->nomina + $votos_1x10_nomina_favor[0]->trabajadores; ?></span></a>
					  <a href="#" class="list-group-item"><strong>Votos -</strong> : <span class="badge" style="background-color: orange;"><?= $votos_contra_nomina[0]->nomina + $votos_1x10_nomina_contra[0]->trabajadores; ?></span></a>
                    <a href="#" class="list-group-item"><strong>Chequeados</strong> : <span class="badge" style="background-color: orange;"><?= $tvn ?></span></a>
                            
					</ul>
				</div>
			</div>
		</div>
	</div>
	<div class="col-md-10">
		<h2 class="text-center"><span class="subrayado_rojo">Registro de Nómina de la Institución&nbsp;&nbsp;<?= $_SESSION['empresa']; ?></span></h2>
		<p id="aviso" class="alert alert-success text-center letras_chicas" style="display: none;">Registro Eliminado con Éxito&nbsp;<i class="fa fa-exclamation-circle"></i></p>

		<p id="aviso_error" class="alert alert-danger text-center letras_chicas" style="display: none;">No se puede eliminar este registro porque tiene registros asociados&nbsp;<i class="fa fa-exclamation-circle"></i></p>
		<br>
		<table data-order='[[ 4, "desc" ]]' data-page-length='10' class="table table-striped table-condensed" id="tabla">
			<thead>
				<tr>
					<th class="text-center">Nombre Completo</th>
					<th class="text-center">Cédula</th>
					<th class="text-center">Teléfono</th>
					<th class="text-center">Voto Favor</th>
					<? 
					if($dia == '2024/12/15'){
					echo '<th class="text-center">¿Votó?</th>';
					}
					?>
                    
					<th class="text-center">Acciones</th>
				</tr>
			</thead>
			<tbody class="text-center">
				<?
					$system->sql = "SELECT * from nomina where id_user = $_SESSION[user_id]";
					foreach ($system->sql() as $row) 
					{
						$voto = "";
                
						if($row->tipo_voto == 1)
						{
							$voto = '<span class="badge letras_chicas" style="background-color: #078A22; color: #FFF;">Si</span>';
						} 
						else
						{
							$voto = '<span class="badge letras_chicas" style="background-color: darkred; color: #FFF;">No</span>';
						}
                        $voto2 = "";
                        if($row->check_voto == 1)
						{
							$voto2 = '<span class="badge letras_chicas" style="background-color: #078A22; color: #FFF;">Si</span>';
						} 
						else
						{
							$voto2 = '<button class="btn btn-warning btn-sm votar" data-votar="'.$row->id.'">Votar <i class="fa fa-check"></i>';
						}

						$botones = '<a href="ver_nomina.php?id='.$row->id.'" class="btn btn-primary btn-sm"><i class="fa fa-search"></i></a>
												<button class="btn btn-danger btn-sm eliminar" data-eliminar="'.$row->id.'"><i class="fa fa-trash"></i></button>';

						echo '<tr>
								<td>'.$row->nombre_completo.'</td>
								<td>'.$row->cedula.'</td>
								<td>'.$row->telefono.'</td>
								<td>'.$voto.'</td>';
								if($dia == '2024/12/15'){
							echo '<th class="text-center">'.$voto2.'</th>';
					}
						echo'<td>'.$botones.'</td>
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
<?
$system->sql = "SELECT * FROM users WHERE id = $_SESSION[user_id]";

	$nominareal = $system->sql();
	
	if ($nominareal[0]->nominareal == 0 or $nominareal[0]->nominareal < $nomina){


	echo'<script>

$(document).ready(function() {
    
	$("#act_tnomina").modal("show")
	
});

</script>';
		
	}


?>
<script>
    $(document).ready(function() {
        $(".votar").click(function(e) {
            //e.preventDefault(); // Evita que el formulario se envíe normalmente
			var id = $(this).data().votar
            // Realiza la solicitud AJAX
            $.ajax({
                url: "operacion_nomina.php", // Ruta al archivo de procesamiento
                type: "POST",
                data: { action: "votar", id: id}, // Datos adicionales si los necesitas
                success: function(response) {
					window.location.reload()
                    // Maneja la respuesta del servidor (puede ser un mensaje o datos)
                    console.log("Respuesta del servidor:", response);
					
                },
                error: function(xhr, status, error) {
                    console.error("Error en la solicitud AJAX:", error);
                }
            });
        });
    });
</script>
<script>
	$(function(){
		
		$("#tabla").dataTable({
			language: {url : './assets/json/esp.json'}
		})

		$	(".eliminar").click(function(){
			var id = $(this).data().eliminar,
					tr = $(this).parent().parent(),
					agree = confirm('¿Esta seguro que desea eliminar este registro?')

			if(agree)
			{
				$.ajax({
					url: 'operacion_nomina.php',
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
								window.location.reload()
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

      $("#actualizar").click(function(){
        var grupo = $("#nominareal").val()
        if(grupo == "")  
        {
          alert("Debe indicar la cantidad de trabajadores de la nómina a su cargo");
          $("#nominareal").focus();
          return false;
        }
      });
$('#act_tnomina').on('shown.bs.modal', function() {
  $('#nominareal').focus();
})
function soloNumeros(e){
	var key = window.Event ? e.which : e.keyCode
	return (key >= 48 && key <= 57)
}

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

</script>
