<?php

class ResponsableseuntModel extends Mysql
{
    private $intId;

    private $strNombres;
    private $strDni;
    private $strEscuela;
    private $strPassword;

    private $intStatus;

    private $fecha_registro;
    private $intborrar = 0;


    public function __construct()
    {
        parent::__construct();
    }

    public function insertResponsable(
        string $dni,
        string $nombres,
        string $escuela,
        string $password,
        int $status
    ) {

        $this->strDni = $dni;
        $this->strNombres = $nombres;
        $this->strEscuela = $escuela;
        $this->strPassword = $password;
        $this->intStatus = $status;

        $return = 0;

        // Verificar si el DNI ya existe
        $sql = "SELECT * FROM responsableseunt WHERE dni = '{$this->strDni}'";
        $request = $this->select_all($sql);

        if (empty($request)) {

            $query_insert = "INSERT INTO responsableseunt
            (dni, nombre, password, escuela, status)
            VALUES (?, ?, ?, ?, ?)";

            $arrData = array(
                $this->strDni,
                $this->strNombres,
                $this->strPassword,
                $this->strEscuela,
                $this->intStatus
            );

            $request_insert = $this->insert($query_insert, $arrData);

            $return = $request_insert;
        } else {

            $return = "exist";
        }

        return $return;
    }



    public function selectResponsable()
    {
        $sql = "SELECT *
					FROM responsableseunt";
        $request = $this->select_all($sql);
        return $request;
    }


    public function selectResponsableById(int $id)
    {


        $this->intId = $id;
        $sql = "SELECT id,dni,nombre,escuela,password,status, DATE_FORMAT(fecha_registro, '%d-%m-%Y') 
					FROM responsableseunt
					WHERE id = $this->intId";
        $request = $this->select($sql);

        return $request;
    }

    public function selectByStatus(int $status, int $excludeId = 0)
    {
        $sql = "SELECT COUNT(*) AS total 
            FROM responsableseunt 
            WHERE status = {$status}";

        if ($excludeId > 0) {
            $sql .= " AND id <> {$excludeId}";
        }

        $request = $this->select_all($sql);

        $total = isset($request[0]['total']) ? (int)$request[0]['total'] : 0;

        return $total > 0;
    }


    public function updateResponsable(int $id,  int $dni, string $nombre, string $escuela, string $password, int $status)
    {
        $this->intId = $id;
        $this->strDni = $dni;
        $this->strNombres = $nombre;
        $this->strPassword = $password;
        $this->strEscuela = $escuela;
        $this->intStatus = $status;
        $sql = "SELECT * FROM usuario WHERE dni = '{$this->strDni}'";
        $request = $this->select_all($sql);
        if (empty($request)) {
            if ($this->strPassword  != "") {
                $sql = "UPDATE responsableseunt SET  nombre=?, password=?, escuela=?, status=? 
    						WHERE id = $this->intId ";
                $arrData = array(
                    $this->strNombres,
                    $this->strPassword,
                    $this->strEscuela,
                    $this->intStatus
                );
            } else {
                $sql = "UPDATE responsableseunt SET  nombre=?, escuela=?, status=? 
    						WHERE id = $this->intId ";
                $arrData = array(
                    $this->strNombres,
                    $this->strEscuela,
                    $this->intStatus
                );
            }
            $request = $this->update($sql, $arrData);
        } else {
            $request = "exist";
        }
        return $request;
    }
    public function deleteUsuario(int $intId)
    {
        $this->intId = $intId;
        $sql = "UPDATE responsableseunt SET status = ? WHERE id = $this->intId ";
        $arrData = array($this->intborrar);
        $request = $this->update($sql, $arrData);
        return $request;
    }
}
