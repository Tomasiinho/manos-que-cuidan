<?php

class HomeController extends Controller
{
    public function index()
    {
        $this->requireLogin();   // comprueba la sesión y carga los permisos del menú

        $db = Database::getInstancia()->getConexion();
        $st = $db->prepare('SELECT nombre FROM rol WHERE id_rol = ?');
        $st->execute([(int) $_SESSION['usuario']['id_rol']]);
        $nombreRol = mb_strtolower((string) $st->fetchColumn());

        $solicitud = null;
        if ($nombreRol === 'cliente') {
            $solicitud = (new SolicitudSocia($db))->ultimaDe((int) $_SESSION['usuario']['id']);
        }

        $categorias = [];
        if ($nombreRol === 'socia') {
            $categorias = (new Categoria($db))->listar();
        }

        $this->render('home/index', [
            'nombreRol' => $nombreRol,
            'solicitud' => $solicitud,
            'categorias' => $categorias,
            'especiales' => [],   // pendiente
        ]);
    }
}