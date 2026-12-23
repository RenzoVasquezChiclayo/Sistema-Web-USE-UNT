<?php


class Responsableseunt extends Controllers
{
	public function __construct()
	{
		if (session_status() === PHP_SESSION_NONE) {
			session_start();
		}

		parent::__construct();

		if (empty($_SESSION['login'])) {
			header('Location: ' . base_url() . '/login');
			exit();
		}

		getPermisos(2);
	}

	public function responsableseunt()
	{
		if (empty($_SESSION['permisosMod']['r'])) {
			header('Location: ' . base_url() . '/dashboard');
			die();
		}

		$data['page_tag'] = "Responsables SEUNT";
		$data['page_title'] = "Responsables SEUNT";
		$data['page_name'] = "responsableseunt";
		$data['page_functions_js'] = "functions_responsableseunt.js";

		$this->views->getView($this, "responsableseunt", $data);
	}


	public function setResponsable()
	{
		if ($_POST) {

			if (
				empty($_SESSION['permisosMod']['w']) &&
				empty($_SESSION['permisosMod']['u'])
			) {
				echo json_encode([
					'status' => false,
					'msg' => 'No tienes permisos para realizar esta acción.'
				]);
				die();
			}

			$idResponsable = intval($_POST['idResponsable'] ?? 0);
			$dni = trim($_POST['txtDni'] ?? '');
			$nombres = trim($_POST['txtNombres'] ?? '');
			$password = $_POST['txtPassword'] ?? '';
			$idEscuela = intval($_POST['listEscuela'] ?? 0);
			$tipoOperacion = $_POST['tipoOperacion'] ?? '';

			if (
				!preg_match('/^[0-9]{8}$/', $dni) ||
				$nombres === '' ||
				$idEscuela <= 0
			) {
				echo json_encode([
					'status' => false,
					'msg' => 'Verifique los datos ingresados.'
				]);
				die();
			}

			if (
				$idResponsable === 0 &&
				empty($_SESSION['permisosMod']['w'])
			) {
				echo json_encode([
					'status' => false,
					'msg' => 'No tienes permiso para registrar responsables.'
				]);
				die();
			}

			if (
				$idResponsable > 0 &&
				empty($_SESSION['permisosMod']['u'])
			) {
				echo json_encode([
					'status' => false,
					'msg' => 'No tienes permiso para actualizar responsables.'
				]);
				die();
			}

			if (
				$idResponsable === 0 &&
				empty($password)
			) {
				echo json_encode([
					'status' => false,
					'msg' => 'Debe ingresar una contraseña inicial.'
				]);
				die();
			}

			if (!empty($password) && strlen($password) < 6) {
				echo json_encode([
					'status' => false,
					'msg' => 'La contraseña debe tener al menos 6 caracteres.'
				]);
				die();
			}

			$idAdministrador = intval($_SESSION['idUser']);

			$arrResponse = $this->model->guardarResponsable(
				$idResponsable,
				$dni,
				$nombres,
				$password,
				$idEscuela,
				$idAdministrador,
				$tipoOperacion
			);

			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		}

		die();
	}


	// Finalizar asignación sin eliminar el historial
	public function delResponsable()
	{
		if ($_POST) {

			if (empty($_SESSION['permisosMod']['d'])) {
				echo json_encode([
					'status' => false,
					'msg' => 'No tienes permisos para realizar esta acción.'
				]);
				die();
			}

			$idResponsable = intval($_POST['idResponsable'] ?? 0);

			if ($idResponsable <= 0) {
				echo json_encode([
					'status' => false,
					'msg' => 'Identificador incorrecto.'
				]);
				die();
			}

			$arrResponse = $this->model->finalizarResponsable(
				$idResponsable,
				intval($_SESSION['idUser'])
			);

			echo json_encode($arrResponse, JSON_UNESCAPED_UNICODE);
		}

		die();
	}

	// =====================================================
	// LISTAR RESPONSABLES
	// =====================================================

