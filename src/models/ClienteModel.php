<?php

namespace src\models;

use src\core\BaseModel;

class ClienteModel extends BaseModel
{
    // Propiedades privadas
    private $idCliente;
    private $nombre;
    private $apellidoPaterno;
    private $apellidoMaterno;
    private $rfc;
    private $calle;
    private $numero;
    private $colonia;
    private $municipio;
    private $estado;
    private $cp;
    private $telefono;
    private $email;
    private $password;


    // ==================== GETTERS ====================

    public function getIdCliente()
    {
        return $this->idCliente;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getApellidoPaterno()
    {
        return $this->apellidoPaterno;
    }

    public function getApellidoMaterno()
    {
        return $this->apellidoMaterno;
    }

    public function getRfc()
    {
        return $this->rfc;
    }

    public function getCalle()
    {
        return $this->calle;
    }

    public function getNumero()
    {
        return $this->numero;
    }

    public function getColonia()
    {
        return $this->colonia;
    }

    public function getMunicipio()
    {
        return $this->municipio;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function getCp()
    {
        return $this->cp;
    }

    public function getTelefono()
    {
        return $this->telefono;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getPassword()
    {
        return $this->password;
    }

    // ==================== SETTERS ====================

    public function setIdCliente($idCliente)
    {
        $this->idCliente = $idCliente;
        return $this;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function setApellidoPaterno($apellidoPaterno)
    {
        $this->apellidoPaterno = $apellidoPaterno;
        return $this;
    }

    public function setApellidoMaterno($apellidoMaterno)
    {
        $this->apellidoMaterno = $apellidoMaterno;
        return $this;
    }

    public function setRfc($rfc)
    {
        $this->rfc = $rfc;
        return $this;
    }

    public function setCalle($calle)
    {
        $this->calle = $calle;
        return $this;
    }

    public function setNumero($numero)
    {
        $this->numero = $numero;
        return $this;
    }

    public function setColonia($colonia)
    {
        $this->colonia = $colonia;
        return $this;
    }

    public function setMunicipio($municipio)
    {
        $this->municipio = $municipio;
        return $this;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
        return $this;
    }

    public function setCp($cp)
    {
        $this->cp = $cp;
        return $this;
    }

    public function setTelefono($telefono)
    {
        $this->telefono = $telefono;
        return $this;
    }

    public function setEmail($email)
    {
        $this->email = $email;
        return $this;
    }

    public function setPassword($password)
    {
        $this->password = $password;
        return $this;
    }




   //funcion para crear un nuevo cliente
    public function create()
    {
        // Inicia el array de parámetros
        $params = [
            ':nombre' => $this->getNombre(),
            ':apellidoPaterno' => $this->getApellidoPaterno(),
            ':apellidoMaterno' => $this->getApellidoMaterno(),
            ':calle' => $this->getCalle(),
            ':numero' => $this->getNumero(),
            ':colonia' => $this->getColonia(),
            ':municipio' => $this->getMunicipio(),
            ':estado' => $this->getEstado(),
            ':cp' => $this->getCp(),
            ':telefono' => $this->getTelefono(),
            ':email' => $this->getEmail(),
            ':rfc' => $this->getRfc()
        ];

        $sql = "INSERT INTO clientes (
        nombre, apellidoPaterno, apellidoMaterno, rfc, calle, numero, colonia, municipio, estado, cp, telefono, email) VALUES (
        :nombre, :apellidoPaterno, :apellidoMaterno, :rfc, :calle, :numero, :colonia, :municipio, :estado, :cp, :telefono, :email);";



        // Ejecutar la consulta con los parámetros
        return $this->executeQuery($sql, $params);
    }



   //funcion para actualizar un cliente existente
    public function update()
    {
        $sql = 'UPDATE clientes SET
                nombre = :nombre,
                apellidoPaterno = :apellidoPaterno,
                apellidoMaterno = :apellidoMaterno,
                rfc = :rfc,
                calle = :calle,
                numero = :numero,
                colonia = :colonia,
                municipio = :municipio,
                estado = :estado,
                cp = :cp,
                telefono = :telefono,
                email = :email
                WHERE idCliente = :idCliente';

        $params = [
            ':idCliente' => $this->getIdCliente(),
            ':nombre' => $this->getNombre(),
            ':apellidoPaterno' => $this->getApellidoPaterno(),
            ':apellidoMaterno' => $this->getApellidoMaterno(),
            ':rfc' => $this->getRfc(),
            ':calle' => $this->getCalle(),
            ':numero' => $this->getNumero(),
            ':colonia' => $this->getColonia(),
            ':municipio' => $this->getMunicipio(),
            ':estado' => $this->getEstado(),
            ':cp' => $this->getCp(),
            ':telefono' => $this->getTelefono(),
            ':email' => $this->getEmail()
        ];

        return $this->executeQuery($sql, $params);
    }


    //funcion para eliminar un cliente existente
    public function delete()
    {
        try {
            $sql = 'DELETE FROM clientes WHERE idCliente = :id';
            $params = [':id' => $this->getIdCliente()];
            $resultado_consulta = $this->ejecutarConsulta($sql, $params);
            if ($resultado_consulta > 0) {
                return [
                    'estatus' => true,
                    'mensaje' => 'El cliente se ha eliminado!'
                ];
            } else {
                return [
                    'estatus' => false,
                    'mensaje' => 'El cliente no se pudo eliminar'
                ];
            }
        } catch (\PDOException $e) {
            // Verificar si es error de clave foránea
            if ($e->getCode() == '23000') {
                return [
                    'estatus' => false,
                    'mensaje' => 'No se puede eliminar el cliente porque tiene registros asociados con ventas de productos.'
                ];
            } else {
                // Otro tipo de error de base de datos
                return [
                    'estatus' => false,
                    'mensaje' => 'Error al intentar eliminar el cliente'
                ];
            }
        } catch (\Exception $e) {
            // Cualquier otro error inesperado
            return [
                'estatus' => false,
                'mensaje' => 'Ocurrió un error inesperado al eliminar el cliente.'
            ];
        }


    }


    //verificar si el cliente existe en la base de datos por email
    public function verificarCliente($email)
    {
        $sql = 'SELECT * FROM clientes WHERE email = :email';
        $params = [':email' => $email];
        return $this->executeQuery($sql, $params, "fetch");
    }

    //Verificar si existe otro cliente con el mismo email
     
    public function emailExisteEnOtroCliente($email, $idCliente)
    {
        $sql = 'SELECT idCliente 
            FROM clientes 
            WHERE email = :email 
            AND idCliente != :idCliente';

        $params = [
            ':email' => $email,
            ':idCliente' => $idCliente
        ];

        return $this->executeQuery($sql, $params, "fetch");
    }


}