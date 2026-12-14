<?php

class ProductoController extends Controller
{
    private Producto $modelo;
    private Categoria $categorias;
    private ?int $soloSocia = null;   // null = ve todos los productos

    public function __construct()
    {
        $this->requirePermiso('PRODUCTOS_GESTIONAR');

        $pdo = Database::getInstancia()->getConexion();
        $this->modelo = new Producto($pdo);
        $this->categorias = new Categoria($pdo);

        if (!puede('SOCIAS_GESTIONAR')) {
            $this->soloSocia = $this->modelo->idSociaDeUsuario((int) $_SESSION['usuario']['id']);

            if ($this->soloSocia === null) {
                http_response_code(403);
                exit('Tu cuenta no está vinculada a una ficha de socia. Pide a la administración que la vincule.');
            }
        }
    }

    public function index()
    {
        $this->render('productos/index', [
            'productos' => $this->modelo->listar($this->soloSocia),
            'csrf' => $this->token(),
        ]);
    }

    public function form()
    {
        $producto = null;

        if (isset($_GET['id'])) {
            $id = filter_var($_GET['id'], FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1],
            ]);

            if ($id === false || !($producto = $this->buscarPropio($id))) {
                http_response_code(404);
                exit('Producto no encontrado.');
            }
        }

        $this->mostrarForm($producto);
    }

    public function guardar()
    {
        $this->validarPost();

        $id = $this->idPost(0);

        if ($id > 0 && !$this->buscarPropio($id)) {
            http_response_code(404);
            exit('Producto no encontrado.');
        }

        $datos = [
            'id_producto' => $id,
            'nombre' => $this->texto('nombre'),
            'precio' => str_replace(',', '.', $this->texto('precio')),
            'stock' => $this->texto('stock'),
            'id_categoria' => $this->texto('id_categoria'),
            'id_socia' => $this->soloSocia !== null ? (string) $this->soloSocia : $this->texto('id_socia'),
        ];

        $errores = [];

        if ($datos['nombre'] === '') {
            $errores[] = 'El nombre es obligatorio.';
        }

        $precio = filter_var($datos['precio'], FILTER_VALIDATE_FLOAT);
        if ($precio === false || $precio < 0 || $precio > 99999999.99) {
            $errores[] = 'El precio debe ser un número igual o mayor que 0.';
        }

        $stock = filter_var($datos['stock'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 0, 'max_range' => 2147483647],
        ]);
        if ($stock === false) {
            $errores[] = 'El stock debe ser un número entero igual o mayor que 0.';
        }

        $idCategoria = filter_var($datos['id_categoria'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        if ($idCategoria === false || !$this->categorias->buscar($idCategoria)) {
            $errores[] = 'Elige una categoría válida.';
        }

        $idSocia = filter_var($datos['id_socia'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        $idsSocias = array_map('intval', array_column($this->modelo->socias(), 'id_socia'));
        if ($idSocia === false || !in_array($idSocia, $idsSocias, true)) {
            $errores[] = 'Elige una socia válida.';
        }

        if ($errores) {
            $this->mostrarForm($datos, $errores);
            return;
        }

        $guardar = array_merge($datos, [
            'precio' => $precio,
            'stock' => $stock,
            'id_categoria' => $idCategoria,
            'id_socia' => $idSocia,
        ]);

        try {
            if ($id > 0) {
                $this->modelo->editar($id, $guardar);
                $this->flash('Producto actualizado.');
            } else {
                $this->modelo->crear($guardar);
                $this->flash('Producto creado.');
            }
        } catch (PDOException $ex) {
            $codigo = (int) ($ex->errorInfo[1] ?? 0);

            if ($codigo === 1062) {
                $this->mostrarForm($datos, ['Ya existe un producto con ese nombre.']);
                return;
            }

            if ($codigo === 1406) {
                $this->mostrarForm($datos, ['El nombre es demasiado largo.']);
                return;
            }

            throw $ex;
        }

        $this->redirect('producto');
    }

    public function eliminar()
    {
        $this->validarPost();
        $id = $this->idPost(1);

        if (!$this->buscarPropio($id)) {
            http_response_code(404);
            exit('Producto no encontrado.');
        }

        try {
            $this->modelo->eliminar($id);
            $this->flash('Producto eliminado.');
        } catch (PDOException $ex) {
            if ((int) ($ex->errorInfo[1] ?? 0) !== 1451) {
                throw $ex;
            }

            $this->flash('No se puede eliminar: el producto tiene registros asociados.', 'error');
        }

        $this->redirect('producto');
    }

    private function mostrarForm(?array $producto, array $errores = [])
    {
        $this->render('productos/form', [
            'producto' => $producto,
            'categorias' => $this->categorias->listar(),
            'socias' => $this->modelo->socias($this->soloSocia),
            'errores' => $errores,
            'csrf' => $this->token(),
        ]);
    }

    private function texto(string $campo): string
    {
        return is_string($_POST[$campo] ?? null) ? trim($_POST[$campo]) : '';
    }

        private function buscarPropio(int $id): ?array
    {
        $p = $this->modelo->buscar($id);

        if ($p && $this->soloSocia !== null && (int) $p['id_socia'] !== $this->soloSocia) {
            return null;
        }

        return $p;
    }
    
    private function token(): string
    {
        return $_SESSION['csrf_producto'] ??= bin2hex(random_bytes(32));
    }

    private function validarPost(): void
    {
        $this->soloPost();

        $token = $_POST['csrf'] ?? null;
        $esperado = $_SESSION['csrf_producto'] ?? null;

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