<?php

namespace Controllers;

use Model\Tarea;
use Model\Proyecto;

class TareaController {
    public static function index() {
        $proyectoId = $_GET['id'] ?? null;

        if(empty($proyectoId)) header('Location: /');

        $proyecto = Proyecto::where('url', $proyectoId);
        session_start();
        if(empty($proyecto) || $proyecto->propietarioId != $_SESSION['id']){
            header('Location: /404');
        }

        $tareas = Tarea::belongsTo('proyectoId', $proyecto->id);

        echo json_encode(['tareas' => $tareas]);
    }

    public static function crear() {

        $proyectoId = $_POST['proyectoId'];
        $proyecto = Proyecto::where('url', $proyectoId);

        session_start();
        if(!$proyecto || $proyecto->propietarioId !== $_SESSION['id']) {
            $respuesta = [
                'tipo' => 'error',
                'mensaje' => 'Hubo un error al agregar la tarea'
            ];
            echo json_encode($respuesta);
            return;
        }

        // Instanciar y Crear una nueva tarea
        $tarea = new Tarea($_POST);
        $tarea->proyectoId = $proyecto->id;
        $resultado = $tarea->guardar();

        $respuesta = [
            'tipo' => 'exito',
            'mensaje' => 'Tarea agregada correctamente',
            'id' => $resultado['id'],
            'proyectoId' => $proyecto->id
        ];

        echo json_encode($respuesta);
    }

    public static function actualizar() {
        $proyecto = Proyecto::where('url', $_POST['proyectoId']);

        session_start();
        // Verificar que el usuario sea el propietario del proyecto y que la tarea exista
        if (!$proyecto || $proyecto->propietarioId !== $_SESSION['id']) {
            $respuesta = [
                'tipo' => 'error',
                'mensaje' => 'Hubo un error al actualizar la tarea'
            ];
            echo json_encode($respuesta);
            return;
        }

        $tarea = new Tarea($_POST);
        $tarea->proyectoId = $proyecto->id;

        $resultado = $tarea->guardar();

        if($resultado) {
            $respuesta = [
                'tipo' => 'exito',
                'id' => $tarea->id,
                'mensaje' => 'Tarea actualizada correctamente',
                'proyectoId' => $proyecto->id
            ];
            echo json_encode(['respuesta' => $respuesta]);
        }
    }

    public static function eliminar() {
        $proyecto = Proyecto::where('url', $_POST['proyectoId']);

        session_start();
        // Verificar que el usuario sea el propietario del proyecto y que la tarea exista
        if (!$proyecto || $proyecto->propietarioId !== $_SESSION['id']) {
            $respuesta = [
                'tipo' => 'error',
                'mensaje' => 'Hubo un error al eliminar la tarea'
            ];
            echo json_encode($respuesta);
            return;
        }

        $tarea = new Tarea($_POST);
        $resultado = $tarea->eliminar();

        if($resultado) {
            $respuesta = [
                'tipo' => 'exito',
                'mensaje' => 'Tarea eliminada correctamente',
            ];

            echo json_encode($respuesta);
        }
    }

}
