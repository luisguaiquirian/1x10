<?php
//var_dump($_POST);
include 'fpdf/fpdf.php';
include './class/system.php';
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


	$system->table = 'users';
	$system->where = 'nivel = 2';
	$presidentes = $system->count();

	$system->table = 'nomina';
	$nomina = $system->count();

	$system->table = '1x10';
	$trabajdores = $system->count();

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
	$this->Cell(270, 10, "RESUMEN",0, 0, 'C', 0);
	$this->Ln(8);
	$this->SetFont('Arial', '', 12);
	$this->Cell(50, 10, "INSTITUCIONES: " .$presidentes,0, 0, 'L', 0);	
	$this->Cell(50, 10, "NOMINA: " .$nomina,0, 0, 'L', 0);	
	$this->Cell(40, 10, "1X10: " .$trabajdores,0, 0, 'L', 0);	
	$this->Cell(60, 10, "VOTOS A FAVOR: " .$votosf,0, 0, 'L', 0);	
	$this->Cell(40, 10, "VOTOS EN CONTRA: " .$votosc,0, 0, 'L', 0);	
	$this->SetFont('Arial', 'I', 8);
	$this->Ln(5);
	$txt2 = utf8_decode("Institución");
	$tnomina = utf8_decode("Total Nómina");
	//$this->Cell(190, 8, '$txt1', 0,0,'C');
	$this->Ln(4);
	$this->Cell(5, 8, 'N', 0,0,'C');
	$this->Cell(20, 8, 'Municipio', 0);
	$this->Cell(20, 8, 'Parroquia', 0,0,'L');
	$this->Cell(80, 8, 'Nombre Completo', 0);
	$this->Cell(100, 8, ''.$txt2.'', 0);
	$this->Cell(20, 8, $tnomina, 0,0,'L');
	$t1x10 = utf8_decode("Total 1x10");
	$this->Cell(15, 8, $t1x10, 0,0,'L');
	$this->Cell(115, 8, "Total %", 0,0,'L');
	$this->Line(10, 59, 285, 59);
	$this->Line(10, 63, 285, 63);
	// Salto de línea
	$this->Ln(6);
	
}
// Pie de página
function Footer()
{
	$pag = utf8_decode("Página");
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
	$i = 1;
	$system->sql = "SELECT *,
					(SELECT municipio from municipios where id_estado = 17 and id_municipio = users.id_municipio) as municipio,
					(SELECT parroquia from parroquias where id_estado = 17 and id_municipio = users.id_municipio and id_parroquia = users.id_parroquia) as parroquia
					from users where nivel = 2 ORDER BY municipio ASC";
					foreach ($system->sql() as $row) 
					{
						$system->sql = "SELECT count(*) as total from nomina where id_user = ".$row->id."";
						$total = $system->sql(); 
						$system->sql = "SELECT Count(*) AS total1x10 FROM 1x10
										INNER JOIN nomina ON nomina.id = 1x10.nomina_id
										INNER JOIN users ON users.id = nomina.id_user WHERE id_user = ".$row->id."";
						$total1x10 = $system->sql(); 
	$n1x10 = $total[0]->total * 10;
    if($n1x10 > 0){
	$porcen= ($total1x10[0]->total1x10 * 100) / $n1x10;
	$porcenentero = number_format($porcen,0,".",",");
    }else{ $porcenentero = 0;}
	$pdf->Cell(5, 5, $i, 0,0,'C');
	$pdf->Cell(20, 5, substr($row->municipio,0,10), 0,0,'L');
	$pdf->Cell(20, 5, substr($row->parroquia,0,10), 0,0,'L');
	$pdf->Cell(80, 5, $row->nombre_completo, 0,0,'L');
	$pdf->Cell(100, 5, substr($row->nombre_empresa, 0, 40), 0,0,'L');
	$pdf->Cell(20, 5, $total[0]->total, 0,0,'C');
	$pdf->Cell(15, 5, $total1x10[0]->total1x10, 0,0,'C');
	$pdf->Cell(20, 5, $porcenentero, 0,0,'C');

	$pdf->Ln(6);
	$i++;
	}

$archivo = "Reporte General de Directores.pdf";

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