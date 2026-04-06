<?php

namespace Controllers;

use Model\Categoria;
use Model\Dia;
use Model\Evento;
use Model\Hora;
use Model\Ponente;
use MVC\Router;
use Classes\Paginacion;

class EventosController {

    public static function index(Router $router) {
        if(!is_admin()){
            header('Location: /login');
        }

        $pagina_actual=$_GET['page'];
        $pagina_actual= filter_var($pagina_actual, FILTER_VALIDATE_INT);
        if(!$pagina_actual || $pagina_actual<1){
            header('Location: /admin/eventos?page=1');
        }

        $registros_por_pagina= 8;
        $total_registros= Evento::total();
        $paginacion= new Paginacion($pagina_actual, $registros_por_pagina, $total_registros);

        if($pagina_actual > $paginacion->total_paginas()){
            header('Location: /admin/eventos?page=1');
        }

        $eventos= Evento::paginar($registros_por_pagina, $paginacion->offset());

        foreach($eventos as $evento){
            $evento->categoria= Categoria::find($evento->categoria_id);
            $evento->dia= Dia::find($evento->dia_id);
            $evento->hora= Hora::find($evento->hora_id);
            $evento->ponente= Ponente::find($evento->ponente_id);
        }

        $router->render('admin/eventos/index', [
            'titulo'=> 'Conferencias y workshops',
            'paginacion'=> $paginacion->paginacion(),
            'eventos'=> $eventos
        ]);
    }

    public static function crear(Router $router) {
        $alertas= [];
        $categorias= Categoria::all();
        $dias= Dia::all('ASC');
        $horas= Hora::all('ASC');
        $ponentes= Ponente::all();
        $evento= new Evento();

        if($_SERVER['REQUEST_METHOD']=== 'POST'){
            if(!is_admin()) {
                header('Location: /login');
                return;
            }
            $evento->sincronizar($_POST);
            $alertas= $evento->validar();
            if(empty($alertas)){
                $resultado= $evento->guardar();
                if($resultado){
                    header('Location: /admin/eventos');
                }
            }
        }
        

        $router->render('admin/eventos/crear', [
            'titulo'=> 'Registra evento',
            'evento'=> $evento,
            'alertas'=> $alertas,
            'categorias'=> $categorias,
            'dias'=> $dias,
            'horas'=> $horas
        ]);
    }


    public static function editar (Router $router){
        $categorias= Categoria::all();
        $dias= Dia::all('ASC');
        $horas= Hora::all('ASC');
        $ponentes= Ponente::all();

        if(!is_admin()){
            header('Location: /login');
        }
        $alertas= [];
        $id= $_GET['id'];
        $id= filter_var($id, FILTER_VALIDATE_INT);
        if(!$id){
            header('Location: /admin/eventos');
        }
        $evento= Evento::find($id);
        if(!$evento){
            header('Location: /admin/eventos');
        }

        if($_SERVER['REQUEST_METHOD']=== 'POST'){
            $evento->sincronizar($_POST);
            $alertas= $evento->validar();

            if(empty($alertas)){
                $resultado=$evento->actualizar();
                if($resultado){
                    header('Location: /admin/eventos');
                }
            }
        }
        
        $router->render('admin/eventos/editar', [
           'titulo'=> 'Actualizar evento',
           'alertas'=> $alertas,
           'evento'=> $evento, 
           'categorias'=> $categorias,
           'dias'=> $dias,
           'horas'=> $horas
        ]);
    }

    public static function eliminar(){
        if(!is_admin()){
            header('Location: /login');
        }
        if($_SERVER['REQUEST_METHOD']=== 'POST'){
            $id= $_POST['id'];
            $id= filter_var($id, FILTER_VALIDATE_INT);
            if(!$id){
                header('Location: /admin/eventos');
            }
            $evento= Evento::find($id);
            if(!$evento){
                header('Location: /admin/eventos');
            } 
            $resultado= $evento->eliminar();
            if($resultado){
                header('Location: /admin/eventos');
            }
        }
    }





}