<?php
class ApiEgresados extends Controllers
{
    public function __construct()
    {
        session_start();
        parent::__construct();


        if (empty($_SESSION['login'])) {
            header('Location: ' . base_url() . '/login');
            exit;
        }

        getPermisos(37);
        $this->model = new ApiEgresadosModel();
    }

    // Mostrar vista principal
    public function buscar()
    {
        if (empty($_SESSION['permisos'][37]['r'])) {
            header('Location: ' . base_url() . '/dashboard');
            exit;
        }

        $data = [
            'page_tag' => 'API Egresados',
            'page_title' => 'Búsqueda <small>API Egresados</small>',
            'page_name' => 'API Egresados',
            'page_functions_js' => 'functions_apiEgresado.js',
            'results' => [],
            'escuelas' => $this->model->selectEscuelas()
        ];

        $this->views->getView($this, 'apiegresados', $data);
    }

    // Consultar API mediante AJAX
    public function consultar()
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $anio = trim($_GET['anio'] ?? '');
            $escuela = trim($_GET['escuela'] ?? '');

            // Validar que ambos campos sean obligatorios
            if ($anio === '' || $escuela === '') {
                http_response_code(400);
                echo json_encode([
                    'status' => false,
                    'msg' => 'Debes ingresar el año y seleccionar una escuela.',
                    'results' => []
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            // Validar año
            if (!preg_match('/^[0-9]{4}$/', $anio)) {
                http_response_code(400);
                echo json_encode([
                    'status' => false,
                    'msg' => 'El año debe contener exactamente 4 números.',
                    'results' => []
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            $numeroAnio = (int) $anio;
            $anioActual = (int) date('Y');

            if ($numeroAnio < 1900 || $numeroAnio > $anioActual) {
                http_response_code(400);
                echo json_encode([
                    'status' => false,
                    'msg' => 'Ingresa un año válido entre 1900 y ' . $anioActual . '.',
                    'results' => []
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            // Validar que la escuela exista y esté activa
            $escuelas = $this->model->selectEscuelas();
            $escuelaValida = false;

            foreach ($escuelas as $item) {
                if ((string) $item['id_api'] === $escuela) {
                    $escuelaValida = true;
                    break;
                }
            }

            if (!$escuelaValida) {
                http_response_code(400);
                echo json_encode([
                    'status' => false,
                    'msg' => 'La escuela seleccionada no es válida.',
                    'results' => []
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            set_time_limit(180);

            // La API recibe año y escuela juntos
            $apiUrl = "https://api-tramites.unitru.edu.pe/api/egresados/"
                . rawurlencode($anio) . "/"
                . rawurlencode($escuela);

            $ch = curl_init();

            curl_setopt_array($ch, [
                CURLOPT_URL => $apiUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 120,
                CURLOPT_CONNECTTIMEOUT => 20,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_HTTPHEADER => [
                    'Accept: application/json'
                ]
            ]);

            $response = curl_exec($ch);
            $error = curl_error($ch);
            $errno = curl_errno($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            curl_close($ch);

            if ($response === false) {
                http_response_code(502);

                $mensaje = ($errno == CURLE_OPERATION_TIMEDOUT)
                    ? 'La consulta está tardando demasiado. Intenta nuevamente.'
                    : 'No se pudo conectar con la API de egresados: ' . $error;

                echo json_encode([
                    'status' => false,
                    'msg' => $mensaje,
                    'results' => []
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            if ($httpCode !== 200) {
                http_response_code(502);
                echo json_encode([
                    'status' => false,
                    'msg' => 'La API respondió con un error. Código HTTP: ' . $httpCode,
                    'results' => []
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            $dataApi = json_decode($response, true);

            if (json_last_error() !== JSON_ERROR_NONE || !is_array($dataApi)) {
                http_response_code(502);
                echo json_encode([
                    'status' => false,
                    'msg' => 'La API devolvió una respuesta inválida.',
                    'results' => []
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            // Transformar los datos recibidos
            $results = [];

            foreach ($dataApi as $item) {
                if (!is_array($item)) {
                    continue;
                }

                $results[] = [
                    'dni' => $item['nro_documento'] ?? '',
                    'nombres' => trim(
                        ($item['nombres'] ?? '') . ' ' .
                            ($item['apellidos'] ?? '')
                    ),
                    'celular' => $item['celular'] ?? '',
                    'direccion' => $item['direccion'] ?? '',
                    'escuela' => $item['escuela'] ?? '',
                    'matricula' => $item['nro_matricula'] ?? '',
                    'fecha_egreso' => $item['fecha_egreso'] ?? '',
                    'anio_egreso' => $item['anio_egreso'] ?? '',
                    'periodo_egreso' => $item['periodo_egreso'] ?? '',
                    'email_personal' => $item['email_personal'] ?? '',
                    'email_institucional' => $item['email_institucional'] ?? '',
                    'bachiller' => $item['bachiller'] ?? 0,
                    'titulo_profesional' => $item['titulo_profesional'] ?? 0
                ];
            }

            echo json_encode([
                'status' => true,
                'msg' => count($results) > 0
                    ? 'Consulta realizada correctamente.'
                    : 'No se encontraron egresados para el año y escuela seleccionados.',
                'results' => $results
            ], JSON_UNESCAPED_UNICODE);

            exit;
        } catch (Exception $e) {
            http_response_code(500);

            echo json_encode([
                'status' => false,
                'msg' => 'Ocurrió un error al procesar la consulta.',
                'results' => []
            ], JSON_UNESCAPED_UNICODE);

            exit;
        }
    }
}
