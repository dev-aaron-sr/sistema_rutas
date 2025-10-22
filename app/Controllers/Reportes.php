<?php

namespace App\Controllers;

use App\Models\reportes_model;

class Reportes extends BaseController
{
    public function __construct() {
     	  helper(['form', 'url']);
       	    	            	
    }
    public function index(): string
    {
        return view('reportes');
    }

    public function doSave(){
        $respuesta=array();
        $request = \Config\Services::request();
			$v1 = $request->getPostGet('correo');
			$v2 = $request->getPostGet('descripcion');
            $v3 = $request->getPostGet('estado');
			$v4 = $request->getPostGet('fecha');
			$v5 = $request->getPostGet('hora');
            $v6 = $request->getPostGet('latitud');
			$v7 = $request->getPostGet('longitud');
            $v8 = $request->getPostGet('nombre');
			$v9 = $request->getPostGet('telefono');
            $v10 = $request->getPostGet('tipo_reporte');
            $img = $this->request->getFile('imagen');
			$url_imagen = $img->getRandomName();
			$reg = array($v1, $v2, $v3, $v4, $v5, $v6, $v7, $v8, $v9, $v10, $url_imagen);
			$modelo = new reportes_model();
			if ($modelo->doSave($reg)) {
				$img->move(ROOTPATH . 'img/featured', $url_imagen);
				$respuesta['error'] = "";
				$respuesta['ok'] = "Registro correcto";
			} else {
				$respuesta['error'] = "No se pudo registrar";
			}



		
		header('Content-Type: application/x-json; charset=utf-8');
		echo (json_encode($respuesta));
    }
}
