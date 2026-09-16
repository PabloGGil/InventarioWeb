<?php
namespace App\Infraestructura\Seguridad;

class Encriptador
{

	public function encripta($_llave, $_clave)
	{
		$llave = crypt($_llave, $_llave);
		$llave .= $llave;
		$codigo = "";
		for ($x = 0; $x < strlen($_clave); $x++) {
			//			$suma=hexdec(ord(substr($llave,$x*2,1)))+hexdec(ord(substr($_clave,$x,1)));
			$suma = ord(substr($llave, $x * 2, 1)) + ord(substr($_clave, $x, 1));
			if ($suma > 255) {
				$possig = dechex($suma - 255);
				$pospri = dechex(510 - $suma);
			} else {
				$pospri = dechex($suma);
				$possig = dechex(ord(substr($llave, ($x * 2) + 1, 1)));
			}
			$codigo .= $pospri . $possig;
		}
		//		$codigo.=substr($llave,strlen($_clave)*2);
		return $codigo;
	}

	public function desencripta($_llave, $_codigo)
	{
		// echo "parametro: ".$_llave;
		$llave = crypt($_llave, $_llave);
		$llave .= $llave;
		$codigo = $_codigo;
		$clave = "";
		for ($x = 0; $x < strlen($codigo); $x += 4) {
			$pospri = substr($codigo, $x, 2);
			$possig = substr($codigo, $x + 2, 2);
			$pclave = dechex(ord(substr($llave, ($x / 2), 1)));
			if ($possig == dechex(ord(substr($llave, ($x / 2) + 1, 1)))) {
				$dato = chr(hexdec($pospri) - hexdec($pclave));
			} else {
				$dato = chr(510 - hexdec($pospri) - hexdec($pclave));
			}
			$clave .= $dato;
		}
		return $clave;
	}
}