	public function getResponsables()
	{
		if (empty($_SESSION['permisosMod']['r'])) {
			http_response_code(403);
			echo json_encode([]);
			die();
		}

		$arrData = $this->model->selectResponsables();

		foreach ($arrData as &$item) {

			$id = intval($item['idResponsable']);

			$item['acciones'] = '';


			if (!empty($_SESSION['permisosMod']['r'])) {
				$item['acciones'] .= '
        <button class="btn btn-info btn-sm"
            onClick="fntViewResponsable(' . $id . ')"
            title="Ver historial">
            <i class="far fa-eye"></i>
        </button> ';
			}

			if (!empty($_SESSION['permisosMod']['u'])) {
				$item['acciones'] .= '
        <button class="btn btn-primary btn-sm"
            onClick="fntEditResponsable(' . $id . ')"
            title="Editar">
            <i class="fas fa-pencil-alt"></i>
        </button> ';
			}

			// Responsable con asignación activa
			if (
				!empty($_SESSION['permisosMod']['d']) &&
				!empty($item['idAsignacion']) &&
				intval($item['estado']) === 1
			) {
				$item['acciones'] .= '
        <button class="btn btn-danger btn-sm"
            onClick="fntDelResponsable(' . $id . ')"
            title="Finalizar asignación">
            <i class="fas fa-user-times"></i>
        </button> ';
			}

			// Responsable con asignación finalizada
			if (
				!empty($_SESSION['permisosMod']['u']) &&
				!empty($item['idAsignacion']) &&
				intval($item['estado']) === 0
			) {
				$item['acciones'] .= '
        <button class="btn btn-success btn-sm"
            onClick="fntReasignarResponsable(' . $id . ')"
            title="Reasignar responsable">
            <i class="fas fa-redo"></i>
        </button> ';
			}

			if ($item['idAsignacion'] && $item['estado'] == 1) {

				$item['estadoTexto'] = '<span class="badge badge-success">Activo</span>';
			} elseif ($item['idAsignacion'] && $item['estado'] == 0) {

				$item['estadoTexto'] = '<span class="badge badge-secondary">Finalizado</span>';
			} else {

				$item['estadoTexto'] = '<span class="badge badge-warning">Sin asignación</span>';
			}

			$item['nombreEscuela'] = $item['nombreEscuela'] ?? 'Sin asignación';
			$item['fechaInicio'] = $item['fechaInicio'] ?? '';
			$item['fechaFin'] = $item['fechaFin'] ?? '';
		}

		unset($item);

		header('Content-Type: application/json; charset=utf-8');

		echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
		die();
	}


	// =====================================================
	// LISTAR ESCUELAS ACTIVAS
	// =====================================================

	public function getSelectEscuelas()
	{
		if (empty($_SESSION['permisosMod']['r'])) {
			http_response_code(403);
			echo json_encode([]);
			die();
		}

		$arrData = $this->model->selectEscuelasActivas();

		header('Content-Type: application/json; charset=utf-8');

		echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
		die();
	}


	// =====================================================
	// CONSULTAR RESPONSABLE
	// =====================================================

	public function getResponsable(int $idResponsable)
	{
		header('Content-Type: application/json; charset=utf-8');

		if (empty($_SESSION['permisosMod']['r'])) {
			http_response_code(403);

			echo json_encode([
				'status' => false,
				'msg' => 'No tienes permisos para consultar esta información.'
			]);

			die();
		}

		$idResponsable = intval($idResponsable);

		$arrData = $this->model->selectResponsable($idResponsable);

		if (empty($arrData)) {

			echo json_encode([
				'status' => false,
				'msg' => 'No se encontró el responsable.'
			]);

			die();
		}

		// Consultar si tiene asignación activa.
		$asignacionActiva = $this->model->selectAsignacionActiva(
			$idResponsable
		);

		// Enviar información de la asignación activa.
		$arrData['asignacionActiva'] = !empty($asignacionActiva);

		// Si está activo, asegurar que se envíe su escuela actual.
		if ($asignacionActiva) {
			$arrData['idEscuela'] = $asignacionActiva['idEscuela'];
		}

		echo json_encode([
			'status' => true,
			'data' => $arrData
		], JSON_UNESCAPED_UNICODE);

		die();
	}


	// =====================================================
	// CONSULTAR HISTORIAL
	// =====================================================

	public function getHistorial(int $idResponsable)
	{
		header('Content-Type: application/json; charset=utf-8');

		if (empty($_SESSION['permisosMod']['r'])) {
			http_response_code(403);

			echo json_encode([
				"status" => false,
				"msg" => "No tienes permisos para consultar el historial."
			]);

			die();
		}

		$idResponsable = intval($idResponsable);

		$arrData = $this->model->selectHistorial($idResponsable);

		echo json_encode([
			"status" => true,
			"data" => $arrData ?? []
		], JSON_UNESCAPED_UNICODE);

		die();
	}

	public function getHistorialEscuela(int $idEscuela)
	{
		header('Content-Type: application/json; charset=utf-8');

		if (empty($_SESSION['permisosMod']['r'])) {
			http_response_code(403);

			echo json_encode([
				'data' => [],
				'status' => false,
				'msg' => 'No tienes permisos para consultar esta información.'
			]);

			die();
		}

		$idEscuela = intval($idEscuela);

		if ($idEscuela <= 0) {
			echo json_encode([
				'data' => [],
				'status' => false,
				'msg' => 'Seleccione una escuela válida.'
			]);

			die();
		}

		$arrData = $this->model->selectHistorialEscuela($idEscuela);

		foreach ($arrData as &$item) {
			$item['estadoTexto'] = intval($item['estado']) === 1
				? '<span class="badge badge-success">Activo</span>'
				: '<span class="badge badge-secondary">Finalizado</span>';

			$item['fechaFin'] = $item['fechaFin'] ?? '';
		}

		unset($item);

		echo json_encode([
			'data' => $arrData,
			'status' => true
		], JSON_UNESCAPED_UNICODE);

		die();
	}
}
