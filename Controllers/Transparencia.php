<?php 
	require_once("Models/HomeModel.php");
	class transparencia extends Controllers{
		public function __construct()
		{
			parent::__construct();
		}

		public function transparencia()
		{
			$data['page_id'] = 4;
			$data['page_tag'] = "Estadisticas";
			$data['page_title'] = "Página principal";
			$data['page_name'] = "estadisticas";
			$data['page_content'] = "Lorem ipsum dolor sit amet, consectetur adipisicing elit. Et, quis. Perspiciatis repellat perferendis accusamus, ea natus id omnis, ratione alias quo dolore tempore dicta cum aliquid corrupti enim deserunt voluptas.";
			$this->views->getView($this,"transparencia",$data);
		}

		public function perfilesacademicos()
		{
			$data['page_id'] = 4;
			$data['page_tag'] = "Estadisticas";
			$data['page_title'] = "Página principal";
			$data['page_name'] = "estadisticas";
			$data['page_content'] = "Lorem ipsum dolor sit amet, consectetur adipisicing elit. Et, quis. Perspiciatis repellat perferendis accusamus, ea natus id omnis, ratione alias quo dolore tempore dicta cum aliquid corrupti enim deserunt voluptas.";
			$this->views->getView($this,"perfilesacademicos",$data);
		}

		public function gradosytitulos()
		{
			$data['page_id'] = 4;
			$data['page_tag'] = "Estadisticas";
			$data['page_title'] = "Página principal";
			$data['page_name'] = "estadisticas";
			$data['page_content'] = "Lorem ipsum dolor sit amet, consectetur adipisicing elit. Et, quis. Perspiciatis repellat perferendis accusamus, ea natus id omnis, ratione alias quo dolore tempore dicta cum aliquid corrupti enim deserunt voluptas.";
			$this->views->getView($this,"gradosytitulos",$data);
		}

		public function objetivosEducacionales()
		{
			$data['page_id'] = 4;
			$data['page_tag'] = "Estadisticas";
			$data['page_title'] = "Página principal";
			$data['page_name'] = "estadisticas";
			$data['page_content'] = "Lorem ipsum dolor sit amet, consectetur adipisicing elit. Et, quis. Perspiciatis repellat perferendis accusamus, ea natus id omnis, ratione alias quo dolore tempore dicta cum aliquid corrupti enim deserunt voluptas.";
			$this->views->getView($this,"objetivosEducacionales",$data);
		}

		public function preguntasObjetivosEducacionales()
		{
			$data['page_id'] = 4;
			$data['page_tag'] = "Estadisticas";
			$data['page_title'] = "Página principal";
			$data['page_name'] = "estadisticas";
			$data['page_content'] = "Lorem ipsum dolor sit amet, consectetur adipisicing elit. Et, quis. Perspiciatis repellat perferendis accusamus, ea natus id omnis, ratione alias quo dolore tempore dicta cum aliquid corrupti enim deserunt voluptas.";
			$this->views->getView($this,"preguntasObjetivosEducacionales",$data);
		}
		// public function repositorio()
		// {
		// 	$data['page_id'] = 4;
		// 	$data['page_tag'] = "Estadisticas";
		// 	$data['page_title'] = "Página principal";
		// 	$data['page_name'] = "estadisticas";
		// 	$data['page_content'] = "Lorem ipsum dolor sit amet, consectetur adipisicing elit. Et, quis. Perspiciatis repellat perferendis accusamus, ea natus id omnis, ratione alias quo dolore tempore dicta cum aliquid corrupti enim deserunt voluptas.";
		// 	$this->views->getView($this,"repositorio",$data);
		// }
									
		public function repositorio()
		{
		$model = new HomeModel(); //                      
		$data['repos2025'] = $model->listaRepositorioPorAnio(2025);
		$data['repos2024'] = $model->listaRepositorioPorAnio(2024);
		$data['repos2023'] = $model->listaRepositorioPorAnio(2023);
		$data['repos2022'] = $model->listaRepositorioPorAnio(2022);
		$data['repos2021'] = $model->listaRepositorioPorAnio(2021);

		$data['primero'] = !empty($data['repos2025']) ? [$data['repos2025'][0]] :
						(!empty($data['repos2024']) ? [$data['repos2024'][0]] :
						(!empty($data['repos2023']) ? [$data['repos2023'][0]] :
						(!empty($data['repos2022']) ? [$data['repos2022'][0]] :
						$data['repos2021'])));

		$this->views->getView($this, "repositorio", $data);
		}	
		
		
	}
 ?>