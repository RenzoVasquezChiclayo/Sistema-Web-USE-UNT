<?php

class ApiEgresadosModel extends Mysql
{
    public function __construct()
    {
        parent::__construct();
    }

    // Obtener escuelas activas
    public function selectEscuelas()
    {
        $sql = "SELECT idEscuela, nombreEscuela, id_api
            FROM escuela
            WHERE status = 1
            ORDER BY nombreEscuela ASC";

        return $this->select_all($sql);
    }
}
