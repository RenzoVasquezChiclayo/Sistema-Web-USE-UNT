<?php


class Responsableseunt extends Controllers
{
	public function __construct()
	{
		session_start();
		parent::__construct();
		session_regenerate_id(true);
		if (empty($_SESSION['login'])) {
			header('Location: ' . base_url() . '/login');
		}
		getPermisos(2);
	}

	public function responsableseunt()
	{
		if (empty($_SESSION['permisosMod']['r'])) {
			header("Location:" . base_url() . '/dashboard');
		}
		$data['page_tag'] = "SEUNT";
		$data['page_title'] = "Responsable SEUNT <small>Unidad de Seguimiento del Egresado</small>";
		$data['page_name'] = "responsable";
		$data['page_functions_js'] = "functions_responsableseunt.js";
		$this->views->getView($this, "responsable", $data);
	}

	public function setResponsable()
	{
		try {
			if ($_POST) {
				if (empty($_POST['txtNombres']) || empty($_POST['txtDni']) || empty($_POST['txtEscuela']) || empty($_POST['txtPassword']) || empty($_POST['listStatus'])) {
					$arrResponse = array("status" => false, "msg" => 'Datos incorrectos.');
				} else {
					$id = intval($_POST['idResponsableseunt']);
					$strNombres = ucwords(strClean($_POST['txtNombres']));
					$strDni = ucwords(strClean($_POST['txtDni']));
					$strEscuela = strClean($_POST['txtEscuela']);
					$intStatus = intval(strClean($_POST['listStatus']));
					$request_user = "";
					$strPassword =  empty($_POST['txtPassword']) ? hash("SHA256", passGenerator()) : hash("SHA256", $_POST['txtPassword']);
					$existeRepre = $this->model->selectByStatus($intStatus, $id);
					if ($intStatus == 1 && $existeRepre) {
						echo json_encode([
							"status" => false,
							"msg" => "Ya existe un representante ACTIVO. No se puede registrar otro con ese estado."
						], JSON_UNESCAPED_UNICODE);
						die();
					}
					if ($id == 0) {
						$option = 1;
						// $strPassword =  strClean($_POST['txtPassword']);
						if ($_SESSION['permisosMod']['w']) {
							$request_user = $this->model->insertResponsable(
								$strDni,
								$strNombres,
								$strEscuela,
								$strPassword,
								$intStatus
							);
						}
					} else {
						$option = 2;
						if ($_SESSION['permisosMod']['u']) {
							$request_user = $this->model->updateResponsable(
								$id,

								$strDni,
								$strNombres,
								$strEscuela,
								$strPassword,
								$intStatus
							);
						}
					}
					if ($request_user > 0) {
						if ($option == 1) {
							$arrResponse = ['status' => true, 'msg' => 'Datos guardados correctamente.'];
						} else {
							$arrResponse = ['status' => true, 'msg' => 'Datos actualizados correctamente.'];
						}
					} else if ($request_user == 'exist') {
						$arrResponse = ['status' => false, 'msg' => '¡Atención! el DNI ya existe, ingrese otro.'];
					} else {
						$arrResponse = ['status' => false, 'msg' => 'No es posible almacenar los datos.'];
					}
				}
				echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
			}
		} catch (\Throwable $th) {
			error_log("Error setResponsable: " . $th->getMessage());

			http_response_code(500);

			echo json_encode([
				"status" => false,
				"msg" => "Ocurrió un error interno al procesar la solicitud."
			], JSON_UNESCAPED_UNICODE);
		}

		die();
	}

	// public function getUsu()
	// {
	// 	$arrData = $this->model->obte();
	// 	echo  $arrData;
	// 	echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
	// 	die();
	// }

