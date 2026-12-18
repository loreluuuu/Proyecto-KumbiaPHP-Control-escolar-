<?php

class CarrerasController extends AppController {

    public function index(){
        $this->title = 'CARRERAS';
        $this->titulo = 'Listado de carreras';

        $this->carreras  = (new Carreras())->find();
    }

    public function ver($id = null)
    {
        $carrera = (new Carreras())->find_first($id);

        if (!$carrera) {
            Flash::error('No existe la carrera que quiere ver');
            return Redirect::to('carreras');
        }
        Flash::info('Se encontro la carrera exitosamente');

        $this->carrera = $carrera;
        $this->title = $carrera->nombre;

        // Datos esperados por el partial formFicha/form
        $this->clave = $carrera->clave;
        $this->nombre = $carrera->nombre;
        $this->apellido_paterno = '';
        $this->apellido_materno = '';
        $this->foto = "imagenes/carrera{$carrera->id}.jpg"; // opcional si no tienes foto de carrera
    }

    public function crear(){
        $this->title='CREAR CARRERA';
        $this->carrera=new Carreras();

        if(Input::hasPost('carrera')){
            $params=Input::post('carrera');
            //$this->carrera = new Carreras($params);

            if ($this->carrera->save($params)){
                Flash::info('Registro guardado exitosamente');
                return Redirect::to('carreras/ver/'.$this->carrera->id);
            }
            Flash::error('error al guardar');
        }

    }
    public function editar($id=null){
        $this->title='EDITAR CARRERA';
        $this->carrera=(new Carreras())->find_first($id);

        if (!$this->carrera) {
            Flash::error('No existe la carrera que quiere editar');
            return Redirect::to('carreras');
        }

        if(Input::hasPost('carrera')){
            $params=Input::post('carrera');
            //$this->carrera = new Carreras($params);

            if ($this->carrera->save($params)){
                Flash::info('Registro guardado exitosamente');
                return Redirect::to('carreras/ver/'.$id);
            }
            Flash::error('Error al guardar');
        }
    }
}