<?php

class AulasController extends AppController{
    public function index(){
        $this->title = "AULAS";
        $this->titulo = "Listado de Aulas";

        $this->aulas = (new Aulas())->find();
    }

    public function ver($id=null){
        $aula = (new Aulas())->find_first($id);
        if(!$aula){
            Flash::error('No existe el aula');
            return Redirect::to('aulas');
        }
        Flash::info('Se encontro el aula correspsondiente');

        $this->aula = $aula;
        $this->title=$aula->nombre;
    }

    public function crear(){
        $this->title='CREAR AULA';
        $this->aula=new Aulas();

        if(Input::hasPost('aula')){
            $params=Input::post('aula');

            if ($this->aula->save($params)){
                Flash::info('Registro guardado exitosamente');
                return Redirect::to('aulas/ver/'.$this->aula->id);
            }
            Flash::error('error al guardar');
        }
    }

    public function editar($id=null){
        $this->title='EDITAR AULA';
        $this->aula=(new Aulas())->find_first($id);

        if (!$this->aula) {
            Flash::error('No existe wl aula que quiere editar');
            return Redirect::to('aula');
        }

        if(Input::hasPost('aula')){
            $params=Input::post('aula');

            if ($this->aula->save($params)){
                Flash::info('Registro guardado exitosamente');
                return Redirect::to('aulas/ver/'.$id);
            }
            Flash::error('Error al guardar');
        }

    }

}