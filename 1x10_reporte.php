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
	$system->sql = "SELECT * FROM nomina WHERE id = $_GET[id]";
	$nomina = $system->sql();


	// Logo
    $this->Image('imagenes/banner-p.jpg' , 10 ,8, 275 , 25,'jpg');
	$dias = array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sábado");
	$meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
	$fecha = $dias[date('w',strtotime("- 6 hour"))]." ".date('d',strtotime("- 6 hour"))." de ".$meses[date('n')-1]. " del ".date('Y');
	$this->Cell(18, 10, '', 0);
	$this->SetFont('Arial', '', 9);
	$this->Ln(12);
	$this->Ln(12);
	$this->Cell(270, 10, $fecha, 0, 0, 'R', 0);
	$this->Ln(10);
	$this->SetFont('Arial', '', 18);
	$this->Cell(270, 10,"1x10 de : ".$nomina[0]->nombre_completo,0, 1, 'C', 0);
	$this->SetFont('Arial', 'B', 10);
	$txt2 = utf8_decode(Cédula);
	$telefono = utf8_decode("Teléfono");
	$this->Cell(190, 8, '', 0,0,'C');
	$this->Ln(4);
	$this->SetTextColor(255,255,255);
	$this->SetFillColor(255, 0, 0); // establece el color del fondo de la celda (en este caso es AZUL 
	$this->Cell(5, 7, 'N', 1,0,'C',1);
	$this->Cell(100, 7, 'Nombre Completo', 1,0,'L',1);
	$this->Cell(15, 7, ''.$txt2.'', 1,0,'L',1);
	$this->Cell(30, 7, $telefono, 1,0,'C',1);
	$t1x10 = utf8_decode("1x10");
	$txt1 = utf8_decode("Centro de Votación");
	$this->Cell(125, 7, $txt1, 1,0,'C',1);
	//$this->Line(10, 50, 285, 50);
	//$this->Line(10, 56, 285, 56);
	// Salto de línea
	$this->Ln(7);
	
}
// Pie de página
function Footer()
{
	$pag = utf8_decode(Página);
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
					$system->sql = "SELECT
1x10.nombre_completo,
1x10.cedula,
1x10.telefono,
tabla_mesa_2018.NOMBRE
FROM
tabla_mesa_2018
INNER JOIN 1x10 ON tabla_mesa_2018.CODIGO = 1x10.ctro_votacion
WHERE
1x10.nomina_id = $_GET[id]";
					foreach ($system->sql() as $row) 
					{
	$nombre = utf8_decode($row->nombre_completo);
	$cargo = utf8_decode($row->cargo);
	$centro = utf8_decode ($row->NOMBRE);							
	$pdf->Cell(5, 9, $i, 1,0,'C');
	$pdf->Cell(100, 9, $nombre, 1,0,'L');
	$pdf->Cell(15, 9, $row->cedula, 1,0,'R');
	$pdf->Cell(30, 9, $row->telefono, 1,0,'C');
	$pdf->Cell(125, 9, $centro, 1,0,'L');

	$pdf->Ln(9);
	$i++;
	}
	$system->sql = "SELECT * FROM nomina WHERE id = $_GET[id]";
	$nomina = $system->sql();

$archivo = $nomina[0]->nombre_completo." - 1x10.pdf";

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