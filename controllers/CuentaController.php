<?php

class CuentaController extends Controller
{
    private Cuenta $modelo;

    public function __construct()
    {
        $this->modelo = new Cuenta(Database::getInstancia()->getConexion());
    }

    // Formulario de registro (público)
    public function registro()
    {
        if (!empty($_SESSION['usuario'])) {
            $this->ir('cuenta');
        }

        $nombre = '';
        $email = '';
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim((string) ($_POST['nombre'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $clave = (string) ($_POST['clave'] ?? '');
            $clave2 = (string) ($_POST['clave2'] ?? '');

            $errores = $this->validarDatos($nombre, $email, null);
            $errores = array_merge($errores, $this->validarClave($clave, $clave2));

            $idRol = $this->modelo->idRolCliente();
            if ($idRol === null) {
                $errores[] = 'El registro no está disponible en este momento.';
            }

            if (!$errores) {
                $this->modelo->crear(
                    $nombre,
                    $email,
                    password_hash($clave, PASSWORD_DEFAULT),
                    $idRol
                );
                $this->aviso('ok', 'Cuenta creada. Ya puedes iniciar sesión.');
                $this->ir('auth', 'login');
            }
        }

        $this->render('cuenta/registro', [
            'nombre' => $nombre,
            'email' => $email,
            'errores' => $errores,
        ]);
    }

    // Mis datos
    public function index()
    {
        $usuario = $this->usuarioActual();

        $this->render('cuenta/index', [
            'nombre' => $usuario['nombre'],
            'email' => $usuario['email'],
            'errores' => [],
            'esCliente' => $this->esCliente($usuario),
        ]);
    }

    public function guardar()
    {
        $usuario = $this->usuarioActual();
        $this->soloPost();

        $nombre = trim((string) ($_POST['nombre'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $nueva = (string) ($_POST['clave'] ?? '');
        $nueva2 = (string) ($_POST['clave2'] ?? '');
        $actual = (string) ($_POST['clave_actual'] ?? '');

        $errores = $this->validarDatos($nombre, $email, (int) $usuario['id_usuario']);
        if ($nueva !== '') {
            $errores = array_merge($errores, $this->validarClave($nueva, $nueva2));
        }
        if (!password_verify($actual, $usuario['password_hash'])) {
            $errores[] = 'La contraseña actual no es correcta.';
        }

        if ($errores) {
            $this->render('cuenta/index', [
                'nombre' => $nombre,
                'email' => $email,
                'errores' => $errores,
                'esCliente' => $this->esCliente($usuario),
            ]);
            return;
        }

        $hash = $nueva !== '' ? password_hash($nueva, PASSWORD_DEFAULT) : null;
        $this->modelo->actualizar((int) $usuario['id_usuario'], $nombre, $email, $hash);

        $_SESSION['usuario']['nombre'] = $nombre;
        $this->aviso('ok', 'Datos actualizados.');
        $this->ir('cuenta');
    }

    public function eliminar()
    {
        $usuario = $this->usuarioActual();
        $this->soloPost();

        if (!$this->esCliente($usuario)) {
            $this->aviso('error', 'Esta cuenta solo puede eliminarla un administrador.');
            $this->ir('cuenta');
        }

        if (!password_verify((string) ($_POST['clave_actual'] ?? ''), $usuario['password_hash'])) {
            $this->aviso('error', 'La contraseña no es correcta. La cuenta no se eliminó.');
            $this->ir('cuenta');
        }

        $this->modelo->eliminar((int) $usuario['id_usuario']);

        $_SESSION = [];
        session_destroy();
        $this->ir('inicio');
    }

    // --- Ayudas privadas (no accesibles desde la URL) ---

    private function usuarioActual(): array
    {
        $s = $_SESSION['usuario'] ?? null;
        $id = $s['id_usuario'] ?? $s['id'] ?? null;
        $usuario = $id === null ? null : $this->modelo->buscar((int) $id);

        if ($usuario === null) {
            $this->ir('auth', 'login');
        }

        return $usuario;
    }

    private function esCliente(array $usuario): bool
    {
        return (int) $usuario['id_rol'] === $this->modelo->idRolCliente();
    }

    private function validarDatos(string $nombre, string $email, ?int $idPropio): array
    {
        $errores = [];

        if ($nombre === '' || mb_strlen($nombre) > 100) {
            $errores[] = 'Escribe tu nombre (máximo 100 caracteres).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) {
            $errores[] = 'Escribe un correo válido.';
        } elseif ($this->modelo->emailEnUso($email, $idPropio)) {
            $errores[] = 'Ese correo ya está registrado.';
        }

        return $errores;
    }

    private function validarClave(string $clave, string $clave2): array
    {
        $errores = [];

        if (strlen($clave) < 8) {
            $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
        }
        if ($clave !== $clave2) {
            $errores[] = 'Las contraseñas no coinciden.';
        }

        return $errores;
    }

    protected function soloPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->ir('cuenta');
        }
    }

    private function aviso(string $tipo, string $msg): void
    {
        $_SESSION['flash'] = ['tipo' => $tipo, 'msg' => $msg];
    }

    private function ir(string $c, string $a = 'index'): void
    {
        header('Location: ' . url($c, $a));
        exit;
    }
}