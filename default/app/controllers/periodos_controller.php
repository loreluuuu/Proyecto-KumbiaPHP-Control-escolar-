<?php

class PeriodosController extends AppController
{
    public function index(){

        $this->title = 'PERIODOS';
        $this->titulo= "Listado de periodos";

        $this->periodos=(new Periodos())->find();
    }

    public function ver($id=null)
    {
        $periodo = (new Periodos())->find_first($id);

        if (!$periodo) {
            Flash::error('No se encontro el periodo');
            return Redirect::to('periodos');
        }
        Flash::info('Se encontro el periodo correspsondiente');

        $this->periodo = $periodo;
        $this->title = $periodo->nombre;
    }


    public function crear(){
        $this->title = 'CREAR PERIODO';
        $this->periodo=new Periodos();

        if(Input::hasPost('periodo')){
            $params=Input::post('periodo');
            if ($this->periodo->save($params)){
                Flash::info('Registro guardado exitosamente');
                return Redirect::to('periodos/ver/'.$this->periodo->id);
            }
        }
    }

    public function editar($id=null){
        $this->title = 'EDITAR PERIODO';
        $this->periodo= (new Periodos())->find_first($id);

        if(Input::hasPost('periodo')){
            $params=Input::post('periodo');
            if ($this->periodo->save($params)){
                Flash::info('Registro guardado exitosamente');
                return Redirect::to('periodos/ver/'.$id);
            }
            Flash::error('Error al guardar');
        }
    }

}