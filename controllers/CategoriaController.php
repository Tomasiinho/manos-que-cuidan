<?php

class CategoriaController extends Controller
{
    private Categoria $modelo;

    public function __construct()
    {
        $this->requirePermiso('CATEGORIAS_GESTIONAR');

        $pdo = Database::getInstancia()->getConexion();
        $this->modelo = new Categoria($pdo);
    }

    public function index()
    {
        $this->render('categorias/index', [
            'categorias' => $this->modelo->listar(),
            'csrf' => $this->token(),
        ]);
    }

    public function form()
    {
        $categoria = null;

        if (isset($_GET['id'])) {
            $id = filter_var($_GET['id'], FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1],
            ]);

            if ($id === false || !($categoria = $this->modelo->buscar($id))) {
                http_response_code(404);
                exit('Categoría no encontrada.');
            }
        }

        $this->mostrarForm($categoria);
    }

    public function guardar()
    {
        $this->validarPost();

        $id = $this->idPost(0);
        $nombre = is_string($_POST['nombre'] ?? null)
            ? trim($_POST['nombre'])
            : '';

        if ($id > 0 && !$this->modelo->buscar($id)) {
            http_response_code(404);
            exit('Categoría no encontrada.');
        }

        $datos = ['id_categoria' => $id, 'nombre' => $nombre];

        if ($nombre === '') {
            $this->mostrarForm($datos, ['El nombre es obligatorio.']);
            return;
        }

        try {
            if ($id > 0) {
                $this->modelo->editar($id, $nombre);
                $this->flash('Categoría actualizada.');
            } else {
                $this->modelo->crear($nombre);
                $this->flash('Categoría creada.');
            }
        } catch (PDOException $ex) {
            $codigo = (int) ($ex->errorInfo[1] ?? 0);

            if ($codigo === 1062) {
                $this->mostrarForm($datos, ['Ya existe una categoría con ese nombre.']);
                return;
            }

            if ($codigo === 1406) {
                $this->mostrarForm($datos, ['El nombre es demasiado largo.']);
                return;
            }

            throw $ex;
        }

        $this->redirect('categoria');
    }

    public function eliminar()
    {
        $this->validarPost();
        $id = $this->idPost(1);

        if (!$this->modelo->buscar($id)) {
            http_response_code(404);
            exit('Categoría no encontrada.');
        }

        try {
            $this->modelo->eliminar($id);
            $this->flash('Categoría eliminada.');
        } catch (PDOException $ex) {
            if ((int) ($ex->errorInfo[1] ?? 0) !== 1451) {
                throw $ex;
            }

            $this->flash('No se puede eliminar: la categoría tiene registros asociados.', 'error');
        }

        $this->redirect('categoria');
    }

    private function mostrarForm(?array $categoria, array $errores = [])
    {
        $this->render('categorias/form', [
            'categoria' => $categoria,
            'errores' => $errores,
            'csrf' => $this->token(),
        ]);
    }

    private function token(): string
    {
        return $_SESSION['csrf_categoria'] ??= bin2hex(random_bytes(32));
    }

    private function validarPost(): void
    {
        $this->soloPost();

        $token = $_POST['csrf'] ?? null;
        $esperado = $_SESSION['csrf_categoria'] ?? null;

        if (!is_string($token) || !is_string($esperado) || !hash_equals($esperado, $token)) {
            http_response_code(403);
            exit('Formulario no válido. Vuelve a abrirlo e inténtalo de nuevo.');
        }
    }

    private function idPost(int $minimo): int
    {
        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, [
            'options' => ['min_range' => $minimo],
        ]);

        if ($id === false) {
            http_response_code(400);
            exit('Identificador no válido.');
        }

        return $id;
    }
}