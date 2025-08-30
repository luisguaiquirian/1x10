<?php
//var_dump($_POST);
include './fpdf/fpdf.php';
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


	$system->table = 'nomina';
	$system->where = 'id_user = '.$_SESSION['user_id'];
	$nomina = $system->count();
	
	$system->sql = "SELECT nombre_empresa, nominareal FROM users WHERE id = ".$_SESSION['user_id']."";
	
	$institucion = $system->sql();
	$meta = $institucion[0]->nominareal * 10;

 	$system->sql = "SELECT COUNT(*) as total1x10
								from 1x10 
								INNER JOIN nomina ON nomina.id = 1x10.nomina_id
								WHERE 1x10.tipo_voto = 1 and nomina.id_user = $_SESSION[user_id]";

	$total1x10 = $system->sql(); 

	$total1x10 = $system->sql();     
	
	$porcen = ($total1x10[0]->total1x10 * 100) / $meta;
	$entero = number_format($porcen,1,".",",");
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
	$this->SetFont('Arial', 'B', 18);
	$this->Cell(270, 10, '1X10 DE EMPLEADOS',0, 0, 'C', 0);
	$this->Ln(8);
	$this->SetFont('Arial', 'B', 12);
	$this->Cell(270, 10, $institucion[0]->nombre_empresa,0, 1, 'C');	
	$this->Cell(65, 10, "NOMINA DECLARADA: " .$institucion[0]->nominareal,0, 0, 'L', 0);	
	$this->Cell(60, 10, "TOTAL INGRESADA: " .$nomina,0, 0, 'L', 0);	
	$this->Cell(35, 10, "META: " .$meta,0, 0, 'L', 0);	
	$this->Cell(60, 10, "META ALCANZADA: " .$total1x10[0]->total1x10,0, 0, 'L', 0);	
	$this->Cell(50, 10, "PORCENTAJE: " .$entero." "."%",0, 0, 'L', 0);	
	$this->SetFont('Arial', 'B', 10);
	$this->Ln(5);
	$txt2 = utf8_decode("Cédula");
	$telefono = utf8_decode("Teléfono");
	//$this->Cell(190, 8, $txt1, 0,0,'C');
	$this->Ln(4);
	$this->Cell(5, 8, 'N', 0,0,'C');
	$this->Cell(100, 8, 'Nombre Completo', 0);
	$this->Cell(15, 8, ''.$txt2.'', 0);
	$this->Cell(25, 8, $telefono, 0,0,'L');
	//$t1x10 = utf8_decode("1x10");
    $tcentro = utf8_decode("Centro de Votación");
	$this->Cell(110, 8, $tcentro, 0,0,'L');
	//$this->Cell(115, 8, $t1x10, 0,0,'L');
	$this->Line(10, 68, 285, 68);
	$this->Line(10, 73, 285, 73);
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
					$system->sql = "SELECT
                                    1x10.nombre_completo,
                                    1x10.cedula,
                                    1x10.telefono,
                                    users.nombre_empresa,
                                    tabla_mesa_2018.NOMBRE
                                    FROM
                                    1x10
                                    INNER JOIN nomina ON 1x10.nomina_id = nomina.id
                                    INNER JOIN users ON nomina.id_user = users.id
                                    INNER JOIN tabla_mesa_2018 ON tabla_mesa_2018.CODIGO = 1x10.ctro_votacion
                                    WHERE
                                    nomina.id_user = $_SESSION[user_id]
                                    ORDER BY
                                    tabla_mesa_2018.NOMBRE ASC";

					foreach ($system->sql() as $row) 
					{
	$nombre = utf8_decode($row->nombre_completo);
	$centro = utf8_decode($row->NOMBRE);
							
	$pdf->Cell(5, 5, $i, 0,0,'C');
	$pdf->Cell(100, 5, $nombre, 0,0,'L');
	$pdf->Cell(12, 5, $row->cedula, 0,0,'R');
	$pdf->Cell(25, 5, $row->telefono, 0,0,'C');
	$pdf->Cell(107, 5, $centro, 0,0,'L');
	//$pdf->Cell(20, 5, $row->votantes, 0,0,'C');

	$pdf->Ln(6);
	$i++;
	}
	$system->sql = "SELECT nombre_empresa FROM users WHERE id = ".$_SESSION['user_id']."";
	
	$institucion = $system->sql();
	$archivo = '1X10 DE EMPLEADOS-'.$institucion[0]->nombre_empresa.'.pdf';

$pdf->Output($archivo, 'I')
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Reporte de Nómina</title>
</head>

<body>
</body>
</html>