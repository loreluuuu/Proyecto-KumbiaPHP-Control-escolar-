<?php
class CalificacionesController extends AppController
{

    public function index()
    {
        $this->title = 'CALIFICACIONES';
        $this->titulo = 'Listado de calificaciones';

        $this->calificaciones = (new Calificaciones())->find();
    }

    public function ver($id = null)
    {
        $calificacion = (new Calificaciones())->find_first($id);

        if (!$calificacion) {
            Flash::error(' no encontrado');
            return Redirect::to('calificaciones');
        }
        Flash::info('encontrado');

        $this->calificacion = $calificacion;
        $this->title = $calificacion->tipo_evaluacion;

        //Aqui busca la categoria relacionada a la vista
        $this->inscripciones = (new Inscripciones())->find();
    }

    public function crear()
    {
        $this->title = 'CREAR CALIFICACION';
        $this->calificacion = new Calificaciones();
        $this->inscripciones = (new Inscripciones())->find();

        if (Input::hasPost('calificacion')) {
            $params = Input::post('calificacion');

            //if($this->calificacion->getcalif){
            //    return;
            //}

            $calif = $params['calificacion'];

            if ($calif < 0 || $calif > 100) {
                Flash::error('La calificación no debe setr mayora  100.');
                return;
            }

            if ($this->calificacion->save($params)) {
                Flash::info('Se encontro correctamente');
                return Redirect::to('calificaciones/ver/' . $this->calificacion->id);
            }
            Flash::error('error al guardar');
        }
    }

    public function editar($id = null)
    {
        $this->title = 'EDITAR CALIFICACION';
        $this->calificacion = (new Calificaciones())->find_first($id);
        $this->inscripciones = (new Inscripciones())->find();

        if (!$this->calificacion) {
            Flash::error(' no encontrado');
            return Redirect::to('calificaciones');
        }

        if (Input::hasPost('calificacion')) {
            $params = Input::post('calificacion');
            if ($this->calificacion->save($params)) {
                Flash::info('Se encontro  correctamente');
                return Redirect::to('calificaciones/ver/' . $id);
            }
            Flash::error('error al guardar');
        }
    }
}