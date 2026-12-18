<?php

class ferialaboralaquihaychamba extends Controllers
{
	public function __construct()
	{
		parent::__construct();
	}
	public function ferialaboralaquihaychamba()
	{
		$data['page_tag'] = "Feria Laboral Aquí hay chamba";
		$data['page_title'] = "ferialaboralaquihaychamba";
		$data['page_name'] = "ferialaboralaquihaychamba";
		require_once("Models/FerialaboralaquihaychambaadminModel.php");
		$obj = new ferialaboralaquihaychambaadminModel();

		$arrData = $obj->listGaleriaweb(); // o cambia a otro método como listPonencias(), etc.

		$data['lista'] = $arrData;
		// $arrData  =  array();
		// $arrData = $obj->listPonencias();
		// $arrDataEmp  =  array();
		// $arrDataEmp = $obj->listEmpresa();
		// $data['listaponencias'] = $arrData;
		// $data['listempresas'] = $arrDataEmp;
		$this->views->getView($this, "ferialaboralaquihaychamba", $data);

	}

	public function nosotros()

	{
		$data['page_tag'] = "ferialaboralaquihaychamba";
		$data['page_title'] = "ferialaboralaquihaychamba";
		$data['page_name'] = "ferialaboralaquihaychamba";
		$this->views->getView($this, "nosotros", $data);
	}

	public function ponencias()
	{
		$data['page_tag'] = "ferialaboralaquihaychamba";
		$data['page_title'] = "ferialaboralaquihaychamba";
		$data['page_name'] = "ferialaboralaquihaychamba";
		// require_once("Models/ferialaboralxxadminModel.php");
		// $obj = new ferialaboralxxadminModel();
		// $obj2 = new ferialaboralxxadminModel();
		// $arrData  =  array();
		// $arrData = $obj->listPonenciasdia7();
		// $arrDatadia8  =  array();
		// $arrDatadia8 = $obj2->listPonenciasdia8();
		// $data['listaponencias'] = $arrData;
		// $data['listaponenciasdia8'] = $arrDatadia8;
		$this->views->getView($this, "ponencias", $data);
	}

	public function galeriavii()
	{
		$data['page_tag'] = "ferialaboralaquihaychamba";
		$data['page_title'] = "ferialaboralaquihaychamba";
		$data['page_name'] = "ferialaboralaquihaychamba";
		require_once("Models/FerialaboralaquihaychambaadminModel.php");
		$obj = new ferialaboralaquihaychambaadminModel();
		$arrData  =  array();
		$arrData = $obj->listGaleriaweb();
		$data['lista'] = $arrData;
		$this->views->getView($this, "galeria", $data);
	}

	public function galeria()
	{
		$data['page_tag'] = "ferialaboralaquihaychamba";
		$data['page_title'] = "ferialaboralaquihaychamba";
		$data['page_name'] = "ferialaboralaquihaychamba";
		require_once("Models/FerialaboralaquihaychambaadminModel.php");
		$obj = new ferialaboralaquihaychambaadminModel();
		$arrData  =  array();
		$arrData = $obj->listGaleriaweb();
		$data['lista'] = $arrData;
		$this->views->getView($this, "galeria", $data);
	}

	public function empresas()
	{
		$data['page_tag'] = "ferialaboralaquihaychamba";
		$data['page_title'] = "ferialaboralaquihaychamba";
		$data['page_name'] = "ferialaboralaquihaychamba";
		$this->views->getView($this, "empresas", $data);

	}

}

