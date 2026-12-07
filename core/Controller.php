<?php
abstract class Controller
{
    // Carga una vista dentro del layout y le pasa los datos
    protected function render($vista, $datos = [])
    {
        extract($datos);
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/' . $vista . '.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    protected function redirect($c, $a = 'index')
    {
        header('Location: ' . url($c, $a));
        exit;
    }

    // Exige sesión iniciada y refresca rol y permisos desde la BD
    protected function requireLogin()
    {
        if (empty($_SESSION['usuario'])) {
            $this->redirect('auth', 'login');
        }
        $u = Usuario::buscar($_SESSION['usuario']['id']);
        if (!$u || !$u['activo']) {
            $_SESSION = [];
            $this->redirect('auth', 'login');
        }
        $_SESSION['usuario']['nombre'] = $u['nombre'];
        $_SESSION['usuario']['id_rol'] = $u['id_rol'];
        $_SESSION['permisos'] = Rol::codigosPermisos($u['id_rol']);
    }

    // Exige además un permiso concreto
    protected function requirePermiso($codigo)
    {
        $this->requireLogin();
        if (!puede($codigo)) {
            http_response_code(403);
            $this->render('home/denegado');
            exit;
        }
    }

    protected function flash($msg, $tipo = 'ok')
    {
        $_SESSION['flash'] = ['msg' => $msg, 'tipo' => $tipo];
    }

    protected function soloPost()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método no permitido');
        }
    }
}