<?php

class DashboardController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();

        $this->view('dashboard.index', array(
            'title' => 'Painel',
            'usuario' => $usuario,
            'authFlash' => Auth::pullFlash(),
            'canManageStudents' => Auth::hasAnyProfile(array(
                Usuario::PERFIL_ADMINISTRADOR,
                Usuario::PERFIL_SECRETARIA
            )),
            'canManageUsers' => Auth::hasAnyProfile(Usuario::PERFIL_ADMINISTRADOR)
        ));
    }
}
