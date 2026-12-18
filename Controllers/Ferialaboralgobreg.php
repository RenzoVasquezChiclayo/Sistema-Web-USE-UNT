<?php

class ferialaboralgobreg extends Controllers
{
	public function __construct()
	{
		parent::__construct();
	}

	public function ferialaboralgobreg()
	{

		$data['page_tag'] = "Feria Laboral Donde tu talento encontrará la oportunidad";
		$data['page_title'] = "ferialaboralgobreg";
		$data['page_name'] = "ferialaboralgobreg";

		require_once("Models/FerialaboralgobregadminModel.php");
		$obj = new ferialaboralgobregadminModel();
		
		$arrData = $obj->listGaleriaweb(); // o cambia a otro método como listPonencias(), etc.
		$data['lista'] = $arrData;
		// $arrData  =  array();
		// $arrData = $obj->listPonencias();

		// $arrDataEmp  =  array();
		// $arrDataEmp = $obj->listEmpresa();

		// $data['listaponencias'] = $arrData;
		// $data['listempresas'] = $arrDataEmp;
		

		$this->views->getView($this, "ferialaboralgobreg", $data);
	}

	public function nosotros()
	{

		$data['page_tag'] = "ferialaboralgobreg";
		$data['page_title'] = "ferialaboralgobreg";
		$data['page_name'] = "ferialaboralgobreg";
		$this->views->getView($this, "nosotros", $data);
	}

	public function ponencias()
	{
		$data['page_tag'] = "ferialaboralgobreg";
		$data['page_title'] = "ferialaboralgobreg";
		$data['page_name'] = "ferialaboralgobreg";

		// require_once("Models/ferialaboralaquihaychambadminModel.php");
		// $obj = new ferialaboralaquihaychambadminModel();
		// $obj2 = new ferialaboralaquihaychambadminModel();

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
		$data['page_tag'] = "ferialaboralgobreg";
		$data['page_title'] = "ferialaboralgobreg";
		$data['page_name'] = "ferialaboralgobreg";

		require_once("Models/FerialaboralgobregadminModel.php");
		$obj = new ferialaboralgobregadminModel();

		$arrData  =  array();
		$arrData = $obj->listGaleriaweb();
		$data['lista'] = $arrData;

		$this->views->getView($this, "galeria", $data);
	}




	public function galeria()
	{
		$data['page_tag'] = "ferialaboralgobreg";
		$data['page_title'] = "ferialaboralgobreg";
		$data['page_name'] = "ferialaboralgobreg";

		require_once("Models/FerialaboralgobregadminModel.php");
		$obj = new ferialaboralgobregadminModel();

		$arrData  =  array();
		$arrData = $obj->listGaleriaweb();

		$data['lista'] = $arrData;
		$this->views->getView($this, "galeria", $data);
	}

	public function empresas()
	{

		$data['page_tag'] = "ferialaboralgobreg";
		$data['page_title'] = "ferialaboralgobreg";
		$data['page_name'] = "ferialaboralgobreg";
		$this->views->getView($this, "empresas", $data);
	}
}
