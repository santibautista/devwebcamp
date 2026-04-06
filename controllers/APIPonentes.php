<?php

namespace Controllers;
use Model\Ponente;

class APIPonentes {

    public static function index() {
        $ponentes = Ponente::all();
        echo json_encode($ponentes);
    }

    public static function ponente() {
        $id= $_GET['id'];
        $id= filter_var($id, FILTER_VALIDATE_INT);
        if(!$id){
            return json_encode([]);
        }
        $ponente = Ponente::find($id);
        if(!$ponente){
            return json_encode([]);
        }
        echo json_encode($ponente);
    }

}