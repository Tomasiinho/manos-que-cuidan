<?php

class SolicitudController extends Controller
{
    private PDO $pdo;
    private SolicitudSocia $modelo;

    public function __construct()
    {
        $this->requireLogin();

        $this->pdo = Database::getInstancia()->getConexion();
        $this->modelo = new SolicitudSocia($this->pdo);
    }

    // Clienta: formulario con sus datos ya escritos
    public function form()
    {
        $u = $this->clienteSinSolicitud();

        $this->mostrarForm([
            'nombre' => $u['nombre'],
            'email' => $u['email'],
            'telefono' => '',
        ]);
    }

    public function enviar()
    {
        $this->validarPost();
        $this->clienteSinSolicitud();

        $datos = [
            'nombre' => $this->texto('nombre'),
            'email' => $this->texto('email'),
            'telefono' => $this->texto('telefono'),
        ];

        $errores = [];

        if ($datos['nombre'] === '' || mb_strlen($datos['nombre']) > 100) {
            $errores[] = 'Escribe tu nombre (máximo 100 caracteres).';
        }
        if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($datos['email']) > 120) {
            $errores[] = 'Escribe un correo válido.';
        }
        if (!preg_match('/^[0-9+() -]{6,20}$/', $datos['telefono'])) {
            $errores[] = 'Escribe un teléfono válido (números, espacios y los signos + ( ) -).';
        }

        if ($errores) {
            $this->mostrarForm($datos, $errores);
            return;
        }

        $this->modelo->crear(
            (int) $_SESSION['usuario']['id'],
            $datos['nombre'],
            $datos['email'],
            $datos['telefono']
        );

        $this->flash('Solicitud enviada. Verás el resultado en tu página de inicio.');
        $this->redirect('home');
    }

    // Administrador: solicitudes pendientes
    public function index()
    {
        $this->requirePermiso('SOCIAS_GESTIONAR');

        $this->render('solicitudes/index', [
            'solicitudes' => $this->modelo->pendientes(),
            'csrf' => $this->token(),
        ]);
    }

    public function aprobar()
    {
        $this->resolver(true);
    }

    public function rechazar()
    {
        $this->resolver(false);
    }

    // --- Ayudas privadas (no accesibles desde la URL) ---

    private function resolver(bool $aprobar): void
    {
        $this->requirePermiso('SOCIAS_GESTIONAR');
        $this->validarPost();

        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        $s = $id === false ? null : $this->modelo->buscar($id);

        if (!$s || $s['estado'] !== 'pendiente') {
            $this->flash('Esa solicitud ya no está pendiente.', 'error');
            $this->redirect('solicitud');
        }

        if (!$aprobar) {
            $this->modelo->rechazar($id);
            $this->flash('Solicitud rechazada.');
            $this->redirect('solicitud');
        }

        try {
            $this->modelo->aprobar($s);
            $this->flash('Solicitud aprobada: ' . $s['nombre'] . ' ya es socia.');
        } catch (PDOException $ex) {
            if ((int) ($ex->errorInfo[1] ?? 0) !== 1062) {
                throw $ex;
            }
            $this->flash('No se pudo aprobar: ya existe una socia con esos datos.', 'error');
        } catch (RuntimeException $ex) {
            $this->flash($ex->getMessage(), 'error');
        }

        $this->redirect('solicitud');
    }

    // Solo cuentas de cliente sin una solicitud en revisión
    private function clienteSinSolicitud(): array
    {
        $id = (int) $_SESSION['usuario']['id'];

        $st = $this->pdo->prepare(
            'SELECT u.nombre, u.email, r.nombre AS rol
             FROM usuario u JOIN rol r ON r.id_rol = u.id_rol
             WHERE u.id_usuario = ?'
        );
        $st->execute([$id]);
        $u = $st->fetch(PDO::FETCH_ASSOC);

        if (!$u || mb_strtolower($u['rol']) !== 'cliente') {
            $this->flash('Solo las cuentas de cliente pueden solicitar ser socias.', 'error');
            $this->redirect('home');
        }

        $ultima = $this->modelo->ultimaDe($id);
        if ($ultima && $ultima['estado'] === 'pendiente') {
            $this->flash('Ya tienes una solicitud en revisión.', 'error');
            $this->redirect('home');
        }

        return $u;
    }

    private function mostrarForm(array $datos, array $errores = []): void
    {
        $this->render('solicitudes/form', [
            'datos' => $datos,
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
        return $_SESSION['csrf_solicitud'] ??= bin2hex(random_bytes(32));
    }

    private function validarPost(): void
    {
        $this->soloPost();

        $token = $_POST['csrf'] ?? null;
        $esperado = $_SESSION['csrf_solicitud'] ?? null;

        if (!is_string($token) || !is_string($esperado) || !hash_equals($esperado, $token)) {
            http_response_code(403);
            exit('Formulario no válido. Vuelve a abrirlo e inténtalo de nuevo.');
        }
    }
}