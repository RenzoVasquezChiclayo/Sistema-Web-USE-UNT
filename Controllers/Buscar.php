<?php
class Buscar extends Controllers {
    public function __construct() {
        session_start(); // Iniciar sesión
        parent::__construct();
        if (empty($_SESSION['login'])) {
            header('Location: ' . base_url() . '/login');
        }
        getPermisos(3);
    }

    public function buscar() {
        $busqueda = isset($_GET['query']) ? rawurlencode(trim($_GET['query'])) : '';
        $industria = isset($_GET['industry']) ? rawurlencode(trim($_GET['industry'])) : '';
    
        $data = [
            'page_tag' => "Busqueda",
            'page_title' => "Busqueda <small> API Universia</small>",
            'page_name' => "USE-portadas",
            'page_functions_js' => "functions_busquedaUniversia.js",
            'results' => []
        ];
    
        if (empty($busqueda) && empty($industria)) {
            $this->views->getView($this, "buscar", $data);
            return;
        }
    
        // Determinar qué parámetro usar en la API
        if (!empty($busqueda)) {
            $apiUrl = "https://api-manager.universia.net/orientacion-job-posting/v1/api/job-posting?offset=0&boards=00000000-0000-0000-0000-000000000007&limit=11&search=" . $busqueda;
        } elseif (!empty($industria)) {
            $apiUrl = "https://api-manager.universia.net/orientacion-job-posting/v1/api/job-posting?offset=0&boards=00000000-0000-0000-0000-000000000007&limit=100&industry=" . $industria;
        }
    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        //curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $response = curl_exec($ch);
        curl_close($ch);
    
        $data_api = json_decode($response, true);
    
        if (!empty($data_api) && isset($data_api['results']) && is_array($data_api['results'])) {
            foreach ($data_api['results'] as $item) {
                // cortar url o 
                $cleanUrl = explode('?', $item['url'] ?? '#')[0];
                
                $data['results'][] = [
                    'logo' => $item['hiringOrganization']['logo']['url'] ?? '',
                    'title' => $item['title'] ?? 'Sin título',
                    
                    // 'url' => $item['url'] ?? '#',
                    'url' => $cleanUrl, // URL limpia sin parámetros
                    'company' => $item['hiringOrganization']['name'] ?? 'Empresa no especificada',
                    'totalJobOpenings' => $item['totalJobOpenings'] ?? 0,
                    'workHours' => $item['workHours'] ?? 'No especificado'
                    
                ];
            }
        }
    
        // Responder JSON si es AJAX
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode($data);
            exit;
        }
    
        $this->views->getView($this, "buscar", $data);
    }
    
}
?>
