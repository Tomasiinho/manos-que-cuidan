<?php

class CatalogoController extends Controller
{
    private Catalogo $modelo;

    public function __construct()
    {
        // Sin requirePermiso: esta página es pública.
        $pdo = Database::getInstancia()->getConexion();
        $this->modelo = new Catalogo($pdo);
    }

    public function index()
    {
        $idCategoria = null;

        if (isset($_GET['categoria'])) {
            $valor = filter_var($_GET['categoria'], FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1],
            ]);
            $idCategoria = $valor === false ? null : $valor;
        }

        $this->render('catalogo/index', [
            'categorias' => $this->modelo->categorias(),
            'productos' => $this->modelo->productos($idCategoria),
            'categoriaActual' => $idCategoria,
        ]);
    }
}