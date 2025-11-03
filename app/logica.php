<?php
session_start();

require_once "../database/Conexion.php";

// login de acceso
if (isset($_POST['login'])) {
    # realiza el proceso de login

    if (isset($_POST['name']) && $_POST['password']) {
        $login = $_POST['name'];
        $Password = $_POST['password'];

        login([
            'name' => $login,
            'password' => $Password
        ]);
    } else {
        $_SESSION['error'] = 'Ingrese sus credenciales';
        header("Location:../view/login.php");
    }
}

// registrar nuevos usuarios
if (isset($_POST['registrate'])) {
    // crear las variables para los datos a enviar
    $Name = $_POST['name'] ?? '';
    $Email = $_POST['email'];
    $Password = $_POST['password'];
    $Rol = $_POST['rol'];

    $respuesta = saveUser([
        'name' => $Name,
        'email' => $Email,
        'password' => password_hash($Password, PASSWORD_BCRYPT),
        'rol' => $Rol
    ]);

    $Mensaje = $respuesta ? 'usuario registrado' : 'error al registrar usuario';

    $_SESSION['mensaje'] = $Mensaje;

    header("Location:../view/registrate.php");
}

/**
 * Método para registrar usuario
 */
function saveUser(array $datos)
{
    try {
        $Conex = new Conexion;

        $MiConexion = $Conex->getConecction();

        $Conex->pps = $MiConexion->prepare(
            "INSERT INTO usuarios (name, email, password, rol) VALUES (:name, :email, :password, :rol)"
        );

        $Conex->pps->bindParam(":name", $datos['name']);
        $Conex->pps->bindParam(":email", $datos['email']);
        $Conex->pps->bindParam(":password", $datos['password']);
        $Conex->pps->bindParam(":rol", $datos['rol']);

        return $Conex->pps->execute(); // retorna 1 si se ejecutó correctamente, 0 si hubo errores# code...
    } catch (\Throwable $e) {
        echo $e->getMessage();
    } finally {
        $Conex->closeDataBase();
    }
}

/**
 * Método para realizar el login al sistema
 */
function login(array $credenciales)
{
    // consultar a la base de datos
    $conex = new Conexion;

    $Usuario = ConsultarUsuario($conex, [
        'name' => $credenciales['name']
    ]);

    if (count($Usuario) > 0) {
        $UserName = $Usuario[0]['name'];
        $Email = $Usuario[0]['email'];

        $HashPassword = $Usuario[0]['password'];

        if ($UserName === $credenciales['name'] or $Email === $credenciales['name']) {
            // hacemos la verificación del password

            if (password_verify($credenciales['password'], $HashPassword)) {
                header("Location:../view/dashboard.php");
            } else {
                $_SESSION['error'] = 'Error en password';
                header("Location:../view/login.php");
            }
        } else {
            $_SESSION['error'] = 'Error en el nombre de usuario';
            header("Location:../view/login.php");
        }
    } else {
        $_SESSION['error'] = 'Error, no existe ese usuario';
        header("Location:../view/login.php");
    }
}

// consultamos al usuario
function ConsultarUsuario($conexion, array $dataConsulta)
{
    try {

        $MiConexion = $conexion->getConecction();

        $consulta = "SELECT * FROM usuarios WHERE name = :name OR email = :email";

        $conexion->pps = $MiConexion->prepare($consulta);

        $conexion->pps->bindParam(":name", $dataConsulta['name']);
        $conexion->pps->bindParam(":email", $dataConsulta['name']);

        $conexion->pps->execute();

        return $conexion->pps->fetchAll();
    } catch (\Throwable $e) {
        echo $e->getMessage();
    } finally {
        $conexion->closeDataBase();
    }
}

// Proceso de logout
if (isset($_POST['logout'])) {
    session_start();
    session_destroy();
    header("Location:../view/login.php");
}