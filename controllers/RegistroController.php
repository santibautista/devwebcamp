<?php

namespace Controllers;

use Model\Dia;
use Model\Hora;
use MVC\Router;
use Model\Evento;
use Model\Regalo;
use Model\Paquete;
use Model\Ponente;
use Model\Usuario;
use Model\Registro;
use Model\Categoria;
use Model\EventosRegistros;

class RegistroController {

    public static function crear(Router $router) {


        $router->render('registro/crear', [
            'titulo'=> 'Finalizar registro'
        ]);
    }

    public static function gratis(Router $router) {
        if($_SERVER['REQUEST_METHOD']=== 'POST'){
            if(!is_auth()){
                header('Location: /login');
            }

            $registro=Registro::where('usuario_id', $_SESSION['id']);
            if(isset($registro) && $registro->paquete_id==="3"){
                header('Location: /boleto?id=' . urlencode($registro->token));
                return;
            }

            $token= substr(md5(uniqid(rand(), true)), 0 , 8);

            $datos=[
                'paquete_id'=> "3",
                'pago_id'=> "",
                'token'=> $token,
                'usuario_id'=> $_SESSION['id']
            ];

            $registro=new Registro($datos);
            $resultado= $registro->guardar();
            if($resultado){
                header('Location: /boleto?id='. urlencode($registro->token));
                return;
            }

        }
    }

    public static function boleto(Router $router) {
        $id = $_GET['id'];

        if(!$id || !strlen($id) === 8 ) {
            header('Location: /');
            return;
        }

        $registro = Registro::where('token', $id);
        if(!$registro) {
            header('Location: /');
            return;
        }
        $registro->usuario = Usuario::find($registro->usuario_id);
        $registro->paquete = Paquete::find($registro->paquete_id);

        $router->render('registro/boleto', [
            'titulo' => 'Asistencia a DevWebCamp',
            'registro' => $registro
        ]);
    }

    public static function pagar(Router $router) {
        if($_SERVER['REQUEST_METHOD']=== 'POST'){
            if(!is_auth()){
                header('Location: /login');
            }

            if(empty($_POST)){
                echo json_encode([]);
                return;
            }

            $datos= $_POST;
            $datos['token']= substr(md5(uniqid(rand(), true)), 0 , 8);
            $datos['usuario_id']= $_SESSION['id'];

            try {
                $registro= new Registro($datos);
                $resultado= $registro->guardar();
                echo json_encode($resultado);
            } catch (\Throwable $th) {
                echo json_encode([$resultado=>'error']);
            }
        }
    }


    public static function conferencias(Router $router) {
        if(!is_auth()) {
            header('Location: /login');
            return;
        }        

        $usuario_id = $_SESSION['id'];
        $registro = Registro::where('usuario_id', $usuario_id);

        if(isset($registro) && ($registro->paquete_id === "1" && $registro->regalo_id != "")) {
            header('Location: /boleto?id=' . urlencode($registro->token));
            return;
        }
        
        if($registro->paquete_id !== "1" ) {
            header('Location: /');
            return;
        }

        $eventos= Evento::ordenar('hora_id', 'ASC');
        $eventosFormateados=[];

        foreach($eventos as $evento){
            $evento->categoria= Categoria::find($evento->categoria_id);
            $evento->dia= Dia::find($evento->dia_id);
            $evento->hora= Hora::find($evento->hora_id);
            $evento->ponente= Ponente::find($evento->ponente_id);
            if($evento->dia->id=== "1" && $evento->categoria->id=== "2"){
                $eventosFormateados['conferencias_v'][]= $evento;
            }
            if($evento->dia->id=== "1" && $evento->categoria->id=== "1"){
                $eventosFormateados['workshops_v'][]= $evento;
            }
            if($evento->dia->id=== "2" && $evento->categoria->id=== "2"){
                $eventosFormateados['conferencias_s'][]= $evento;
            }
            if($evento->dia->id=== "2" && $evento->categoria->id=== "1"){
                $eventosFormateados['workshops_s'][]= $evento;
            }
        }
        
        $regalos = Regalo::all('ASC');

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $eventos = explode(',', $_POST['eventos']);
            if(empty($eventos)) {
                echo json_encode(['resultado' => false]);
                exit;
            }

            $registro = Registro::where('usuario_id', $_SESSION['id']);
            if(!isset($registro) || $registro->paquete_id !== "1") {
                echo json_encode(['resultado' => false]);
                exit;
            }

            $array_eventos= [];

            foreach($eventos as $eventoId){
                $evento= Evento::find($eventoId);
                if(!isset($evento) || $evento->disponibles=== '0'){
                    echo json_encode(['resultado'=> false]);
                    exit;
                }
                $array_eventos[]= $evento;
            }

            foreach($array_eventos as $evento){
                $evento->disponibles -= 1;
                $evento->guardar();

                $datos = [
                    'evento_id'=> (int) $evento->id,
                    'registro_id'=> (int) $registro->id
                ];
                $registroUsuario= new EventosRegistros($datos);
                $registroUsuario->guardar();
            }

            $registro->sincronizar(['regalo_id' => $_POST['regalo']]);
            $resultado = $registro->guardar();

            if($resultado) {
                echo json_encode([
                    'resultado' => $resultado, 
                    'token' => $registro->token
                ]);
            } else {
                echo json_encode(['resultado' => false]);
            }

            exit;
        }

        $router->render('registro/conferencias', [
            'titulo'=> 'Elige workshops y conferencias',
            'eventos'=> $eventosFormateados, 
            'regalos'=> $regalos
        ]);
    }


}