<?php

namespace App\Controllers;

use App\Models\reportes_model;

class Sistema extends BaseController
{
    public function index(): string
    {
        return view('sistema');
    }


    public function doList()
	{

	  $respuesta=array();
	  $modelo = new reportes_model();
	  $respuesta['datos']=$modelo->doList();
	  header('Content-Type: application/x-json; charset=utf-8');
	  echo(json_encode($respuesta));

	}
}
