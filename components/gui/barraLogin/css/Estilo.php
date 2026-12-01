<?php
$indice=0;
$estilo[$indice++]="login.css";
$estilo[$indice++]="jquery.ketchup.css";

$rutaBloque=$this->context->getVariable("host");
$rutaBloque.=$this->context->getVariable("site");

if($unBloque["grupo"]==""){
	$rutaBloque.="/components/".$unBloque["nombre"];
}else{
	$rutaBloque.="/components/".$unBloque["grupo"]."/".$unBloque["nombre"];
}

foreach ($estilo as $nombre){
	$archivoCss = rtrim($this->context->getVariable("raizDocumento"), "/")."/components/";
	if($unBloque["grupo"]==""){
		$archivoCss .= $unBloque["nombre"];
	}else{
		$archivoCss .= $unBloque["grupo"]."/".$unBloque["nombre"];
	}
	$archivoCss .= "/css/".$nombre;
	$version = is_file($archivoCss) ? filemtime($archivoCss) : time();
	echo "<link rel='stylesheet' type='text/css' href='".$rutaBloque."/css/".$nombre."?v=".$version."'>\n";
}
