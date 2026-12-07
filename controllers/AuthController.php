<?php
class AuthController extends Controller
{
    public function login()
    {
        if (!empty($_SESSION['usuario'])) {
            $this->redirect('home');
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $u = Usuario::buscarPorEmail(trim($_POST['email'] ?? ''));

            if ($u && $u['activo'] && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['usuario'] = [
                    'id'     => $u['id_usuario'],
                    'nombre' => $u['nombre'],
                    'id_rol' => $u['id_rol'],
                ];
                $this->redirect('home');
            }
            $error = 'Correo o contraseña incorrectos.';
        }

        require __DIR__ . '/../views/auth/login.php';   // sin layout
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
        $this->redirect('auth', 'login');
    }
}