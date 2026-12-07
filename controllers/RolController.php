<?php
class RolController extends Controller
{
    public function __construct()
    {
        $this->requirePermiso('ROLES_GESTIONAR');
    }

    public function index()
    {
        $this->render('roles/index', ['roles' => Rol::todos()]);
    }

    public function form()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $this->render('roles/form', [
            'rol'      => $id ? Rol::buscar($id) : null,
            'permisos' => Permiso::todos(),
            'marcados' => $id ? Rol::idsPermisos($id) : [],
            'errores'  => [],
        ]);
    }

    public function guardar()
    {
        $this->soloPost();

        $id          = (int) ($_POST['id_rol'] ?? 0);
        $nombre      = strtoupper(trim($_POST['nombre'] ?? ''));
        $descripcion = trim($_POST['descripcion'] ?? '');
        $marcados    = array_map('intval', $_POST['permisos'] ?? []);

        $errores = [];
        if ($nombre === '') {
            $errores[] = 'El nombre es obligatorio.';
        }

        if (!$errores) {
            try {
                Rol::guardar($id, $nombre, $descripcion, $marcados);
                $this->flash($id ? 'Rol actualizado.' : 'Rol creado.');
                $this->redirect('rol');
            } catch (PDOException $ex) {
                $errores[] = 'No se pudo guardar. Revise que no exista otro rol con ese nombre.';
            }
        }

        $this->render('roles/form', [
            'rol'      => ['id_rol' => $id, 'nombre' => $nombre, 'descripcion' => $descripcion],
            'permisos' => Permiso::todos(),
            'marcados' => $marcados,
            'errores'  => $errores,
        ]);
    }

    public function eliminar()
    {
        $this->soloPost();
        try {
            Rol::eliminar((int) ($_POST['id'] ?? 0));
            $this->flash('Rol eliminado.');
        } catch (PDOException $ex) {
            $this->flash('No se puede eliminar: hay usuarios con este rol.', 'error');
        }
        $this->redirect('rol');
    }
}