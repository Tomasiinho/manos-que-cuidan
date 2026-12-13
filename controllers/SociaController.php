<?php

class SociaController extends Controller
{
    private Socia $modelo;

    public function __construct()
    {
        $this->requirePermiso('SOCIAS_GESTIONAR');

        $pdo = Database::getInstancia()->getConexion();
        $this->modelo = new Socia($pdo);
    }

    public function index()
    {
        $this->render('socias/index', [
            'socias' => $this->modelo->listar(),
            'csrf' => $this->token(),
        ]);
    }

    public function form()
    {
        $socia = null;

        if (isset($_GET['id'])) {
            $id = filter_var($_GET['id'], FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1],
            ]);

            if ($id === false || !($socia = $this->modelo->buscar($id))) {
                http_response_code(404);
                exit('Socia no encontrada.');
            }
        }

        $this->mostrarForm($socia);
    }

    public function guardar()
    {
        $this->validarPost();

        $id = $this->idPost(0);

        if ($id > 0 && !$this->modelo->buscar($id)) {
            http_response_code(404);
            exit('Socia no encontrada.');
        }

        $datos = [
            'id_socia' => $id,
            'nombre' => $this->texto('nombre'),
            'email' => $this->texto('email'),
            'telefono' => $this->texto('telefono'),
        ];

        $errores = [];

        if ($datos['nombre'] === '') {
            $errores[] = 'El nombre es obligatorio.';
        }

        if ($datos['email'] !== '' && filter_var($datos['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errores[] = 'El email no es válido.';
        }

        if ($datos['telefono'] !== '' && !preg_match('/^[0-9+() -]{6,20}$/', $datos['telefono'])) {
            $errores[] = 'El teléfono solo puede llevar números, espacios y los signos + ( ) -.';
        }

        if ($errores) {
            $this->mostrarForm($datos, $errores);
            return;
        }

        $guardar = [
            'nombre' => $datos['nombre'],
            'email' => $datos['email'] !== '' ? $datos['email'] : null,
            'telefono' => $datos['telefono'] !== '' ? $datos['telefono'] : null,
        ];

        try {
            if ($id > 0) {
                $this->modelo->editar($id, $guardar);
                $this->flash('Socia actualizada.');
            } else {
                $this->modelo->crear($guardar);
                $this->flash('Socia creada.');
            }
        } catch (PDOException $ex) {
            $codigo = (int) ($ex->errorInfo[1] ?? 0);

            $mensajes = [
                1062 => 'Ya existe una socia con esos datos.',
                1406 => 'Alguno de los datos es demasiado largo.',
                1048 => 'El email y el teléfono son obligatorios.',
            ];

            if (isset($mensajes[$codigo])) {
                $this->mostrarForm($datos, [$mensajes[$codigo]]);
                return;
            }

            throw $ex;
        }

        $this->redirect('socia');
    }

    public function eliminar()
    {
        $this->validarPost();
        $id = $this->idPost(1);

        if (!$this->modelo->buscar($id)) {
            http_response_code(404);
            exit('Socia no encontrada.');
        }

        try {
            $this->modelo->eliminar($id);
            $this->flash('Socia eliminada.');
        } catch (PDOException $ex) {
            if ((int) ($ex->errorInfo[1] ?? 0) !== 1451) {
                throw $ex;
            }

            $this->flash('No se puede eliminar: la socia tiene productos asociados.', 'error');
        }

        $this->redirect('socia');
    }

    private function mostrarForm(?array $socia, array $errores = [])
    {
        $this->render('socias/form', [
            'socia' => $socia,
            'errores' => $errores,
            'csrf' => $this->token(),
        ]);
    }

    private function texto(string $campo): string
    {
        return is_string($_POST[$campo] ?? null) ? trim($_POST[$campo]) : '';
    }

    private function token(): string
    {
        return $_SESSION['csrf_socia'] ??= bin2hex(random_bytes(32));
    }

    private function validarPost(): void
    {
        $this->soloPost();

        $token = $_POST['csrf'] ?? null;
        $esperado = $_SESSION['csrf_socia'] ?? null;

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