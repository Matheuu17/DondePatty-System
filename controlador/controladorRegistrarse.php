<?php
require_once "../modelo/modeloUsuario.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $modeloUsuario = new ModeloUsuario();
    
    try {
        // PASO 1: Registrar usuario con role_id = 6 fijo
            $datosUsuario = [
            'username' => $username,
            'password' => $password,
            'role_id'  => 6
        ];
        $ok = $modeloUsuario->registrar($datosUsuario);

        
        if ($ok) {
            echo "<script>
                    alert('Usuario registrado correctamente como CLIENTE.');
                    window.location.href = '../index.php';
                  </script>";
        } else {
            echo "<script>
                    alert('No se pudo registrar el usuario. Verifica username único.');
                    window.location.href = '../vista/vistaRegistrarse.php';
                  </script>";
        }
    } catch (Throwable $th) {
        echo "<script>
                alert('Error: ' . $th->getMessage());
                window.location.href = '../vista/vistaRegistrarse.php';
              </script>";
    }
}
