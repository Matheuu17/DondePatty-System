<?php
require_once "../modelo/modeloConexion.php";
require_once "../modelo/modeloUsuario.php"; // Nuevo modelo
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    try {
        $usuarioModelo = new ModeloUsuario();
        $user = $usuarioModelo->autenticar($username, $password);
        
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id'] = $user['role_id']; // Solo role_id
            
            // Redirección por rol (lógica de controlador)
            switch($user['role_id']) {
                case 1: header('Location: ../vista/vistaAdministrador.php'); break;
                case 2: header('Location: ../vista/vistaCocinero.php'); break;
                case 3: header('Location: ../vista/vistaCajero.php'); break;
                case 4: header('Location: ../vista/vistaAlmacenero.php'); break;
                case 5: header('Location: ../vista/vistaMesero.php'); break;
                case 6: header('Location: ../vista/vistaCliente.php'); break;
                default: $_SESSION['error'] = 'Rol no autorizado'; 
                         header('Location: ../vista/login.php'); break;
            }
            exit();
        } else {
            $_SESSION['error'] = 'Credenciales incorrectas';
            header('Location: ../index.php');
        }
    } catch (Exception $e) {
        $_SESSION['error'] = 'Error del sistema';
        header('Location: ../index.php');
    }
}
?>
