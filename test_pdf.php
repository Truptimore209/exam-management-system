<?php
require_once('tcpdf/tcpdf.php');

// create pdf
$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 14);

// content
$pdf->Cell(0, 10, 'TCPDF is WORKING SUCCESSFULLY!', 0, 1);

// output
$pdf->Output('test.pdf', 'I');
?>