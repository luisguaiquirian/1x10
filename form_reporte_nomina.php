<?
	include './partials/header.php';
	
	$usuario = null;
	$parroquias = null;
	$centros = null;
	$sectores = null;
	$urbanismos = null;
	if(isset($_GET['modificar']))
	{
		$system->table = 'users';
		
		$usuario = $system->find_plus($_GET['modificar']);


		$system->sql = "SELECT id_parroquia, parroquia from parroquias where id_municipio = $usuario->id_municipio and id_estado = 17";
		
		$parroquias = $system->sql();

		$system->sql = "SELECT CODIGO, NOMBRE from tabla_mesa_2018";

		$centros = $system->sql();
		
		$system->sql = "SELECT * FROM sectores WHERE id_municipio2 = $usuario->id_municipio and id_parroquia2 = $usuario->id_parroquia";
		
		$sectores = $system->sql();
		
		$system->sql = "SELECT * FROM urbanismos WHERE id_municipio3 = $usuario->id_municipio and id_parroquia3 = $usuario->id_parroquia and $usuario->sector_barrio = sector_barrio2";
		
		$urbanismos = $system->sql();


	}
?>
	<!-- Link aqui para no embasurar el header -->

	<link rel="stylesheet" href="./assets/css/select2.css">
    <link rel="stylesheet" type="text/css" href="./assets/css/personal.css">

	<!-- ==================================================== -->
<!--<style>
        input, select {text-transform: uppercase;}
    </style>-->	
	<h2 class="text-center">Nómina Por Centro de Votación<h2>
    <br /><br />
	<div class="container">
		<form action="reportencv.php" class="form-horizontal" id="form_registro" method="get" target="_blank" enctype="multipart/form-data">
			<div class="form-group">
				<label for="" class="control-label col-md-2 letras_medianas">Municipio</label>
				<div class="col-md-4">
					<select name="id_municipio" id="id_municipio" class="form-control">
						<option value=""></option>
						<?
							$system->sql = "SELECT id_municipio, municipio from municipios where id_estado = 17";
							foreach ($system->sql() as $rs) 
							{

								if($usuario->id_municipio == $rs->id_municipio)
								{

									echo '<option value="'.$rs->id_municipio.'" selected>'.$rs->municipio.'</option>';	
								}
								else
								{
									echo '<option value="'.$rs->id_municipio.'">'.$rs->municipio.'</option>';	
								}

							}
						?>
					</select>
				</div> 
				<label for="" class="control-label col-md-2 letras_medianas">Parroquia</label>
				<div class="col-md-4">
					<select name="id_parroquia" id="id_parroquia" class="form-control">
						<option value=""></option>
						<?
							if($parroquias)
							{
								foreach ($parroquias as $rs) 
								{
									if($usuario->id_parroquia == $rs->id_parroquia)
									{
										echo '<option value="'.$rs->id_parroquia.'" selected>'.$rs->parroquia.'</option>';	
									}
									else
									{
										echo '<option value="'.$rs->id_parroquia.'">'.$rs->parroquia.'</option>';		
									}
								}
							}
						?>
					</select>
				</div> 
			</div>
            <div class="form-group">
  				<label for="ctro_votacion" class="control-label col-md-2 letras_medianas">Centro de Votación</label>
				<div class="col-md-4">
					<select name="ctro_votacion" id="ctro_votacion" class="form-control">
                    	<option value=""></option>
						<?
							$system->sql = "SELECT CODIGO, NOMBRE from tabla_mesa_2018";
						
								foreach ($system->sql() as $rs) 
								{
									if($usuario->ctro_votacion == $rs->CODIGO)
									{
										echo '<option value="'.$rs->CODIGO.'" selected>'.$rs->NOMBRE.'</option>';	
									}
									else
									{
										echo '<option value="'.$rs->CODIGO.'">'.$rs->NOMBRE.'</option>';	
									}
								}
						?>
					</select>
                    </div>
  <label class="col-md-2 control-label letras_medianas" for="radios">Tipo de Voto</label>
  <div class="col-md-4"> 
    <label class="radio-inline letras_medianas" for="radios-0">
      <input type="radio" name="tipo_voto" id="radios-1" value="1" checked="checked">
      A favor
    </label> 
    <label class="radio-inline letras_medianas" for="radios-1">
      <input type="radio" name="tipo_voto" id="radios-0" value="0">
      En contra
    </label>
  </div>				</div> 
            </div>
            <br /><br />
			<div class="form-group">
				<div class="col-md-3 col-md-offset-5">
					<button type="submit" id="button_enviar" class="btn btn-primary btn-block">Buscar&nbsp;&nbsp;<i class="fa fa-search"></i></button>
				</div>
				<div class="col-md-3 col-md-offset-2"></div>
			</div>
		</form>
	</div>
<?
	include './partials/footer.php';
?>
<script src="./assets/js/select2.js"></script>

<script>
	$(function(){

		$("#ctro_votacion").select2();

		$("#id_municipio").change(function(event) {
			
			$("#id_parroquia").empty()
			$("#ctro_votacion").length = 0;
			var municipio = $(this).val()

			$.getJSON('operacion_presidentes.php',{action: 'buscar_parroquia', mun: municipio}, function(data){
				var filas = '<option></option>'

				$.grep(data, function(i,e){
					filas += '<option value="'+i.id_parroquia+'">'+i.parroquia+'</option>'
				})

				$("#id_parroquia").html(filas)
			})
		});

	})
		$("#id_municipio").change(function(event) {
			
			var parroquia = $(this).val(),
				municipio = $("#id_municipio").val(),
				datos = {
					action : 'buscar_ctro_votacion',
					parr: parroquia,
					mun : municipio
				}

			$.getJSON('operacion_presidentes.php',datos, function(data){
				var filas = '<option></option>'

				$.grep(data, function(i,e){
					filas += '<option value="'+i.CODIGO+'">'+i.NOMBRE+'</option>'
				})

				$("#ctro_votacion").html(filas)
			})
		})
	
    </script>
	