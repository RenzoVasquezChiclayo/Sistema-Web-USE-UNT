<?php

class ferialaboralgobregadmin extends Controllers
{
	public function __construct()
	{
		session_start();
		//session_regenerate_id(true);
		parent::__construct();
		if (empty($_SESSION['login'])) {
			header('Location: ' . base_url() . '/login');
		}
		getPermisos(29);
	}

	//pagina galeria
	public function galeria()
	{

		if ($_SESSION['permisos'][29]['r'] == 0) {
			header("Location:" . base_url() . '/dashboard');
		}
		$data['page_tag'] = "feria laboral Gore Galeria";
		$data['page_title'] = "feria laboral Gore Galeria";
		$data['page_name'] = "USE - Feria Laboral xx";

		$this->views->getView($this, "galeria", $data);
	}

	//listado de los Galeria
	public function getGaleria()
	{
		if ($_SESSION['permisos'][29]['r']) {
			$arrData = $this->model->listGaleria();

			for ($i = 0; $i < count($arrData); $i++) {
				$btnView = '';
				$btnEdit = '';
				$btnDelete = '';

				if ($_SESSION['permisos'][29]['r']) {
					$btnView = '<button class="btn btn-info btn-sm fntView" onClick="fntView(' . $arrData[$i]['idexpoferiaslaboralesgaleria'] . ')" title="Ver Galería"><i class="far fa-eye"></i></button>';
				}

				if ($_SESSION['permisos'][29]['u']) {
					$btnEdit = '<button class="btn btn-primary  btn-sm " onClick="fntEditGaleria(' . $arrData[$i]['idexpoferiaslaboralesgaleria'] . ')" title="Editar Galería"><i class="fas fa-pencil-alt"></i></button>';
				} else {
					$btnEdit = '<button class="btn btn-secondary btn-sm" disabled ><i class="fas fa-pencil-alt"></i></button>';
				}

				if ($_SESSION['permisos'][29]['d']) {
					$btnDelete = '<button class="btn btn-danger btn-sm " onClick="fntDeleteGaleria(' . $arrData[$i]['idexpoferiaslaboralesgaleria'] . ')" title="Eliminar Galería"><i class="far fa-trash-alt"></i></button>';
				} else {
					$btnDelete = '<button class="btn btn-secondary btn-sm" disabled ><i class="far fa-trash-alt"></i></button>';
				}

				if ($arrData[$i]['status'] == 1) {
					$arrData[$i]['status'] = '<span class="badge badge-success">Habilitado</span>';
				} else {
					$arrData[$i]['status'] = '<span class="badge badge-danger">Eliminado</span>';
				}


				$arrData[$i]['archivo'] = '<a href="' . base_url() . '/Assets/upload/ferialaboralgobreg/' . $arrData[$i]['archivo'] . '"target="_blank"><span class="badge badge-primary"  > Ver Imagen <i class="fas fa-image"></i></span></a> ';

				$arrData[$i]['options'] = '<div class="text-center">' . $btnView . ' ' . $btnEdit . ' ' . $btnDelete . '</div>';
			}
			echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
		}
		die();
	}

