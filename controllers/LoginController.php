<?php

namespace Controllers;

use MVC\Router;
use Classes\Email;
use Model\Usuario;

class LoginController {
    public static function getLogin(Router $router) {
        $router->render('auth/login', [
            'titulo' => 'Iniciar Sesión',
            'alertas' => []
        ]);
    }
    public static function postLogin(Router $router) {
        $usuario = new Usuario($_POST);

        $alertas = $usuario->validarLogin();

        if(empty($alertas)){
            // Verificar que el usuario exista
            $usuario = Usuario::where('email', $usuario->email);

            if(!$usuario){
                Usuario::setAlerta('error', 'El Email no ha sido registrado');
            }elseif(!$usuario->confirmado){
                Usuario::setAlerta('error', 'El Email no ha sido confirmado');
            } else {
                // Verificar que el password sea correcto
                if(password_verify($_POST['password'], $usuario->password)){
                    // Iniciar Sesión
                    session_start();
                    $_SESSION['id'] = $usuario->id;
                    $_SESSION['nombre'] = $usuario->nombre;
                    $_SESSION['email'] = $usuario->email;
                    $_SESSION['login'] = true;

                    $router->redirigir('/dashboard');
                } else {
                    Usuario::setAlerta('error', 'El Password es Incorrecto');
                }
            }
            $alertas = Usuario::getAlertas();
        }

        $router->render('auth/login', [
            'titulo' => 'Iniciar Sesión',
            'alertas' => $alertas
        ]);
    }
    public static function logout() {
        session_start();
        $_SESSION = [];
        header('Location: /');
    }

    public static function getCrear(Router $router) {

        $router->render('auth/crear', [
            'titulo' => 'Crear Usuario',
            'usuario' => new Usuario,
            'alertas' => []
        ]);
    }
    public static function postCrear(Router $router) {
        $usuario = new Usuario($_POST);
        $alertas = $usuario->validarNuevaCuenta();

        if(empty($alertas)) {
            $existeUsuario = Usuario::where('email', $usuario->email);
            if ($existeUsuario) {
                Usuario::setAlerta('error', 'El email ya esta registrado');
                $alertas = Usuario::getAlertas();
            } else {
                // Hashear el Password
                $usuario->hashPassword();

                // Eliminar password2
                unset($usuario->password2);//nos permite eliminar una propiedad de un objeto

                // Generar el Token
                $usuario->crearToken();

                // Guardar usuario
                $resultado = $usuario->guardar();

                // Enviar Email
                $email = new Email($usuario->email, $usuario->nombre, $usuario->token);
                $email->enviarConfirmacion();

                if($resultado) {
                    $router->redirigir('/mensaje');
                }
            }
        }

        $router->render('auth/crear', [
            'titulo' => 'Crear Usuario',
            'usuario' => $usuario,
            'alertas' => $alertas
        ]);
    }
    public static function getOlvide(Router $router) {

        $router->render('auth/olvide', [
            'titulo' => 'Olvide mi Password',
            'alertas' => []
        ]);
    }
    public static function postOlvide(Router $router) {

        $usuario = new Usuario($_POST);
        $alertas = $usuario->validarEmail();

        if(empty($alertas)) {
            // Buscar usuario
            $usuario = Usuario::where('email', $usuario->email);

            if($usuario){
                // Generar token
                $usuario->crearToken();
                unset($usuario->password2);

                // Actualizar usuario
                $usuario->guardar();

                // Enviar email
                $email = new Email($usuario->email, $usuario->nombre, $usuario->token);
                $email->enviarOlvide();

                // Imprimir la alerta
                Usuario::setAlerta('exito', 'Se ha enviado un email con las instrucciones para recuperar tu contraseña');

                // debuguear($usuario);
            } else {
                Usuario::setAlerta('error', 'El email no esta registrado');
            }
            $alertas = Usuario::getAlertas();
        }

        $router->render('auth/olvide', [
            'titulo' => 'Olvide mi Password',
            'alertas' => $alertas
        ]);
    }
    public static function getReestablecer(Router $router) {
        $token = s($_GET['token']);
        if (!$token) $router->redirigir();

        $mostrar = true;
        $usuario = Usuario::where('token', $token);
        if (empty($usuario)) {
            Usuario::setAlerta('error', 'El token no es válido');
            $mostrar = false;
        }

        $router->render('auth/reestablecer', [
            'titulo' => 'reestablecer mi password',
            'alertas' => Usuario::getAlertas(),
            'mostrar' => $mostrar
        ]);
    }
    public static function postReestablecer(Router $router) {

        $usuario = new Usuario($_POST);
        $alertas = $usuario->validarPassword();

        if (empty($alertas)) {
            $usuario = Usuario::where('token', $_GET['token']);
            $usuario->password = $_POST['password'];
            $usuario->hashPassword();
            $usuario->activarCuentaYBorrarToken();//Tambien se actualiza el registro
            if($usuario){
                $router->redirigir();
            }
        }

        $router->render('auth/reestablecer', [
            'titulo' => 'reestablecer mi password',
            'alertas' => $alertas,
            'mostrar' => true
        ]);
    }
    public static function mensaje(Router $router){
        $router->render('auth/mensaje', [
            'titulo' => 'Confirmación de cuenta'
        ]);
    }
    public static function confirmar(Router $router){

        $token = s($_GET['token']);
        if(!$token) $router->redirigir('/');

        // Buscar usuario por token y activarlo
        $usuario = Usuario::where('token', $token);

        if(empty($usuario)) {
            Usuario::setAlerta('error', 'Token No Válido');
        }else {
            $usuario->activarCuentaYBorrarToken();
            if($usuario) {
                Usuario::setAlerta('exito', 'Cuenta Activada Correctamente');
            } else {
                Usuario::setAlerta('error', 'Error al activar la cuenta');
            }
        }

        $router->render('auth/confirmar', [
            'titulo' => 'Confirma tu Cuenta UpTaks',
            'alertas' => Usuario::getAlertas()
        ]);
    }
}
