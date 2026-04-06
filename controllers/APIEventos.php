<?php

namespace Controllers;

use Model\EventoHorario;

class APIEventos {

    public static function index() {

        $dia_id = $_GET['dia_id'] ?? '';
        $categoria_id = $_GET['categoria_id'] ?? '';
        $hora_id = $_GET['hora_id'] ?? '';

        $dia_id = filter_var($dia_id, FILTER_VALIDATE_INT);
        $categoria_id = filter_var($categoria_id, FILTER_VALIDATE_INT);
        $hora_id = filter_var($hora_id, FILTER_VALIDATE_INT);

        if(!$dia_id || !$categoria_id) {
           echo json_encode([]);
           return;
        }

        // Consultar la base de datos
        $eventos= EventoHorario::whereArray(['dia_id'=> $dia_id , 'categoria_id'=>$categoria_id]) ?? [];

        if($hora_id){
            $eventos= array_filter($eventos, function($evento) use ($hora_id) {
                return $evento->hora_id != $hora_id;
            });
        }

        echo json_encode(array_values($eventos));
    }
}