	//insertar y actualizar los Galeria
	public function setgaleria()
	{
		if ($_POST) {
			if (empty($_POST['txtNombre']) || empty($_POST['txtPosicion'])) {
				$arrResponse = array("status" => false, "msg" => 'Datos incorrectos en la Galería.');
			} else {

				$idexpoferiaslaboralesgaleria = intval($_POST['idexpoferiaslaboralesgaleria']);
				$txtNombre = trim($_POST['txtNombre']);
				$txtPosicion = trim($_POST['txtPosicion']);

				$ruta = 'Assets/upload/ferialaboralgobreg/';
				$obj['archivo'] = null;

				$bandera = true;
				$insert = null;

				if ($idexpoferiaslaboralesgaleria == 0) {

					$tipo = $_FILES['archivoSubido']['type'];
					if ($tipo == "image/png" || $tipo == 'image/jpeg') {

						$option = 1;

						$ubicacionTemporal = $_FILES['archivoSubido']['tmp_name'];
						$extension = pathinfo($_FILES['archivoSubido']['name'], PATHINFO_EXTENSION);
						$filename = randKey("abcdef9876543210", 10) . round(microtime(true) * 1000) . '.' . $extension;

						while ($bandera) {
							if (!empty($this->model->buscarArchivoGaleria($filename))) {
								$filename = randKey("abcdef9876543210", 10) . round(microtime(true) * 1000) . '.' . $extension;
							} else {
								$bandera = false;
							}
						}

						if (!file_exists($ruta)) {
							mkdir($ruta, 0777, true);
							if (file_exists($ruta)) {
								if (move_uploaded_file($ubicacionTemporal, $ruta . $filename)) {
									$insert = $this->model->registerGaleria($txtNombre, $txtPosicion, $filename);
								} else {
									echo "no se pudo guardar ";
								}
							}
						} else {
							if (move_uploaded_file($ubicacionTemporal, $ruta . $filename)) {
								$insert = $this->model->registerGaleria($txtNombre, $txtPosicion, $filename);
							} else {
								echo "no se pudo guardar";
							}
						}
					} else {

						$arrResponse = array("status" => false, "msg" => 'Solo se permiten archivos .jpg, .png.');
					}
				} else {

					$option = 2;

					//Actualizar sin Imagen
					if (empty($_FILES['archivoSubido']['name'])) {
						$insert = $this->model->updateGaleria($txtNombre, $txtPosicion, $idexpoferiaslaboralesgaleria);
					} else {

						$tipo = $_FILES['archivoSubido']['type'];

						if ($tipo == "image/png" || $tipo == 'image/jpeg') {

							//Actualizar con Imagen				
							$obj = $this->model->getOneGaleria($idexpoferiaslaboralesgaleria);

							$ubicacionTemporal = $_FILES['archivoSubido']['tmp_name'];
							$extension = pathinfo($_FILES['archivoSubido']['name'], PATHINFO_EXTENSION);
							$filename = randKey("abcdef9876543210", 10) . round(microtime(true) * 1000) . '.' . $extension;

							while ($bandera) {
								if (!empty($this->model->buscarArchivoGaleria($filename))) {
									$filename = randKey("abcdef9876543210", 10) . round(microtime(true) * 1000) . '.' . $extension;
								} else {
									$bandera = false;
								}
							}

							if (!file_exists($ruta)) {
								mkdir($ruta, 0777, true);
								if (file_exists($ruta)) {
									if (move_uploaded_file($ubicacionTemporal, $ruta . $filename)) {
										$insert = $this->model->updateGaleriaArchivo($txtNombre, $txtPosicion, $filename, $idexpoferiaslaboralesgaleria);
									} else {
										echo "no se pudo guardar ";
									}
								}
							} else {
								if (move_uploaded_file($ubicacionTemporal, $ruta . $filename)) {
									$insert = $this->model->updateGaleriaArchivo($txtNombre, $txtPosicion, $filename, $idexpoferiaslaboralesgaleria);
								} else {
									echo "no se pudo guardar";
								}
							}
						} else {
							$arrResponse = array("status" => false, "msg" => 'Solo se permiten archivos .jpg, .png.');
						}
					}
				}

				if ($insert > 0) {
					if ($option == 1) {
						$arrResponse = array('status' => true, 'msg' => 'Datos guardados correctamente.');
					}
					if ($option == 2) {
						removeFile($ruta, $obj['archivo']);
						$arrResponse = array('status' => true, 'msg' => 'Datos actualizados correctamente.');
					}
				}
			}
			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		}
		die();
	}

	//obtener una Galeria
	public function getOneGaleria($idexpoferiaslaboralesgaleria)
	{

		if ($_SESSION['permisos'][29]['u']) {
			$idexpoferiaslaboralesgaleria = intval($idexpoferiaslaboralesgaleria);
			if ($idexpoferiaslaboralesgaleria > 0) {
				$arrData = $this->model->getOneGaleria($idexpoferiaslaboralesgaleria);
				if (empty($arrData)) {
					$arrResponse = array('status' => false, 'msg' => 'Datos no encontrados.');
				} else {
					$arrResponse = array('status' => true, 'data' => $arrData);
				}
				echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
			}
		}
		die();
	}

	//borrar un delete Galeria
	public function deleteGaleria($idexpoferiaslaboralesgaleria)
	{

		if ($_SESSION['permisos'][29]['d']) {
			$idexpoferiaslaboralesgaleria = intval($idexpoferiaslaboralesgaleria);

			$archivo = $this->model->getOneGaleria($idexpoferiaslaboralesgaleria);

			$ruta = 'Assets/upload/ferialaboralaquihaychamba/';
			removeFile($ruta, $archivo['archivo']);

			$requestDelete = $this->model->removeGaleria($idexpoferiaslaboralesgaleria);

			if ($requestDelete) {
				$arrResponse = array('status' => true, 'msg' => 'Se ha eliminado la Imagen');
			} else {
				$arrResponse = array('status' => false, 'msg' => 'Error al eliminar la Imagen');
			}
			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		}

		die();
	}

		/*PONENCIAS*/

