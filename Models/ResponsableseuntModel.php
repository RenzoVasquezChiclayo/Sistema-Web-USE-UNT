<?php

class ResponsableseuntModel extends Mysql
{


    public function __construct()
    {
        parent::__construct();
    }


    // =====================================================
    // ESCUELAS
    // =====================================================

    public function selectEscuelasActivas()
    {
        $sql = "SELECT idEscuela, nombreEscuela
                FROM escuela
                WHERE status = 1
                ORDER BY nombreEscuela ASC";

        return $this->select_all($sql);
    }

    public function validarEscuelaActiva(int $idEscuela)
    {
        $sql = "SELECT idEscuela
                FROM escuela
                WHERE idEscuela = ?
                AND status = 1";

        return $this->select($sql, [$idEscuela]);
    }


    // =====================================================
    // CONSULTAS DE RESPONSABLES
    // =====================================================

    public function selectResponsables()
    {
        $sql = "SELECT
                r.idResponsable,
                r.dni,
                r.nombres,
                r.fechaRegistro,
                a.idAsignacion,
                a.idEscuela,
                e.nombreEscuela,
                a.fechaInicio,
                a.fechaFin,
                a.estado
            FROM responsableseunt r

            LEFT JOIN responsableseunt_asignacion a
                ON a.idAsignacion = (
                    SELECT a2.idAsignacion
                    FROM responsableseunt_asignacion a2
                    WHERE a2.idResponsable = r.idResponsable
                    ORDER BY a2.fechaInicio DESC, a2.idAsignacion DESC
                    LIMIT 1
                )

            LEFT JOIN escuela e
                ON e.idEscuela = a.idEscuela

            ORDER BY r.idResponsable DESC";

        return $this->select_all($sql);
    }


    public function selectResponsable(int $idResponsable)
    {
        $sql = "SELECT
                r.idResponsable,
                r.dni,
                r.nombres,
                r.fechaRegistro,
                a.idAsignacion,
                a.idEscuela,
                e.nombreEscuela,
                a.fechaInicio,
                a.fechaFin,
                a.estado
            FROM responsableseunt r
            LEFT JOIN responsableseunt_asignacion a
                ON a.idAsignacion = (
                    SELECT a2.idAsignacion
                    FROM responsableseunt_asignacion a2
                    WHERE a2.idResponsable = r.idResponsable
                    ORDER BY a2.idAsignacion DESC
                    LIMIT 1
                )
            LEFT JOIN escuela e
                ON e.idEscuela = a.idEscuela
            WHERE r.idResponsable = ?";

        return $this->select($sql, [$idResponsable]);
    }


    public function selectResponsablePorDni(string $dni)
    {
        $sql = "SELECT *
                FROM responsableseunt
                WHERE dni = ?";

        return $this->select($sql, [$dni]);
    }


    // =====================================================
    // VALIDACIÓN DE DNI
    // =====================================================

    public function validarDni(string $dni, int $idResponsable = 0)
    {
        $sql = "SELECT idResponsable
                FROM responsableseunt
                WHERE dni = ?
                AND idResponsable != ?";

        return $this->select($sql, [$dni, $idResponsable]);
    }


    // =====================================================
    // HISTORIAL
    // =====================================================

    private function registrarHistorial(
        int $idAsignacion,
        string $accion,
        string $descripcion,
        int $idAdministrador
    ) {
        $sql = "INSERT INTO responsableseunt_historial
                    (
                        idAsignacion,
                        accion,
                        descripcion,
                        idAdministrador
                    )
                VALUES (?, ?, ?, ?)";

        return $this->insert($sql, [
            $idAsignacion,
            $accion,
            $descripcion,
            $idAdministrador
        ]);
    }


    public function selectHistorial(int $idResponsable)
    {
        $sql = "SELECT
                    a.idAsignacion,
                    e.nombreEscuela,
                    a.fechaInicio,
                    a.fechaFin,
                    a.estado,
                    h.accion,
                    h.descripcion,
                    h.idAdministrador,
                    h.fechaAccion
                FROM responsableseunt_asignacion a
                INNER JOIN escuela e
                    ON e.idEscuela = a.idEscuela
                LEFT JOIN responsableseunt_historial h
                    ON h.idAsignacion = a.idAsignacion
                WHERE a.idResponsable = ?
                ORDER BY a.fechaInicio DESC, h.fechaAccion DESC";

        return $this->select_all($sql, [$idResponsable]);
    }


    // =====================================================
    // REGISTRO / ACTUALIZACIÓN / REASIGNACIÓN
    // =====================================================


