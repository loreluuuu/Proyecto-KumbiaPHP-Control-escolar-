<?php
class InscripcionesController extends AppController
{

    public function index()
    {
        $this->title = 'INSCRIPCIONES';
        $this->titulo = 'Listado de inscripciones';

        $this->inscripciones = (new Inscripciones())->find();
    }

    public function ver($id = null)
    {
        $inscripcion = (new Inscripciones())->find_first($id);

        if (!$inscripcion) {
            Flash::error(' no encontrado');
            return Redirect::to('inscripciones');
        }
        Flash::info('encontrado');

        $this->inscripcion = $inscripcion;
        $this->title = $inscripcion->folio;

        //Aqui busca la categoria relacionada a la vista
        $this->alumno = (new Alumnos())->find_first($inscripcion->alumno_id);
        $this->grupo = (new Grupos())->find_first($inscripcion->grupo_id);
        $this->materia = (new Materias())->find_first($this->grupo->materia_id);

        //$this->alumnos = $alumno;
        //$this->grupos = $grupo;
        //$this->materias = $materia;
    }

    public function crear()
    {
        $this->titulo = 'CREAR INSCRIPCION';
        $this->inscripcion = new Inscripciones();
        $this->alumnos = (new Alumnos())->find();
        $this->grupos = (new Grupos())->find();

        if (Input::hasPost('inscripcion')) {
            $params = Input::post('inscripcion');
            if ($this->inscripcion->save($params)) {
                Flash::info('Se encontro correctamente');
                return Redirect::to('inscripciones/ver/' . $this->inscripcion->id);
            }
            Flash::error('error al guardar');
        }
    }

    public function editar($id = null)
    {
        $this->titulo = 'EDITAR INSCRIÇION';
        $this->inscripcion = (new Inscripciones())->find_first($id);
        $this->alumnos = (new Alumnos())->find();
        $this->grupos = (new Grupos())->find();

        if (!$this->inscripcion) {
            Flash::error(' no encontrado');
            return Redirect::to('inscripciones');
        }

        if (Input::hasPost('inscripcion')) {
            $params = Input::post('inscripcion');
            if ($this->inscripcion->save($params)) {
                Flash::info('Se encontro  correctamente');
                return Redirect::to('inscripciones/ver/' . $id);
            }
            Flash::error('error al guardar');
        }
    }
}