	//pagina PONENCIAS
	public function ponencias()
	{

		if ($_SESSION['permisos'][29]['r'] == 0) {
			header("Location:" . base_url() . '/dashboard');
		}
		$data['page_tag'] = "Ferialaboralaquihaychamba Ponencias";
		$data['page_title'] = "Ferialaboralaquihaychamba Ponencias";
		$data['page_name'] = "USE - Expoferia Laboraliii xv";

		$this->views->getView($this, "ponencias", $data);
	}

	//listado de los PONENCIAS
	public function getPonencias()
	{
		if ($_SESSION['permisos'][29]['r']) {
			$arrData = $this->model->listPonencias();

			for ($i = 0; $i < count($arrData); $i++) {
				$btnView = '';
				$btnEdit = '';
				$btnDelete = '';

				if ($_SESSION['permisos'][29]['r']) {
					$btnView = '<button class="btn btn-info btn-sm " onClick="fntView(' . $arrData[$i]['idexpoferiaslaboralesponencias'] . ')" title="Ver Ponencias"><i class="far fa-eye"></i></button>';
				}

				if ($_SESSION['permisos'][29]['u']) {
					$btnEdit = '<button class="btn btn-primary  btn-sm " onClick="fntEditPonencias(' . $arrData[$i]['idexpoferiaslaboralesponencias'] . ')" title="Editar Ponencias"><i class="fas fa-pencil-alt"></i></button>';
				} else {
					$btnEdit = '<button class="btn btn-secondary btn-sm" disabled ><i class="fas fa-pencil-alt"></i></button>';
				}

				if ($_SESSION['permisos'][29]['d']) {
					$btnDelete = '<button class="btn btn-danger btn-sm " onClick="fntDeletePonencias(' . $arrData[$i]['idexpoferiaslaboralesponencias'] . ')" title="Eliminar Ponencias"><i class="far fa-trash-alt"></i></button>';
				} else {
					$btnDelete = '<button class="btn btn-secondary btn-sm" disabled ><i class="far fa-trash-alt"></i></button>';
				}

				if ($arrData[$i]['status'] == 1) {
					$arrData[$i]['status'] = '<span class="badge badge-success">Habilitado</span>';
				} else {
					$arrData[$i]['status'] = '<span class="badge badge-danger">Eliminado</span>';
				}


				$arrData[$i]['archivo'] = '<a href="' . base_url() . '/Assets/upload/ferialaboralgobreg/' . $arrData[$i]['archivo'] . '"target="_blank"><span class="badge badge-primary"  > Ver Imagen <i class="fas fa-image"></i></span></a> ';

				$arrData[$i]['options'] = '<div class="text-center">' . $btnView . ' ' . $btnEdit . ' ' . $btnDelete . '</div>';
			}
			echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
		}
		die();
	}