    public function guardarResponsable(
        int $idResponsable,
        string $dni,
        string $nombres,
        string $password,
        int $idEscuela,
        int $idAdministrador,
        string $tipoOperacion
    ) {
        try {
            $this->conexion->beginTransaction();

            $esNuevo = ($tipoOperacion === 'NUEVO');
            $esEdicion = ($tipoOperacion === 'EDITAR');
            $esReasignacion = ($tipoOperacion === 'REASIGNAR');

            // 1. Validar operación.
            if (!$esNuevo && !$esEdicion && !$esReasignacion) {
                throw new Exception("Tipo de operación no válido.");
            }

            if ($esNuevo && $idResponsable !== 0) {
                throw new Exception("Los datos del registro no son válidos.");
            }

            if (($esEdicion || $esReasignacion) && $idResponsable <= 0) {
                throw new Exception("No se identificó al responsable.");
            }

            // 2. Validar DNI.
            if (!preg_match('/^[0-9]{8}$/', $dni)) {
                throw new Exception("El DNI debe contener exactamente 8 dígitos.");
            }

            // 3. Buscar responsable.
            $responsable = null;

            if (!$esNuevo) {

                $responsable = $this->select(
                    "SELECT *
             FROM responsableseunt
             WHERE idResponsable = ?
             FOR UPDATE",
                    [$idResponsable]
                );

                if (!$responsable) {
                    throw new Exception("El responsable no existe.");
                }

                // Evitar DNI duplicado en otra persona.
                $duplicado = $this->validarDni($dni, $idResponsable);

                if ($duplicado) {
                    throw new Exception(
                        "El DNI ingresado ya pertenece a otro responsable."
                    );
                }
            } else {

                $responsableExistente = $this->select(
                    "SELECT idResponsable
             FROM responsableseunt
             WHERE dni = ?
             FOR UPDATE",
                    [$dni]
                );

                if ($responsableExistente) {
                    throw new Exception(
                        "Ya existe un responsable registrado con ese DNI."
                    );
                }

                if (empty($password)) {
                    throw new Exception(
                        "Debe ingresar una contraseña para el nuevo responsable."
                    );
                }
            }

            // 4. Consultar asignación activa.
            $asignacionActual = null;

            if (!$esNuevo) {
                $asignacionActual = $this->selectAsignacionActiva(
                    $idResponsable
                );
            }

            // 5. Una persona con asignación activa no puede reasignarse
            // ni cambiar de escuela.
            if ($asignacionActual) {

                if ($esReasignacion) {
                    throw new Exception(
                        "El responsable ya tiene una asignación activa. Primero debe finalizarla."
                    );
                }

                if (
                    $esEdicion &&
                    $idEscuela > 0 &&
                    (int)$asignacionActual['idEscuela'] !== $idEscuela
                ) {
                    throw new Exception(
                        "No se puede cambiar la escuela porque el responsable tiene una asignación activa."
                    );
                }
            }

            // 6. Validar escuela únicamente cuando se va a crear
            // una asignación.
            if ($esNuevo || $esReasignacion) {

                $escuela = $this->validarEscuelaActiva($idEscuela);

                if (!$escuela) {
                    throw new Exception(
                        "La escuela seleccionada no existe o se encuentra inactiva."
                    );
                }
            }

            // 7. Registrar o actualizar datos personales.
            if ($esNuevo) {

                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $idResponsable = $this->insert(
                    "INSERT INTO responsableseunt
                (dni, nombres, password)
             VALUES (?, ?, ?)",
                    [$dni, $nombres, $passwordHash]
                );

                if (!$idResponsable) {
                    throw new Exception(
                        "No se pudo registrar al responsable."
                    );
                }
            } else {

                $this->update(
                    "UPDATE responsableseunt
             SET dni = ?,
                 nombres = ?
             WHERE idResponsable = ?",
                    [$dni, $nombres, $idResponsable]
                );

                // Cambiar contraseña solo si se ingresó una nueva.
                if (!empty($password)) {

                    $passwordHash = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );

                    $this->update(
                        "UPDATE responsableseunt
                 SET password = ?
                 WHERE idResponsable = ?",
                        [$passwordHash, $idResponsable]
                    );
                }
            }

            // 8. Si es una edición normal, terminar aquí.
            // NO crear asignaciones, NO finalizar asignaciones,
            // NO cambiar de escuela.
            if ($esEdicion) {

                $this->conexion->commit();

                return [
                    'status' => true,
                    'msg' => 'Los datos del responsable fueron actualizados correctamente. No se modificó su asignación.'
                ];
            }

            // 9. A partir de aquí solamente se ejecuta para NUEVO
            // o REASIGNAR.

            // Comprobar si la escuela tiene otro responsable activo.
            $responsableEscuela = $this->select(
                "SELECT *
         FROM responsableseunt_asignacion
         WHERE idEscuela = ?
           AND estado = 1
         FOR UPDATE",
                [$idEscuela]
            );

            // Finalizar asignación del responsable anterior de esa escuela.
            if ($responsableEscuela) {

                $this->update(
                    "UPDATE responsableseunt_asignacion
             SET estado = 0,
                 fechaFin = CURDATE()
             WHERE idAsignacion = ?",
                    [(int)$responsableEscuela['idAsignacion']]
                );

                $this->registrarHistorial(
                    (int)$responsableEscuela['idAsignacion'],
                    'REEMPLAZO',
                    'Finalización por designación de un nuevo responsable.',
                    $idAdministrador
                );
            }

            // 10. Crear nueva asignación.
            $idAsignacion = $this->insert(
                "INSERT INTO responsableseunt_asignacion
            (
                idResponsable,
                idEscuela,
                fechaInicio,
                estado
            )
         VALUES (?, ?, CURDATE(), 1)",
                [$idResponsable, $idEscuela]
            );

            if (!$idAsignacion) {
                throw new Exception(
                    "No se pudo crear la asignación del responsable."
                );
            }

            // 11. Registrar historial.
            $this->registrarHistorial(
                (int)$idAsignacion,
                'ASIGNACION',
                $esNuevo
                    ? 'Registro de nuevo responsable y asignación a escuela.'
                    : 'Reasignación del responsable a una nueva escuela.',
                $idAdministrador
            );

            $this->conexion->commit();

            return [
                'status' => true,
                'msg' => $esNuevo
                    ? 'El responsable fue registrado y asignado correctamente.'
                    : 'El responsable fue reasignado correctamente.'
            ];
        } catch (Exception $e) {

            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            return [
                'status' => false,
                'msg' => $e->getMessage()
            ];
        } catch (Exception $e) {

            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            return [
                'status' => false,
                'msg' => $e->getMessage()
            ];
        } catch (Throwable $e) {

            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            error_log(
                'Error Responsables SEUNT: ' . $e->getMessage()
            );

            return [
                'status' => false,
                'msg' => $e instanceof PDOException
                    ? 'Ocurrió un error al guardar los datos. Verifique que la información no esté duplicada.'
                    : $e->getMessage()
            ];
        }
    }



    // =====================================================
    // FINALIZAR ASIGNACIÓN (BAJA LÓGICA)
    // =====================================================

    public function finalizarResponsable(
        int $idResponsable,
        int $idAdministrador
    ) {
        try {

            $this->conexion->beginTransaction();

            $asignacion = $this->select(
                "SELECT *
                 FROM responsableseunt_asignacion
                 WHERE idResponsable = ?
                 AND estado = 1
                 FOR UPDATE",
                [$idResponsable]
            );

            if (!$asignacion) {
                throw new Exception(
                    "El responsable no tiene una asignación activa."
                );
            }

            $this->update(
                "UPDATE responsableseunt_asignacion
                 SET estado = 0,
                     fechaFin = CURDATE()
                 WHERE idAsignacion = ?",
                [(int)$asignacion['idAsignacion']]
            );

            $this->registrarHistorial(
                (int)$asignacion['idAsignacion'],
                'FINALIZACION',
                'Asignación finalizada por el administrador.',
                $idAdministrador
            );

            $this->conexion->commit();

            return [
                'status' => true,
                'msg' => 'La asignación fue finalizada correctamente.'
            ];
        } catch (Throwable $e) {

            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            error_log('Error al finalizar responsable: ' . $e->getMessage());

            return [
                'status' => false,
                'msg' => 'No se pudo finalizar la asignación.'
            ];
        }
    }

    public function selectAsignacionActiva(int $idResponsable)
    {
        $sql = "SELECT
                idAsignacion,
                idResponsable,
                idEscuela,
                fechaInicio,
                fechaFin,
                estado
            FROM responsableseunt_asignacion
            WHERE idResponsable = ?
              AND estado = 1
            LIMIT 1
            FOR UPDATE";

        return $this->select($sql, [$idResponsable]);
    }

    public function selectHistorialEscuela(int $idEscuela)
    {
        $idEscuela = intval($idEscuela);

        $sql = "SELECT
                a.idAsignacion,
                r.dni,
                r.nombres,
                e.nombreEscuela,
                a.fechaInicio,
                a.fechaFin,
                a.estado
            FROM responsableseunt_asignacion a
            INNER JOIN responsableseunt r
                ON r.idResponsable = a.idResponsable
            INNER JOIN escuela e
                ON e.idEscuela = a.idEscuela
            WHERE a.idEscuela = $idEscuela
            ORDER BY a.fechaInicio ASC, a.idAsignacion ASC";

        return $this->select_all($sql);
    }
}
