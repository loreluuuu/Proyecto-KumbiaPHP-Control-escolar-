<?php

class MateriasController extends AppController
{

    public function index()
    {
        $this->titulo = 'Listado de materias';
        $this->title = 'MATERIAS';

        $this->materias = (new Materias())->find();
    }

    public function ver($id = null)
    {
        $materia = (new Materias())->find_first($id);


        if (!$materia) {
            Flash::error('No se encontro la materia correspsondiente');
            return Redirect::to('materias');
        }
        Flash::info('Se encontro la materia exitosamente');

        $this->materia = $materia;
        $this->title = $materia->nombre;

        //Aqui busca la categoria relacionada a la vista
        $carr = (new Carreras())->find_first(($materia->carrera_id));
        //Asigna el nombre de la categoria a la vista
        $this->carrera = $carr;
    }

    public function crear()
    {
        $this->title = 'CREAR MATERIA';
        $this->materia = new Materias();
        $this->carreras = (new Carreras())->find();

        if (Input::hasPost('materia')) {
            $params = Input::post('materia');

            if ($this->materia->save($params)) {
                Flash::info('Se encontro la materia correctamente');
                return Redirect::to('materias/ver/' . $this->materia->id);
            }
            Flash::error('error al guardar');

        }
    }

    public function editar($id = null){
        $this->title = 'EDITAR MATERIA';
        $this->materia = (new Materias())->find_first($id);
        $this->carreras = (new Carreras())->find();

        if (!$this->materia) {
            Flash::error('No existe la materia que quiere editar');
            return Redirect::to('materias');
        }

        if(Input::hasPost('materia')){
            $params = Input::post('materia');

            if($this->materia->save($params)){
                Flash::info('Se encontro la materia correctamente');
                return Redirect::to('materias/ver/'.$id);
            }
            Flash::error('error al guardar');

        }
    }

}