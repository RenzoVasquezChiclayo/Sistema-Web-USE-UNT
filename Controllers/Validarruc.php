<?php
class validarruc extends Controllers
{
    public function __construct()
    {
        parent::__construct();
    }

    public function validarruc()
    {
        $ruc = $_GET['ruc'];
        $token = "apis-token-14250.3N3VAHqGppqvLrN248LlrUfEcKi9tuIF";

        $url = "https://api.apis.net.pe/v2/sunat/ruc?numero=$ruc&token=$token";

        $headers = [
            "Accept: application/json",
            "Authorization: Bearer $token"
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        //curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        //curl_setopt($ch, CURLOPT_CAINFO, media() . "/archivos/cacert.pem");
        $certPath = $_SERVER['DOCUMENT_ROOT'] . "/Assets/archivos/cacert.pem";

        if (!file_exists($certPath)) {
            echo json_encode(['success' => false, 'message' => 'cacert.pem no encontrado en: ' . $certPath]);
            return;
        }

        curl_setopt($ch, CURLOPT_CAINFO, $certPath);

        $response = curl_exec($ch);
        //
        if (curl_errno($ch)) {
            echo json_encode(['success' => false, 'message' => 'Error en conexión: ' . curl_error($ch)]);
            curl_close($ch);
            return;
        }
        //

        curl_close($ch);

        $data = json_decode($response, true);

        // Validar que los campos requeridos existan
        // Primero comprobamos si $data es válida
        if (!$data || !isset($data['estado']) || !isset($data['condicion'])) {
            echo json_encode(['success' => false, 'message' => 'No se encontró información del RUC']);
            return;
        }

        // Luego validamos lo de ACTIVO y HABIDO
        $estado = strtoupper(trim($data['estado']));
        $condicion = strtoupper(trim($data['condicion']));

        if ($estado === 'ACTIVO' && $condicion === 'HABIDO') {
            echo json_encode([
                'success' => true,
                'razon_social' => $data['razonSocial'],
                'estado' => $estado,
                'condicion' => $condicion
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => "El RUC no cumple con los requisitos: $estado - $condicion"
            ]);
        }
    }
}
