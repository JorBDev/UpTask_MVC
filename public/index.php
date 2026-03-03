<?php

require_once __DIR__ . '/../includes/app.php';

use MVC\Router;
use Controllers\LoginController;
use Controllers\TareaController;
use Controllers\DashboardController;
$router = new Router();

// Login
$router->get('/',[LoginController::class, 'getLogin']);
$router->post('/',[LoginController::class, 'postLogin']);
$router->get('/logout',[LoginController::class, 'logout']);

// Crear Cuenta
$router->get('/crear',[LoginController::class, 'getCrear']);
$router->post('/crear',[LoginController::class, 'postCrear']);

// Formulario de olvide mi password
$router->get('/olvide',[LoginController::class, 'getOlvide']);
$router->post('/olvide',[LoginController::class, 'postOlvide']);

// Crear nuevo password
$router->get('/reestablecer',[LoginController::class, 'getReestablecer']);
$router->post('/reestablecer',[LoginController::class, 'postReestablecer']);

// Confirmación de cuenta
$router->get('/mensaje', [LoginController::class, 'mensaje']);
$router->get('/confirmar', [LoginController::class, 'confirmar']);

// ZONA DE PROYECTOS
$router->get('/dashboard', [DashboardController::class, 'index']);
$router->get('/crear-proyecto', [DashboardController::class, 'getCrear_proyecto']);
$router->post('/crear-proyecto', [DashboardController::class, 'postCrear_proyecto']);
$router->get('/proyecto', [DashboardController::class, 'proyecto']);
$router->get('/perfil', [DashboardController::class, 'perfil']);
$router->post('/perfil', [DashboardController::class, 'perfil']);
$router->get('/cambiar-password', [DashboardController::class, 'cambiar_password']);
$router->post('/cambiar-password', [DashboardController::class, 'cambiar_password']);

// API para las tareas
$router->get('/api/tareas', [TareaController::class, 'index']);
$router->post('/api/tarea', [TareaController::class, 'crear']);
$router->post('/api/tarea/actualizar', [TareaController::class, 'actualizar']);
$router->post('/api/tarea/eliminar', [TareaController::class, 'eliminar']);


// Comprueba y valida las rutas, que existan y les asigna las funciones del Controlador
$router->comprobarRutas();
