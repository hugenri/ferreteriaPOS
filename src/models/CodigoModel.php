<?php
namespace src\models;

use src\core\BaseModel;

class CodigoModel extends BaseModel
{
    // Propiedades privadas
    private $idCodigo;
    private $email;
    private $codigo;
    private $tipo;
    private $fechaExpiracion;
    private $fechaCreacion;


    // ==================== GETTERS ====================

    public function getIdCodigo()
    {
        return $this->idCodigo;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getCodigo()
    {
        return $this->codigo;
    }

    public function getTipo()
    {
        return $this->tipo;
    }

    public function getFechaExpiracion()
    {
        return $this->fechaExpiracion;
    }

    public function getFechaCreacion()
    {
        return $this->fechaCreacion;
    }

    // ==================== SETTERS ====================

    public function setIdCodigo($idCodigo)
    {
        $this->idCodigo = $idCodigo;
        return $this;
    }

    public function setEmail($email)
    {
        $this->email = $email;
        return $this;
    }

    public function setCodigo($codigo)
    {
        $this->codigo = $codigo;
        return $this;
    }

    public function setTipo($tipo)
    {
        $this->tipo = $tipo;
        return $this;
    }

    public function setFechaExpiracion($fechaExpiracion)
    {
        $this->fechaExpiracion = $fechaExpiracion;
        return $this;
    }

    public function setFechaCreacion($fechaCreacion)
    {
        $this->fechaCreacion = $fechaCreacion;
        return $this;
    }


    //Crear un código de recuperación usando las propiedades del modelo
     
    public function create()
    {
        $sql = 'INSERT INTO codigos (email, codigo, tipo, fecha_expiracion) 
                VALUES (:email, :codigo, :tipo, :fecha_expiracion)';

        $params = [
            ':email' => $this->getEmail(),
            ':codigo' => $this->getCodigo(),
            ':tipo' => $this->getTipo(),
            ':fecha_expiracion' => $this->getFechaExpiracion()
        ];

        return $this->executeQuery($sql, $params);
    }

    //Verificar si existe un código válido para un email y tipo específico
     
    public function findValidCodeByEmailAndType($email, $tipo)
    {
        $sql = 'SELECT * FROM codigos 
                WHERE email = :email 
                AND tipo = :tipo 
                AND fecha_expiracion > NOW()';

        $params = [
            ':email' => $email,
            ':tipo' => $tipo
        ];

        return $this->executeQuery($sql, $params, 'fetch');
    }

    //Verificar código de recuperación (devuelve email y código hasheado)
     
    public function verifyRecoveryCode($email)
    {
        $sql = "SELECT email, codigo FROM codigos 
                WHERE email = :email 
                AND tipo = 'recuperacion' 
                AND fecha_expiracion > NOW()";

        $params = [':email' => $email];

        return $this->executeQuery($sql, $params, 'fetch');
    }

    //Eliminar todos los códigos de un email y tipo específico
     
    public function deleteByEmailAndType()
    {
        $sql = 'DELETE FROM codigos WHERE email = :email AND tipo = :tipo';

        $params = [
            ':email' => $this->getEmail(),
            ':tipo' => $this->getTipo()
        ];

        return $this->executeQuery($sql, $params);
    }

    //Eliminar códigos expirados (mantenimiento)
     
    public function deleteExpiredCodes()
    {
        $sql = 'DELETE FROM codigos WHERE fecha_expiracion < NOW()';
        return $this->executeQuery($sql, []);
    }

    //Contar códigos activos de un usuario
     
    public function countActiveCodesByEmail($email)
    {
        $sql = 'SELECT COUNT(*) as total FROM codigos 
                WHERE email = :email 
                AND fecha_expiracion > NOW()';

        $params = [':email' => $email];
        $result = $this->executeQuery($sql, $params, 'fetch');

        return $result['total'] ?? 0;
    }

    //Obtener el último código creado para un email
     
    public function getLastCodeByEmail($email, $tipo = null)
    {
        $sql = 'SELECT * FROM codigos WHERE email = :email';
        $params = [':email' => $email];

        if ($tipo !== null) {
            $sql .= ' AND tipo = :tipo';
            $params[':tipo'] = $tipo;
        }

        $sql .= ' ORDER BY fecha_creacion DESC LIMIT 1';

        return $this->executeQuery($sql, $params, 'fetch');
    }

    //Verificar si un código ya existe (para evitar duplicados)
     
    public function codeExists($email, $tipo)
    {
        $sql = 'SELECT COUNT(*) as total FROM codigos 
                WHERE email = :email 
                AND tipo = :tipo 
                AND fecha_expiracion > NOW()';

        $params = [
            ':email' => $email,
            ':tipo' => $tipo
        ];

        $result = $this->executeQuery($sql, $params, 'fetch');
        return $result['total'] > 0;
    }

    //Actualizar fecha de expiración de un código existente
    public function updateExpiration($email, $tipo, $newExpiration)
    {
        $sql = 'UPDATE codigos 
                SET fecha_expiracion = :fecha_expiracion 
                WHERE email = :email 
                AND tipo = :tipo';

        $params = [
            ':fecha_expiracion' => $newExpiration,
            ':email' => $email,
            ':tipo' => $tipo
        ];

        return $this->executeQuery($sql, $params);
    }
}