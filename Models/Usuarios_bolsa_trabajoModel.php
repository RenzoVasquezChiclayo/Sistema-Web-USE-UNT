<?php

class Usuarios_bolsa_trabajoModel extends Mysql
{
	public  $dni;

	public  $nombre;
	public  $escuela;
	public  $celular;
	public  $email;

	public function __construct()
	{
		parent::__construct();
	}


	public function register($dni, $nombre, $escuela, $celular, $email)
	{
		$this->dni = $dni;
		$this->nombre = $nombre;
		$this->escuela = $escuela;
		$this->celular = $celular;
		$this->email = $email;

		// 1️⃣ Verificar si el DNI ya existe en la base de datos
		$sqlCheck = "SELECT id FROM usuarios_bolsa_trabajo WHERE dni = ?";
		$existingUser = $this->select($sqlCheck, array($this->dni));

		if ($existingUser) {
			return -1; // Retornar -1 si el usuario ya existe
		}

		$return = 0;
		$query_insert  = "INSERT 
		INTO usuarios_bolsa_trabajo(dni,nombre,escuela,celular,email)
		VALUES(?,?,?,?,?)";
		$arrData = array(
			$this->dni,
			$this->nombre,
			$this->escuela,
			$this->celular,
			$this->email
		);
		$request_insert = $this->insert($query_insert, $arrData);
		$return = $request_insert;
		return $return;
	}

	public function getOne($dni)
	{
		$sql = "SELECT *
		from usuarios_bolsa_trabajo
		where dni = '$dni'";
		$request = $this->select($sql);
		return $request;
	}

	/*END EMPRESA*/
}
