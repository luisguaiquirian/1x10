<?php
//var_dump($_POST);
include 'fpdf/fpdf.php';
include 'class/system.php';
$mun = $_GET['id_municipio'];
$par = $_GET['id_parroquia'];
$grupo = "";
$txt1 = "";
if (!isset($_SESSION)) {
  session_start();
}
class PDF extends FPDF

{

// Cabecera de página
function Header()
{
	
	$system = new System;
	$db = new Conexion();

	$mun = $_GET['id_municipio'];
	$par = $_GET['id_parroquia'];

	$system->sql = "SELECT nombre_centro FROM centro_votaciones WHERE ctro_prop = ".$_GET['ctro_votacion']."";	
	$cv = $system->sql();

	$system->table = 'users';
	$system->where = 'nivel = 2';
	$presidentes = $system->count();

	$system->table = 'nomina';
	$nomina = $system->count();

	$system->table = '1x10';
	$trabajdores = $system->count();

	$system->sql = "SELECT municipio FROM municipios WHERE id_municipio = ".$mun." AND id_estado = 17";
	$municipio = $system->sql();

	$system->sql = "SELECT parroquia FROM parroquias WHERE id_municipio = ".$mun." AND id_parroquia = ".$par." AND id_estado = 17";
	$parroquia = $system->sql();
	
	$system->sql = "SELECT COUNT(nomina.id) as nomina
									 from nomina 
									WHERE nomina.tipo_voto = 1";

	$votos_favor_nomina = $system->sql(); 
	
	 $system->sql = "SELECT COUNT(*) as trabajadores
									from 1x10 
									WHERE tipo_voto = 1";

	$votos_1x10_nomina_favor = $system->sql();

	$system->sql = "SELECT COUNT(nomina.id) as nomina
								 from nomina 
								WHERE nomina.tipo_voto = 0";

	$votos_contra_nomina = $system->sql(); 

 	$system->sql = "SELECT COUNT(*) as trabajadores
								from 1x10 
								WHERE tipo_voto = 0";

	$votos_1x10_nomina_contra = $system->sql();
	
	$votosf = $votos_favor_nomina[0]->nomina + $votos_1x10_nomina_favor[0]->trabajadores;
	
	$votosc = $votos_contra_nomina[0]->nomina + $votos_1x10_nomina_contra[0]->trabajadores;
    // Logo
    $this->Image('imagenes/banner-p.jpg' , 10 ,8, 275 , 25,'jpg');
	$dias = array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sábado");
	$meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
	$fecha = $dias[date('w',strtotime("- 6 hour"))]." ".date('d',strtotime("- 6 hour"))." de ".$meses[date('n')-1]. " del ".date('Y');
	$this->SetFont('Arial', '', 10);
	$this->Cell(18, 10, '', 0);
	$this->SetFont('Arial', '', 9);
	$this->Ln(11);
	$this->Ln(11);
	$this->Cell(270, 10, $fecha, 0, 0, 'R', 0);
	$this->Ln(8);
	$this->SetFont('Arial', '', 18);
	$this->Cell(270, 10, "NOMINA POR CENTRO DE VOTACION",0, 0, 'C', 0);
	$this->Ln(8);
	$this->SetFont('Arial', '', 12);
if(!empty($_GET['id_municipio']))
{		
	$this->Cell(110, 10, "MUNICIPIO: ".$municipio[0]->municipio,0, 0, 'L', 0);
}
if(!empty($_GET['id_parroquia']))
{		
	$this->Cell(110, 10, "PARROQUIA: ".$parroquia[0]->parroquia,0, 0, 'L', 0);	
}
if(empty($_GET['id_municipio']) and empty($_GET['id_parroquia']))
{		
$this->Cell(270, 10, $cv[0]->nombre_centro,0, 0, C, 0);	
}

/*	$this->Cell(40, 10, "1X10: " .$trabajdores,0, 0, L, 0);	
	$this->Cell(60, 10, "VOTOS A FAVOR: " .$votosf,0, 0, L, 0);	
	$this->Cell(40, 10, "VOTOS EN CONTRA: " .$votosc,0, 0, L, 0);	
*/	$this->SetFont('Arial', 'I', 8);
	$this->Ln(5);
	$txt20 = utf8_decode("CÉDULA");
	$txt2 = utf8_decode("TELÉFONO");
	$txt4 = utf8_decode("DIRECCIÓN");
	$txt3 = utf8_decode("INSTITUCIÓN A LA QUE PERTENECE");
	//$this->Cell(190, 8, $txt1, 0,0,'C');
	$this->Ln(4);
	$this->Cell(5, 8, 'N', 0,0,'C');
	$this->Cell(60, 8, 'NOMBRE COMPLETO', 0);
	$this->Cell(15, 8, $txt20, 0,0,'L');
	$this->Cell(20, 8, $txt2, 0,0,'L');
	$this->Cell(105, 8, $txt4, 0,0,'L');
	$this->Cell(80, 8, $txt3, 0);
/*	$this->Cell(100, 8, ''.$txt2.'', 0);
	$this->Cell(20, 8, $tnomina, 0,0,L);
	$t1x10 = utf8_decode("Total 1x10");
	$this->Cell(15, 8, $t1x10, 0,0,L);
	$this->Cell(115, 8, "Total %", 0,0,L);
*/	$this->Line(10, 59, 285, 59);
	$this->Line(10, 63, 285, 63);
	// Salto de línea
	$this->Ln(6);
	
}
// Pie de página
function Footer()
{
	$pag = utf8_decode('Página');
    // Posición: a 1,5 cm del final
    $this->SetY(-15);
    // Arial italic 8
    $this->SetFont('Arial','I',8);
	$this->Line(10, 195, 285, 195);
    // Número de página
    $this->Cell(0,10,''.$pag.' '.$this->PageNo().'/{nb}',0,0,'C');
}
}
$db = new Conexion();
$system = new System;
$pdf = new PDF('L','mm','A4');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 8);
//CONSULTA
	$where = "";

	if(!empty($_GET['id_municipio']))
	{
		if(!empty($where))
		{
			$where.=' And nomina.id_municipio = "'.$_GET['id_municipio'].'"';
		}
		else
		{
			$where ='WHERE nomina.id_municipio = "'.$_GET['id_municipio'].'"';	
		}	
	}
	if(!empty($_GET['id_parroquia']))
	{
		if(!empty($where))
		{
			$where.=' And nomina.id_parroquia = "'.$_GET['id_parroquia'].'"';
		}
		else
		{
			$where ='WHERE nomina.id_parroquia = "'.$_GET['id_parroquia'].'"';	
		}	
	}
	if(!empty($_GET['ctro_votacion']))
	{
		if(!empty($where))
		{
			$where.=' And nomina.ctro_votacion = "'.$_GET['ctro_votacion'].'"';
		}
		else
		{
			$where ='WHERE nomina.ctro_votacion = "'.$_GET['ctro_votacion'].'"';	
		}	
	}

	$i = 1;
	$j = 0;
	$system->sql = "SELECT
					nomina.*,
					urbanismos.urbanismo2,
					sectores.sector,
					centro_votaciones.nombre_centro,
					users.nombre_empresa
					FROM
					nomina
					INNER JOIN sectores ON sectores.id_sector = nomina.sector_barrio
					INNER JOIN urbanismos ON urbanismos.id_urbanismo = nomina.urbanismo
					INNER JOIN centro_votaciones ON nomina.ctro_votacion = centro_votaciones.ctro_prop
					INNER JOIN users ON users.id = nomina.id_user
					$where and tipo_voto = ".$_GET['tipo_voto']."
					ORDER BY
					centro_votaciones.nombre_centro ASC";
					foreach ($system->sql() as $row) 
					{
	$grupoant = $grupo;
	$grupo = $row->nombre_centro;
	if($grupoant != $grupo){
	$rowcentro = utf8_decode($row->nombre_centro);
	$centro = utf8_decode('Centro de Votación: ');
	
	$pdf->SetFont('Arial', 'IB', 12);
	$pdf->SetTextColor(180,0,0);
if(empty($_GET['id_municipio']) and empty($_GET['id_parroquia']) and !empty($_GET['ctro_votacion']))
	{
	$pdf->Cell(0, 5,"",0,0,'L');	
	}else {
	$pdf->SetFont('Arial', 'I', 7);
	$pdf->SetTextColor(0,30,0);
	if($j !=0){	
	$pdf->Cell(0, 5, "Total Votantes: ".$j,0,1,'C');
	}
	$pdf->SetFont('Arial', 'IB', 12);
	$pdf->SetTextColor(180,0,0);
			
	$pdf->Cell(0, 5, $centro.$rowcentro,0,0,'L');
	}
	$pdf->Ln(6);
	$j = 0;

	}
	$pdf->SetFont('Arial', '', 7);
	$pdf->SetTextColor(0,0,0);
	$pdf->Cell(5, 5, $i, 0,0,'C');
	$pdf->Cell(60, 5, $row->nombre_completo, 0,0,'L');
	$pdf->Cell(15, 5, $row->cedula, 0,0,'L');
	$pdf->Cell(20, 5, $row->telefono, 0,0,'L');
	$pdf->Cell(85, 5, "Sector: ".$row->sector.", Calle: ".$row->calle, 0,0,'L');
	$pdf->Cell(60, 5, substr($row->nombre_empresa, 0, 60), 0,0,'L');
	$pdf->Ln(6);
	$i++;
		$j++;
				}

$archivo = "Nomina por centro de Votacion.pdf";

$pdf->Output($archivo, 'I')
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Reporte General de Directores</title>
</head>

<body>
</body>
</html>