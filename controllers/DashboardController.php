<?php

namespace Controllers;

use MVC\Router;
use Model\Usuario;
use Model\Proyecto;

class DashboardController {
    public static function index(Router $router) {
        session_start();
        isAuth();

        $id = $_SESSION['id'];
        $proyectos = Proyecto::belongsTo('propietarioId', $id);

        $router->render('dashboard/index', [
            'titulo' => 'Proyectos',
            'proyectos' => $proyectos
        ]);
    }

    public static function getCrear_proyecto(Router $router) {
        session_start();

        isAuth();

        $router->render('dashboard/crear-proyecto', [
            'titulo' => 'Crear Proyecto',
            'alertas' => []
        ]);
    }
    public static function postCrear_proyecto(Router $router) {
        session_start();
        isAuth();

        $proyecto = new Proyecto($_POST);

        $alertas = $proyecto->validar();

        if(empty($alertas)){
            // Generar una URL única
            // $nombreProyecto = str_replace(' ', '-', $proyecto->proyecto);
            // $proyecto->ulr = $nombreProyecto . '-' .md5(uniqid());
            $proyecto->url = md5(uniqid());

            // Almacenar el creador del proyecto
            $proyecto->propietarioId = $_SESSION['id'];

            // Guardar el proyecto
            $proyecto->guardar();

            $router->redirigir('/proyecto?id=' . $proyecto->url);
        }

        $router->render('dashboard/crear-proyecto', [
            'titulo' => 'Crear Proyecto',
            'alertas' => $alertas
        ]);
    }

    public static function proyecto(Router $router) {
        session_start();
        isAuth();

        // Revisar que la persona que intenta acceder al proyecto sea el propietario
        $token = $_GET['id'];
        if(!isset($token)) $router->redirigir('/dashboard');

        $proyecto = Proyecto::where('url', $token);

        if($proyecto->propietarioId != $_SESSION['id']){
            $router->redirigir('/dashboard');
        }

        $router->render('dashboard/proyecto', [
            'titulo' => $proyecto->proyecto
        ]);
    }

    public static function perfil(Router $router) {
        session_start();
        isAuth();
        $alertas = [];
        $usuario = Usuario::find($_SESSION['id']);

        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $usuario->sincronizar($_POST);
            $alertas = $usuario->validarPerfil();

            if(empty($alertas)){
                $existeUsuario = Usuario::where('email', $usuario->email);

                // debuguear($existeUsuario->id, $usuario->id);
                if($existeUsuario && $existeUsuario->id !== $usuario->id){
                    Usuario::setAlerta('error', 'Email no valido, ya existe un usuario con ese email');
                } else {
                    $usuario->guardar();
                    if($usuario) {
                        Usuario::setAlerta('exito', 'Perfil actualizado correctamente');

                        $_SESSION['nombre'] = $usuario->nombre;
                    }
                }
                $alertas = Usuario::getAlertas();
            }
        }

        $router->render('dashboard/perfil', [
            'titulo' => 'Perfil',
            'usuario' => $usuario,
            'alertas' => $alertas
        ]);
    }

    public static function cambiar_password(Router $router) {
        session_start();
        isAuth();
        $alertas = [];

        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $usuario = Usuario::find($_SESSION['id']);
            $usuario->sincronizar($_POST);
            $alertas = $usuario->nuevoPassword();

            if(empty($alertas)){
                $usuario->password = $usuario->password_nuevo;
                $usuario->hashPassword();
                // ELiminar propiedades no necesarias
                unset($usuario->password_actual);
                unset($usuario->password_nuevo);

                $resultado = $usuario->guardar();
                if($resultado) {
                    Usuario::setAlerta('exito', 'Password actualizado correctamente');
                    $alertas = Usuario::getAlertas();
                }
            }
        }

        $router->render('dashboard/cambiar-password', [
            'titulo' => 'Cambiar Password',
            'alertas' => $alertas
        ]);
    }
}
