<?php
class UsuarioController extends Controller
{
    public function __construct()
    {
        $this->requirePermiso('USUARIOS_GESTIONAR');
    }

    public function index()
    {
        $this->render('usuarios/index', ['usuarios' => Usuario::todos()]);
    }

    public function form()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $this->render('usuarios/form', [
            'usuario' => $id ? Usuario::buscar($id) : null,
            'roles'   => Rol::todos(),
            'errores' => [],
        ]);
    }

    public function guardar()
    {
        $this->soloPost();

        $id       = (int) ($_POST['id_usuario'] ?? 0);
        $nombre   = trim($_POST['nombre'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $idRol    = (int) ($_POST['id_rol'] ?? 0);
        $activo   = isset($_POST['activo']) ? 1 : 0;

        // Validaciones
        $errores = [];
        if ($nombre === '') {
            $errores[] = 'El nombre es obligatorio.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El correo no es válido.';
        }
        if (!Rol::buscar($idRol)) {
            $errores[] = 'Debe seleccionar un rol.';
        }
        if (!$id && $password === '') {
            $errores[] = 'La contraseña es obligatoria para un usuario nuevo.';
        }
        if ($password !== '' && strlen($password) < 6) {
            $errores[] = 'La contraseña debe tener al menos 6 caracteres.';
        }
        $otro = Usuario::buscarPorEmail($email);
        if ($otro && (int) $otro['id_usuario'] !== $id) {
            $errores[] = 'Ya existe un usuario con ese correo.';
        }
        if ($id === (int) $_SESSION['usuario']['id'] && !$activo) {
            $errores[] = 'No puede desactivar su propio usuario.';
        }

        if ($errores) {
            $this->render('usuarios/form', [
                'usuario' => ['id_usuario' => $id, 'nombre' => $nombre, 'email' => $email,
                              'id_rol' => $idRol, 'activo' => $activo],
                'roles'   => Rol::todos(),
                'errores' => $errores,
            ]);
            return;
        }

        if ($id) {
            Usuario::actualizar($id, $nombre, $email, $password, $idRol, $activo);
            $this->flash('Usuario actualizado.');
        } else {
            Usuario::crear($nombre, $email, $password, $idRol, $activo);
            $this->flash('Usuario creado.');
        }
        $this->redirect('usuario');
    }

    public function eliminar()
    {
        $this->soloPost();
        $id = (int) ($_POST['id'] ?? 0);

        if ($id === (int) $_SESSION['usuario']['id']) {
            $this->flash('No puede eliminar su propio usuario.', 'error');
        } else {
            try {
                Usuario::eliminar($id);
                $this->flash('Usuario eliminado.');
            } catch (PDOException $ex) {
                // La clave foránea impide borrar usuarios con pedidos
                $this->flash('No se puede eliminar: el usuario tiene pedidos asociados. Desactívelo.', 'error');
            }
        }
        $this->redirect('usuario');
    }
}