<?php

namespace Model;

class Usuario extends ActiveRecord {
    protected static $tabla = 'usuarios';
    protected static $columnasDB = ['id', 'nombre', 'email', 'password', 'token', 'confirmado'];

    public function __construct($args = []) {
        $this->id = $args['id'] ?? null;
        $this->nombre = $args['nombre'] ?? '';
        $this->email = $args['email'] ?? '';
        $this->password = $args['password'] ?? '';
        $this->password2 = $args['password2'] ?? null;
        $this->password_actual = $args['password_actual'] ?? '';
        $this->password_nuevo = $args['password_nuevo'] ?? '';
        $this->token = $args['token'] ?? '';
        $this->confirmado = $args['confirmado'] ?? 0;
    }

    // Validar el Login de Usuarios
    public function validarLogin() {
        $this->validarEmail();
        if (!$this->password) {
            self::$alertas['error'][] = "El Password es Obligatorio";
        }

        return self::$alertas;
    }

    public function validarNuevaCuenta() {

        if (!$this->nombre) {
            self::$alertas['error'][] = 'El Nombre es Obligatorio';
        }
        $this->validarEmail();
        $this->validarPassword();

        return self::$alertas;
    }

    public function validarEmail(){
        if (!$this->email) {
            self::$alertas['error'][] = "El Email es Obligatirio";

        } elseif(!filter_var($this->email, FILTER_VALIDATE_EMAIL)){
            self::$alertas['error'][] = "Email no Válido";
        }
        // $pattern = "/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,})$/i";
        // if (!preg_match($pattern, $this->email) && $this->email) {
        //     self::$alertas['error'][] = "Email no Válido";
        // }

        return self::$alertas;
    }

    public function validarPassword(){
        if (!$this->password || !$this->password2) {
            self::$alertas['error'][] = "El Password es Obligatorio";
        } else {
            if ($this->password === $this->password2) {
                $pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?+\-&])([A-Za-z\d$@$!%*?+\-&]|[^ ]){8,15}$/";
                if (!preg_match($pattern, $this->password)) {
                    self::$alertas['error'][] = 'El Password no es seguro, tiene que tener minimo 8 caracteres, contener al menos 1 letra mayuscula,1 digito, 1 caracter especial y no puede tener espacios en blanco';
                }
            } else {
                self::$alertas['error'][] = 'Las contraseñas no coinciden';
            }
        }
        return self::$alertas;
    }

    public function nuevoPassword() {
        if (!$this->password_actual || !$this->password_nuevo) {
            self::$alertas['error'][] = "Ambos Campos son Obligatorio";
        } elseif (!$this->comprobarPassword()) {
            self::$alertas['error'][] = "La Contraseña Actual no es correcta";
        } else {
            if($this->password_actual === $this->password_nuevo){
                self::$alertas['error'][] = "La Contraseña no Puede ser la Misma";
            } else {
                $pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?+\-&])([A-Za-z\d$@$!%*?+\-&]|[^ ]){8,15}$/";
                if (!preg_match($pattern, $this->password_nuevo)) {
                    self::$alertas['error'][] = 'El Password no es seguro, tiene que tener minimo 8 caracteres, contener al menos 1 letra mayuscula,1 digito, 1 caracter especial y no puede tener espacios en blanco';
                }
            }
        }
        return self::$alertas;
    }

    public function validarPerfil() {
        if (!$this->nombre) {
            self::$alertas['error'][] = "El Nombre es Obligatorio";
        }
        $this->validarEmail();
        return self::$alertas;
    }

    public function comprobarPassword() : bool {
        return password_verify($this->password_actual, $this->password);
    }

    // hashea el password
    public function hashPassword() : void {
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);
    }

    // Generar un token
    public function crearToken() :void {
        $this->token = uniqid();
    }

    // Activa la cuenta del usuario
    public function activarCuentaYBorrarToken() {
        unset($this->password2);
        $this->confirmado = 1;
        $this->token = '';
        return $this->guardar();
    }

}
