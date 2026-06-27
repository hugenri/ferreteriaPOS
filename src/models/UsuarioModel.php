<?php

namespace src\models;

use src\core\BaseModel;

class UsuarioModel extends BaseModel
{
    // Propiedades privadas
    private $idUsuario;
    private $nombre;
    private $apellidoPaterno;
    private $apellidoMaterno;
    private $email;
    private $password;
    private $perfil;
    private $foto;
    private $estatus;
    private $ultimoLogin;



    // ==================== getters ====================

    public function getIdUsuario()
    {
        return $this->idUsuario;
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

    public function getEmail()
    {
        return $this->email;
    }

    public function getPassword()
    {
        return $this->password;
    }

    public function getPerfil()
    {
        return $this->perfil;
    }

    public function getFoto()
    {
        return $this->foto;
    }

    public function getEstatus()
    {
        return $this->estatus;
    }

    public function getUltimoLogin()
    {
        return $this->ultimoLogin;
    }

    // ==================== setters ====================

    public function setIdUsuario($idUsuario)
    {
        $this->idUsuario = $idUsuario;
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

    public function setPerfil($perfil)
    {
        $this->perfil = $perfil;
        return $this;
    }

    public function setFoto($foto)
    {
        $this->foto = $foto;
        return $this;
    }

    public function setEstatus($estatus)
    {
        $this->estatus = $estatus;
        return $this;
    }

    public function setUltimoLogin($ultimoLogin)
    {
        $this->ultimoLogin = $ultimoLogin;
        return $this;
    }





    //Método para crear un nuevo usuario
     
    public function create()
    {
        $sql = 'INSERT INTO usuarios (nombre, apellidoPaterno, apellidoMaterno, email, password, perfil, foto, estatus)
                VALUES (:nombre, :apellidoPaterno, :apellidoMaterno, :email, :password, :perfil, :foto, :estatus)';

        $params = [
            ':nombre' => $this->nombre,
            ':apellidoPaterno' => $this->apellidoPaterno,
            ':apellidoMaterno' => $this->apellidoMaterno,
            ':email' => $this->email,
            ':password' => $this->password,
            ':perfil' => $this->perfil,
            ':foto' => $this->foto,
            ':estatus' => $this->estatus
        ];

        return $this->executeQuery($sql, $params);
    }

    public function show()
    {
        $columns = [
            'idUsuario',
            'nombre',
            'apellidoPaterno',
            'apellidoMaterno',
            'email',
            'perfil',
            'estatus',
            'ultimoLogin'
        ];
        $table = "usuarios";
        $idUsuario = 'idUsuario';

        return [
            'columns' => $columns,
            'table' => $table,
            'idUsuario' => $idUsuario
        ];
    }

    //Actualizar usuario 
     
    public function update()
    {
        $idUsuario = $this->getIdUsuario();
        // Obtener el perfil del usuario que se quiere modificar
        $administrador_modificable = $this->verificarModificacionAdministrador($idUsuario);

        // Si es administrador, verificar si es el único
        if ($this->getPerfil() !== 'administrador' && !$administrador_modificable) {
            return [
                'estatus' => false,
                'mensaje' => 'No se puede realizar la acción porque el sistema debe contar con al menos otro administrador activo.'
            ];
        }
        $sql = 'UPDATE usuarios 
                SET nombre = :nombre, 
                    apellidoPaterno = :apellidoPaterno, 
                    apellidoMaterno = :apellidoMaterno, 
                    email = :email,
                    perfil = :perfil';

        $params = [
            ':nombre' => $this->nombre,
            ':apellidoPaterno' => $this->apellidoPaterno,
            ':apellidoMaterno' => $this->apellidoMaterno,
            ':email' => $this->email,
            ':perfil' => $this->perfil,
            ':idUsuario' => $this->idUsuario
        ];

        // Si hay password, agregarlo a la consulta
        if (!empty($this->password)) {
            $sql .= ', password = :password';
            $params[':password'] = $this->password;
        }

        $sql .= ' WHERE idUsuario = :idUsuario';

        $resultado_consulta = $this->executeQuery($sql, $params);
        if ($resultado_consulta > 0) {
            return [
                'estatus' => true,
                'mensaje' => 'Datos del usuario actualizados con éxito!'
            ];
        } else {
            return [
                'estatus' => false,
                'mensaje' => 'No hubo cambios en el registro, los datos enviados son los mismos.'
            ];
        }
    }

    //Actualizar contraseña de un usuario
     
    public function updatePassword()
    {

        $sql = 'UPDATE usuarios SET password = :password WHERE email = :email';
        $params = [
            ':password' => $this->getPassword(),
            ':email' => $this->getEmail()
        ];
        return $this->executeQuery($sql, $params);
    }

    //Eliminar usuario por ID
     
    public function delete()
    {
        try {

            $idUsuario = $this->getIdUsuario();

            // Obtener el perfil del usuario que se quiere eliminar
            $administrador_modificable = $this->verificarModificacionAdministrador($idUsuario);

            // Si es administrador, verificar si es el único
            if (!$administrador_modificable) {
                return [
                    'estatus' => false,
                    'mensaje' => 'No se puede realizar la acción porque el sistema debe contar con al menos otro administrador activo.'
                ];
            }


            $sql = 'DELETE FROM usuarios WHERE idUsuario = :id';
            $params = [':id' => $idUsuario];
            $resultado_consulta = $this->ejecutarConsulta($sql, $params);

            if ($resultado_consulta > 0) {
                return [
                    'estatus' => true,
                    'mensaje' => 'El usuario se ha eliminado!'
                ];
            } else {
                return [
                    'estatus' => false,
                    'mensaje' => 'El usuario no se pudo eliminar'
                ];
            }
        } catch (\PDOException $e) {
            // Verificar si es error de clave foránea
            if ($e->getCode() == '23000') {
                return [
                    'estatus' => false,
                    'mensaje' => 'No se puede eliminar el usuario porque tiene registros asociados (por ejemplo, compras o ventas).'
                ];
            } else {
                // Otro tipo de error de base de datos
                return [
                    'estatus' => false,
                    'mensaje' => 'Error al intentar eliminar el usuario'
                ];
            }
        } catch (\Exception $e) {
            // Cualquier otro error inesperado
            return [
                'estatus' => false,
                'mensaje' => 'Ocurrió un error inesperado al eliminar el usuario.'
            ];
        }

    }


    //Obtener usuario por email
     
    public function getUser()
    {
        $sql = 'SELECT * FROM usuarios WHERE email = :email';
        $params = [':email' => $this->getEmail()];
        return $this->executeQuery($sql, $params, 'fetch');
    }

    //Cambiar estatus de un usuario
     
    public function updateStatus()
    {

        $idUsuario = $this->getIdUsuario();

        // Obtener el perfil del usuario que se quiere eliminar
        $administrador_modificable = $this->verificarModificacionAdministrador($idUsuario);

        // Si es administrador, verificar si es el único
        if (!$administrador_modificable) {
            return [
                'estatus' => false,
                'mensaje' => 'No se puede realizar la acción porque el sistema debe contar con al menos otro administrador activo.'
            ];
        }

        $sql = 'UPDATE usuarios SET estatus = :estatus WHERE idUsuario = :id';
        $params = [
            ':estatus' => $this->getEstatus(),
            ':id' => $this->getIdUsuario()
        ];
        $resultado_consulta = $this->executeQuery($sql, $params);

        if ($resultado_consulta > 0) {
            return [
                'estatus' => true,
                'newStatus' => $this->getEstatus(),
                'mensaje' => 'El estatus del usuario ha cambiado a: ' . $this->getEstatus()
            ];
        } else {
            return [
                'estatus' => false,
                'mensaje' => 'El estatus no se actualizó'
            ];
        }
    }

    //Actualizar último login
     
    public function updateLastLogin()
    {
        $sql = 'UPDATE usuarios SET ultimoLogin = NOW() WHERE idUsuario = :idUsuario';
        $params = [':idUsuario' => $this->getIdUsuario()];
        return $this->executeQuery($sql, $params);
    }

    //Obtener todos los usuarios activos
     
    public function getAllActive()
    {
        $sql = "SELECT idUsuario, CONCAT(nombre, ' ', apellidoPaterno, ' ', apellidoMaterno) AS nombreCompleto 
                FROM usuarios 
                WHERE estatus = 'activo'";
        return $this->executeQuery($sql, [], 'fetchAll');
    }

    //Verificar si existe un usuario activo por email
    public function existsActiveUserByEmail($email)
    {
        $sql = "SELECT COUNT(*) as total FROM usuarios WHERE email = :email AND estatus = 'activo'";
        $params = [':email' => $email];
        $result = $this->executeQuery($sql, $params, 'fetch');
        return $result['total'] > 0;
    }

   

    public function existsByEmail($email)
    {
        $sql = "SELECT COUNT(*) as total FROM usuarios WHERE email = :email";
        $params = [':email' => $email];
        $result = $this->executeQuery($sql, $params, 'fetch');
        return $result['total'] > 0;
    }

    //Verificar si el email ya existe en otro usuario diferente
     
    public function existsByEmailExcludingId($email, $idUsuario)
    {
        $sql = "SELECT COUNT(*) as total FROM usuarios WHERE email = :email AND idUsuario != :idUsuario";
        $params = [
            ':email' => $email,
            ':idUsuario' => $idUsuario
        ];
        $result = $this->executeQuery($sql, $params, 'fetch');
        return $result['total'] > 0;
    }

    //Valida que una acción no deje al sistema sin administradores activos
    //Aplica para eliminar, desactivar o cambiar rol
    public function verificarModificacionAdministrador($idUsuario)
    {
        try {
            $sql = 'SELECT perfil, estatus
                FROM usuarios
                WHERE idUsuario = :id';

            $usuario = $this->ejecutarConsulta($sql, [':id' => $idUsuario], 'fetch');

            // Usuario no existe
            if (!$usuario) {
                return false;
            }

            // Si NO es administrador o NO está activo, no hay restricción
            if (
                !in_array(strtolower($usuario['perfil']), ['administrador', 'admin']) ||
                $usuario['estatus'] !== 'activo'
            ) {
                return true;
            }

            // Es admin activo validar que quede otro admin activo
            $sql = 'SELECT COUNT(*) AS total
                FROM usuarios
                WHERE perfil IN ("administrador", "admin")
                AND estatus = "activo"
                AND idUsuario != :id';

            $resultado = $this->ejecutarConsulta($sql, [':id' => $idUsuario], 'fetch');

            return ((int) $resultado['total'] >= 1);

        } catch (\Exception $e) {
            return false;
        }
    }

   //obtener los intentos de login fallidos por email e ip   
    public function getIntentos($email, $ip)
    {
        $sql = "SELECT * FROM login_intentos WHERE email = :email AND ip = :ip LIMIT 1";
        $tesultado_consulta = $this->executeQuery($sql, [
            ':email' => $email,
            ':ip' => $ip
        ], 'fetch');

        return $tesultado_consulta ? $tesultado_consulta : null;
    }

    //Registrar un intento fallido de login

    public function registrarIntentoFallido($email, $ip)
    {
        $registro = $this->getIntentos($email, $ip);

        if ($registro) {
            $intentos = $registro['intentos'] + 1;
            $bloqueadoHasta = null;

            if ($intentos >= 3) {
                $bloqueadoHasta = date('Y-m-d H:i:s', strtotime('+3 minutes'));
                $intentos = 0; // reinicia después de bloquear
            }

            $sql = "UPDATE login_intentos 
                SET intentos = :intentos, bloqueadoHasta = :bloqueadoHasta, ultimoIntento = NOW()
                WHERE id = :id";

            $resultado_consulta = $this->executeQuery($sql, [
                ':intentos' => $intentos,
                ':bloqueadoHasta' => $bloqueadoHasta,
                ':id' => $registro['id']
            ]);

            return $resultado_consulta;

        } else {
            $sql = "INSERT INTO login_intentos (email, ip, intentos, ultimoIntento)
                VALUES (:email, :ip, 1, NOW())";

            $resultado_consulta = $this->executeQuery($sql, [
                ':email' => $email,
                ':ip' => $ip
            ]);

            return $resultado_consulta;
        }
    }
     
    //Limpiar los intentos de login fallidos después de un login exitoso
    public function limpiarIntentos($email, $ip)
    {
        $sql = "DELETE FROM login_intentos WHERE email = :email AND ip = :ip";
        $resultado_consulta = $this->executeQuery($sql, [
            ':email' => $email,
            ':ip' => $ip
        ]);
        return $resultado_consulta;
    }


}