	public function getResponsable()
	{
		if ($_SESSION['permisosMod']['r']) {
			$arrData = $this->model->selectResponsable();
			for ($i = 0; $i < count($arrData); $i++) {
				$btnView = '';
				$btnEdit = '';
				$btnDelete = '';
				if ($arrData[$i]['status'] == 1) {
					$arrData[$i]['status'] = '<span class="badge badge-success">SI</span>';
				} elseif ($arrData[$i]['status'] == 2) {
					$arrData[$i]['status'] = '<span class="badge badge-warning">NO</span>';
				} else {
					$arrData[$i]['status'] = '<span class="badge badge-danger">Inactivo</span>';
				}
				if ($_SESSION['permisosMod']['u']) {
					if (($_SESSION['idUser'] == 1 and $_SESSION['userData']['idrol'] == 1)) {
						$btnEdit = '<button class="btn btn-primary  btn-sm btnEditResponsable" onClick="fntEditResponsable(this,' . $arrData[$i]['id'] . ')" title="Editar responsable"><i class="fas fa-pencil-alt"></i></button>';
					} else {
						$btnEdit = '<button class="btn btn-secondary btn-sm" disabled ><i class="fas fa-pencil-alt"></i></button>';
					}
				}
				if ($_SESSION['permisosMod']['d']) {
					if (($_SESSION['idUser'] == 1 and $_SESSION['userData']['idrol'] == 1)) {
						$btnDelete = '<button class="btn btn-danger btn-sm btnDelResponsable" onClick="fntDelResponsable(' . $arrData[$i]['id'] . ')" title="Eliminar responsable"><i class="far fa-trash-alt"></i></button>';
					} else {
						$btnDelete = '<button class="btn btn-secondary btn-sm" disabled ><i class="far fa-trash-alt"></i></button>';
					}
				}
				$arrData[$i]['options'] = '<div class="text-center">' . $btnView . ' ' . $btnEdit . ' ' . $btnDelete . '</div>';
			}
			echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
		}
		die();
	}

	public function getResponsableById($id)
	{
		if ($_SESSION['permisosMod']['r']) {
			$id = intval($id);
			if ($id > 0) {
				$arrData = $this->model->selectResponsableById($id);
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

	public function delResponsable()
	{
		if ($_POST) {
			if ($_SESSION['permisosMod']['d']) {
				$intId = intval($_POST['id']);
				$requestDelete = $this->model->deleteUsuario($intId);
				if ($requestDelete) {
					$arrResponse = array('status' => true, 'msg' => 'Se ha eliminado el responsable');
				} else {
					$arrResponse = array('status' => false, 'msg' => 'Error al eliminar el responsable.');
				}
				echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
			}
		}
		die();
	}

	// public function perfil()
	// {
	// 	$data['page_tag'] = "Perfil";
	// 	$data['page_title'] = "Perfil de usuario";
	// 	$data['page_name'] = "perfil";
	// 	$data['page_functions_js'] = "functions_usuarios.js";
	// 	$this->views->getView($this, "perfil", $data);
	// }

	// public function putDFical()
	// {
	// 	if ($_POST) {
	// 		if (empty($_POST['txtNombreFiscal']) || empty($_POST['txtDirFiscal'])) {
	// 			$arrResponse = array("status" => false, "msg" => 'Datos incorrectos.');
	// 		} else {
	// 			$idUsuario = $_SESSION['idUser'];

	// 			$strNomFiscal = strClean($_POST['txtNombreFiscal']);
	// 			$strDirFiscal = strClean($_POST['txtDirFiscal']);
	// 			$request_datafiscal = $this->model->updateDataFiscal(
	// 				$idUsuario,

	// 				$strNomFiscal,
	// 				$strDirFiscal
	// 			);
	// 			if ($request_datafiscal) {
	// 				//	sessionUser($_SESSION['idUser']);
	// 				$arrResponse = array('status' => true, 'msg' => 'Datos Actualizados correctamente.');
	// 			} else {
	// 				$arrResponse = array("status" => false, "msg" => 'No es posible actualizar los datos.');
	// 			}
	// 		}
	// 		echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
	// 	}
	// 	die();
	// }

	// public function perfilUsuario()
	// {
	// 	$data['page_tag'] = "Perfil";
	// 	$data['page_title'] = "Perfil de usuario";
	// 	$data['page_name'] = "perfil";
	// 	$data['page_functions_js'] = "functions_usuarios.js";
	// 	$this->views->getView($this, "perfilUsuario", $data);
	// }

	// public function getEgresado($idpersona)
	// {

	// 	$idusuario = intval($idpersona);
	// 	if ($idusuario > 0) {
	// 		$arrData = $this->model->selectUsuario($idusuario);
	// 		if (empty($arrData)) {
	// 			$arrResponse = array('status' => false, 'msg' => 'Datos no encontrados.');
	// 		} else {
	// 			$arrResponse = array('status' => true, 'data' => $arrData);
	// 		}
	// 		echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
	// 	}

	// 	die();
	// }




}
