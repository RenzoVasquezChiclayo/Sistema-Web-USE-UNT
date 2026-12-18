<?php

class Mysql extends Conexion
{
    protected $conexion;

    function __construct()
    {
        $this->conexion = (new Conexion())->conect();
    }

    // Ejecuta una consulta SQL con o sin parámetros y devuelve los resultados
    private function executeQuery(string $query, array $params = [], bool $fetchAll = false)
    {
        $stmt = $this->conexion->prepare($query);
        $stmt->execute($params);
        return $fetchAll ? $stmt->fetchAll(PDO::FETCH_ASSOC) : $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Insertar un registro y devolver su ID
    public function insert(string $query, array $params)
    {
        $stmt = $this->conexion->prepare($query);
        return $stmt->execute($params) ? $this->conexion->lastInsertId() : 0;
    }

    // Buscar un solo registro
    public function select(string $query, array $params = [])
    {
        return $this->executeQuery($query, $params, false);
    }

    // Obtener todos los registros
    public function select_all(string $query, array $params = [])
    {
        return $this->executeQuery($query, $params, true);
    }

    // Actualizar registros
    public function update(string $query, array $params)
    {
        $stmt = $this->conexion->prepare($query);
        return $stmt->execute($params);
    }

    // Eliminar registros
    public function delete(string $query, array $params = [])
    {
        $stmt = $this->conexion->prepare($query);
        return $stmt->execute($params);
    }
}

?>
