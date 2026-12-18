<?php
class GruposController extends AppController
{

    public function index()
    {
        $this->title = 'GRUPOS';
        $this->titulo = 'Listado de grupos';

        $this->grupos = (new Grupos())->find();
        $this->periodos = (new Periodos())->find();
    }

    public function ver($id = null)
    {
        $grupo = (new Grupos())->find_first($id);

        if (!$grupo) {
            Flash::error('grupo no encontrado');
            return Redirect::to('grupos');
        }
        Flash::info('grupo encontrado');

        $this->grupo = $grupo;
        $this->title = $grupo->clave;

        $materia=(new Materias())->find_first($grupo->materia_id);
        $docente=(new Docentes())->find_first($grupo->docente_id);
        $periodo=(new Periodos())->find_first($grupo->periodo_id);
        $aula= (new Aulas())->find_first($grupo->aula_id);

        $this->docente = $docente;
        $this->materia = $materia;
        $this->periodo = $periodo;
        $this->aula = $aula;
    }

    public function crear()
    {
        $this->title = 'CREAR GRUPO';
        $this->grupo= new Grupos();
        $this->materias= (new Materias())->find();
        $this->docentes= (new Docentes())->find();
        $this->periodos= (new Periodos())->find();
        $this->aulas= (new Aulas())->find();

        if (Input::hasPost('grupo')) {
            $params = Input::post('grupo');
            if ($this->grupo->save($params)) {
                Flash::info('Se encontro al grupo correctamente');
                return Redirect::to('grupos/ver/' . $this->grupo->id);
            }
            Flash::error('error al guardar');
        }
    }

    public function editar($id = null)
    {
        $this->title= 'EDITAAR GRUPO';
        $this->grupo= (new Grupos())->find_first($id);
        $this->materias= (new Materias())->find();
        $this->docentes= (new Docentes())->find();
        $this->periodos= (new Periodos())->find();
        $this->aulas= (new Aulas())->find();

        if (!$this->grupo) {
            Flash::error(' no encontrado');
            return Redirect::to('grupos');
        }

        if (Input::hasPost('grupo')) {
            $params = Input::post('grupo');
            if ($this->grupo->save($params)) {
                Flash::info('Se encontro al grupo correctamente');
                return Redirect::to('grupos/ver/' . $id);
            }
            Flash::error('error al guardar');
        }
    }
}