<?php

class AlumnosController  extends AppController{

    public function index(){
        $this->title='ALUMNOS';
        $this->titulo = 'Listado de Alumnos';

        $this->alumnos = (new Alumnos())->find();
    }

    public function ver($id=null){
        $alumno = (new Alumnos())->find_first($id);
        if(!$alumno){
            Flash::error('Alumno no encontrado');
            return Redirect::to('alumnos');
        }
        Flash::info('Alumno encontrado');

        $this->alumno = $alumno;
        $this->title = $alumno->nombre;

        //Categoria relacionada a la vista
        $carr = (new Carreras())->find_first(($alumno->carrera_id));
        //Asignar el nombre de la categoria a la vista
        $carr = $alumno->carrera_id ? (new Carreras())->find_first((int)$alumno->carrera_id) : null;
        $this->carrera = $carr;

    }

    public function crear()
    {
        $this->title = 'CREAR ALUMNO';
        $this->alumno = new Alumnos();
        $this->carreras = (new Carreras())->find();

        if(Input::hasPost('alumno')){
            $params = Input::post('alumno');

            if($this->alumno->save($params)){
                Flash::info('Registro guardado exitosamente');
                return Redirect::to('alumnos/ver/'.$this->alumno->id);
            }
            Flash::error('alumno no encontrado');
        }
    }

    public function editar($id=null){
        $this->titulo = 'EDITAR ALUMNO';
        $this->alumno = (new Alumnos())->find_first($id);
        $this->carreras = (new Carreras())->find();

        if(!$this->alumno){
            Flash::error('Alumno no encontrado');
            return Redirect::to('alumnos');
        }

        if(Input::hasPost('alumno')){
            $params= Input::post('alumno');
            if($this->alumno->save($params)){
                Flash::info('Se encontro la alumno correctamente');
                return Redirect::to('alumnos/ver/'.$id);
            }
            Flash::error('error al guardar');
        }
    }
}