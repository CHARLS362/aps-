<?php

require_once(',/api/api_generate_xml')

$emisor = array(
	'tipdoc'	=> '6',
	'nrodoc'	=> '20123456789',
	'razon_social=> 'CETI ONG',
	'nombre_comercial'=>'CETI',
	'direccion'	=>'VIRTUAL',
	'ubigeo'	=>'130101',
	'departamento'=>'LAMBAYAQUE',
	'provincia'	=>'CHICLAYO',
	'distrito' =>'CHICLAYO',
	'pais'=>'PE',
	'usuario_secundario'=> 'MODDatos',
	'usuario_secundario'=> 'MODDatos',
);

$cliente = array(
	'tipdoc'	=>'1',
	'nrodoc'	=>'12345678',
	'razon_social'	=>'Peter',
	'direccion'	=>'VIRTUAL',
	'pais'=>'PE',
);

/* menos de 700
$cliente = array(
	'tipdoc'	=>'0',
	'nrodoc'	=>'0000',
	'razon_social'	=>'CLIENTE VARIOS',
	'direccion'	=>'VIRTUAL',
	'pais'=>'PE',
);*/

$comprobante = array(
	'tipodoc'	=>
);

$detalle = array(
		array(
			'item'=>1,
			'codigo'=>'COD049',
			'descripcion'=>'Impresora WIfi',
			'cantidad'=>1,
			'precio_unitario'=>800,
			'valor_unitario'=>677.97,
			'igv'=>122.30,
			'tipo_precio'=>'01',//01 honerosa 02 no honerosa
			'porcentaje_igv'=>18
			'importe_total'=>800,//cantidad*p_u
			'valor_total'=>677.97,//cantidad * valor unitario
			'unidad'=>'NIU',
			'bolsa_plastica'=>'NO',
			'total_impuesto_bolsas'=>0.00.
			'tipo_afectacion_igv'=>'10',
			'codigo_tipo_afectacion'=>'1000', //catalogo 05
			'tipo_tributo'=>'VAT', 
			'nombre_tributo'=>'IGV'
		)
);

$total_opgravadas=0.00;
$total_opexoneradas=0.00;
$total_opinafectadas=0.00;
$total_opimbolsas=0.00;
$total=0.00;
$igv=0.00;
$op_gratuitas1 = 0.00;
$op_gratuitas2 = 0.00;


foreach ($detalle as $key => value){
	if ($value['tipo_afectacion_igv']==10){
		$total_opgravadas += $value['valor_total];
	}
	if ($value['tipo_afectacion_igv']==20){
		$total_opgravadas += $value['valor_total];
	}
}
}

// PARTE 1: CREAR XML
$nombreXML =$emisor['nrodoc'].'-'.$comprobante['tipodoc'].
			'-'.
			
$rutaXML = 'xml/';

$objXML = new api
// PARTE 2: ENVIO CPE-SUNAT
require_once('./api/api_cpe.php')
$objCPE = new api_cpe();
$estado_envio = $objCPE->enivar_invoice($emisor,$nombreXML,'certificdo_digital/');

echo '</br> PARTE 2: ';
?>