	//insertar y actualizar los Ponencias
	public function setPonencias()
	{
		if ($_POST) {
			if (empty($_POST['txtNombre']) || empty($_POST['txtPosicion'])) {
				$arrResponse = array("status" => false, "msg" => 'Datos incorrectos en la Galería.');
			} else {

				$idexpoferiaslaboralesponencias = intval($_POST['idexpoferiaslaboralesponencias']);
				$txtNombre = trim($_POST['txtNombre']);
				$txtPosicion = trim($_POST['txtPosicion']);
				$date = trim($_POST['date']);

				$ruta = 'Assets/upload/ferialaboralgobreg/';
				$obj['archivo'] = null;

				$bandera = true;
				$insert = null;

				if ($idexpoferiaslaboralesponencias == 0) {

					$tipo = $_FILES['archivoSubido']['type'];

					if ($tipo == "image/png" || $tipo == 'image/jpeg') {

						$option = 1;

						$ubicacionTemporal = $_FILES['archivoSubido']['tmp_name'];
						$extension = pathinfo($_FILES['archivoSubido']['name'], PATHINFO_EXTENSION);
						$filename = randKey("abcdef9876543210", 10) . round(microtime(true) * 1000) . '.' . $extension;

						while ($bandera) {
							if (!empty($this->model->buscarArchivoPonencias($filename))) {
								$filename = randKey("abcdef9876543210", 10) . round(microtime(true) * 1000) . '.' . $extension;
							} else {
								$bandera = false;
							}
						}

						if (!file_exists($ruta)) {
							mkdir($ruta, 0777, true);
							if (file_exists($ruta)) {
								if (move_uploaded_file($ubicacionTemporal, $ruta . $filename)) {
									$insert = $this->model->registerPonencias($txtNombre, $txtPosicion, $filename,$date);
								} else {
									echo "no se pudo guardar ";
								}
							}
						} else {
							if (move_uploaded_file($ubicacionTemporal, $ruta . $filename)) {
								$insert = $this->model->registerPonencias($txtNombre, $txtPosicion, $filename, $date);
							} else {
								echo "no se pudo guardar";
							}
						}
					} else {

						$arrResponse = array("status" => false, "msg" => 'Solo se permiten archivos .jpg, .png.');
					}
				} else {
					$option = 2;

					//Actualizar sin Imagen
					if (empty($_FILES['archivoSubido']['name'])) {
						$insert = $this->model->updatePonencia($txtNombre, $txtPosicion, $idexpoferiaslaboralesponencias,$date);
					} else {

						$tipo = $_FILES['archivoSubido']['type'];

						if ($tipo == "image/png" || $tipo == 'image/jpeg') {
							//Actualizar con Imagen				
							$obj = $this->model->getOnePonencia($idexpoferiaslaboralesponencias);

							$ubicacionTemporal = $_FILES['archivoSubido']['tmp_name'];
							$extension = pathinfo($_FILES['archivoSubido']['name'], PATHINFO_EXTENSION);
							$filename = randKey("abcdef9876543210", 10) . round(microtime(true) * 1000) . '.' . $extension;

							while ($bandera) {
								if (!empty($this->model->buscarArchivoPonencias($filename))) {
									$filename = randKey("abcdef9876543210", 10) . round(microtime(true) * 1000) . '.' . $extension;
								} else {
									$bandera = false;
								}
							}

							if (!file_exists($ruta)) {
								mkdir($ruta, 0777, true);
								if (file_exists($ruta)) {
									if (move_uploaded_file($ubicacionTemporal, $ruta . $filename)) {
										$insert = $this->model->updatePonenciaArchivo($txtNombre, $txtPosicion, $filename, $idexpoferiaslaboralesponencias,$date);
									} else {
										echo "no se pudo guardar ";
									}
								}
							} else {
								if (move_uploaded_file($ubicacionTemporal, $ruta . $filename)) {
									$insert = $this->model->updatePonenciaArchivo($txtNombre, $txtPosicion, $filename, $idexpoferiaslaboralesponencias,$date);
								} else {
									echo "no se pudo guardar";
								}
							}
						} else {
							$arrResponse = array("status" => false, "msg" => 'Solo se permiten archivos .jpg, .png.');
						}
					}
				}

				if ($insert > 0) {

					if ($option == 1) {
						$arrResponse = array('status' => true, 'msg' => 'Datos guardados correctamente.');
					}
					if ($option == 2) {
						removeFile($ruta, $obj['archivo']);
						$arrResponse = array('status' => true, 'msg' => 'Datos actualizados correctamente.');
					}
				}
			}
			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		}
		die();
	}

	//obtener un PONENCIAS para actualizar
	public function getOnePonencia($idexpoferiaslaboralesponencias)
	{
		if ($_SESSION['permisos'][29]['u']) {
			$idexpoferiaslaboralesponencias = intval($idexpoferiaslaboralesponencias);
			if ($idexpoferiaslaboralesponencias > 0) {
				$arrData = $this->model->getOnePonencia($idexpoferiaslaboralesponencias);
				if (empty($arrData)) {
					$arrResponse = array('status' => false, 'msg' => 'Datos no encontrados.');
				} else {
					$arrResponse = array('status' => true, 'data' => $arrData);
				}
				echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
			}
		}
		die();
	}

	//borrar un PONENCIAS
	public function deletePonencias($idexpoxvgaleria)
	{

		if ($_SESSION['permisos'][29]['d']) {
			$idexpoxvgaleria = intval($idexpoxvgaleria);
			$NombreArchivo = $this->model->getOnePonencia($idexpoxvgaleria);
			//borrar documentos
			$requestDelete = $this->model->removePonencias($idexpoxvgaleria);
			@unlink('Assets/upload/ferialaboralgobreg/' . $NombreArchivo['archivo']);
			if ($requestDelete) {
				$arrResponse = array('status' => true, 'msg' => 'Se ha eliminado la Imagen');
			} else {
				$arrResponse = array('status' => false, 'msg' => 'Error al eliminar la Imagen');
			}
			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		}

		die();
	}


public function empresas()
{
	if ($_SESSION['permisos'][29]['r'] == 0) {
		header("Location:" . base_url() . '/dashboard');
	}
	$data['page_tag'] = "Empresas Feria Laboral XXI";
	$data['page_title'] = "Empresas Feria Laboral XXI";
	$data['page_name'] = "USE - Feria Laboral XXI Empresas";

	$this->views->getView($this, "empresas", $data);
}

}
