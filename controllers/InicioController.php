<?php

class InicioController extends Controller
{
    public function index()
    {
        // Sin requirePermiso: esta página es pública.
        $pdo = Database::getInstancia()->getConexion();
        $catalogo = new Catalogo($pdo);

        $this->render('inicio/index', [
            'destacados' => array_slice($catalogo->productos(), 0, 4),
        ]);
    }
}