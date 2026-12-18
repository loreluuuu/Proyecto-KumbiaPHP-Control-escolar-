<?php
class DepartamentosController extends AppController {

    public function index(){
        $this->title = 'DEPARTAMENTOS';
        $this->titulo = 'Listado de departamentos';

        $this->departamentos  = (new Departamentos())->find();
    }

    public function ver($id=null){
        $departamento = (new Departamentos())->find_first($id);

        if(!$departamento){
            Flash::error('No existe el departamentos que quiere ver');
            return Redirect::to('departamentos');
        }

        $this->departamento = $departamento;
        $this->title=$departamento->nombre;
    }

    public function crear(){
        $this->title='CREAR DEPARTAMENTO';
        $this->departamento=new Departamentos();

        if(Input::hasPost('departamento')){
            $params=Input::post('departamento');

            if ($this->departamento->save($params)){
                Flash::info('Registro guardado exitosamente');
                return Redirect::to('departamentos/ver/'.$this->departamento->id);
            }
            Flash::error('error al guardar');
        }
    }

    public function editar($id=null){
        $this->title='EDITAR DEPARTAMENTO';
        $this->departamento=(new Departamentos())->find_first($id);

        if (!$this->departamento) {
            Flash::error('No existe el departamento que quiere editar');
            return Redirect::to('departamentos');
        }

        if(Input::hasPost('departamento')){
            $params=Input::post('departamento');
            if ($this->departamento->save($params)){
                Flash::info('Registro guardado exitosamente');
                return Redirect::to('departamentos/ver/'.$id);
            }
        }
        Flash::error('Error al guardar');
    }
}