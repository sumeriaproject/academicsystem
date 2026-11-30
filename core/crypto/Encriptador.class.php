<?php

require_once("aes.class.php");
require_once("aesctr.class.php");

class Encriptador{
	
	private static $instance;
	
	
	//Constructor
	function __construct(){
		
	}
	
	
	public static function singleton()
	{
		if (!isset(self::$instance)) {
			$className = __CLASS__;
			self::$instance = new $className;
		}
		return self::$instance;
	}
	
	
	function codificar_url($cadena,$enlace=""){
		$cadena = ltrim((string)$cadena, "&");
		$parametros = array();
		parse_str($cadena, $parametros);
		$consulta = http_build_query($parametros);

		if (is_string($enlace) && strpos($enlace, "?") !== false) {
			$base = substr($enlace, 0, strpos($enlace, "?") + 1);
			return $base.$consulta;
		}

		return $consulta;
	}
	
	/**
	 * 
	 * Método para decodificar la cadena GET para obtener las variables de la petición
	 * @param $cadena
	 * @return boolean
	 */
	
	function decodificar_url($cadena)
	{
		$cadena = (string)$cadena;
		if (strpos($cadena, "=") === false) {
			$cadena = AesCtr::decrypt(str_pad(strtr($cadena, '-_', '+/'), strlen($cadena) % 4, '=', STR_PAD_RIGHT),"",256);
		}

		parse_str($cadena,$matriz);

		foreach($matriz as $clave=>$valor)
		{
			$_REQUEST[$clave]=$valor;
		}

		return true;
	}
	
	function codificar($cadena)
	{       /*reemplaza valores + / */
		$cadena = rtrim(strtr(AesCtr::encrypt($cadena,"", 256), '+/', '-_'), '='); 
		return $cadena;
	
	}
	
	
	function decodificar($cadena)
	{   
		$cadena=AesCtr::decrypt(str_pad(strtr($cadena, '-_', '+/'), strlen($cadena) % 4, '=', STR_PAD_RIGHT),"",256);	
		return $cadena;
	
	
	}
	
}//Fin de la clase

?>
