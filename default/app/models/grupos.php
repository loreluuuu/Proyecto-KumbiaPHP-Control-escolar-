<?php

class Grupos extends ActiveRecord
{
    protected function initialize()
    {
        $this->belongs_to('materias', 'model: Materia', 'fk: materia_id');
        $this->belongs_to('docentes', 'model: Docentes', 'fk: docente_id');
        $this->belongs_to('periodos', 'model: Periodos', 'fk: periodo_id');
        $this->belongs_to('aulas', 'model: Aulas', 'fk: aula_id');

    }
}