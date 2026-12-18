<?php

class DocentesController extends AppController
{

    public function index()
    {
        $this->title = 'DOICENTES';
        $this->titulo = 'Listado de Docentes';

        $this->docentes = (new Docentes())->find();
    }

    public function ver($id = null)
    {
        $docente = (new Docentes())->find_first($id);
        if (!$docente) {
            Flash::error('Docente no encontrado');
            return Redirect::to('docentes');
        }
        Flash::info('Docente encontrado');

        $this->docente = $docente;
        $this->title = $docente->nombre;

        //Aqui busca la categoria relacionada a la vista
        $dep = (new Departamentos())->find_first(($docente->departamento_id));
        //Asigna el nombre de la categoria a la vista
        $this->departamento = $dep;
    }

    public function crear()
    {
        $this->titulo= 'CREAR DOCENTE';
        $this->docente= new Docentes();
        $this->departamentos= (new Departamentos())->find();

        if (Input::hasPost('docente')) {
            $params = Input::post('docente');
            if ($this->docente->save($params)) {
                Flash::info('Se encontro al docente correctamente');
                return Redirect::to('docentes/ver/' . $this->docente->id);
            }
            Flash::error('error al guardar');
        }
    }

    public function editar($id = null)
    {
        $this->titulo = 'EDITAR DOCENTE';
        $this->docente = (new Docentes())->find_first($id);
        $this->departamentos = (new Departamentos())->find();

        if (!$this->docente) {
            Flash::error('Docente no encontrado');
            return Redirect::to('docentes');
        }

        if (Input::hasPost('docente')) {
            $params = Input::post('docente');
            if ($this->docente->save($params)) {
                Flash::info('Se encontro al docente correctamente');
                return Redirect::to('docentes/ver/' . $id);
            }
            Flash::error('error al guardar');
        }
    }
}