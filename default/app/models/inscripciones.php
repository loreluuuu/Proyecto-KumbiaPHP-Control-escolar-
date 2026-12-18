<?php
class Inscripciones extends ActiveRecord
{
    protected function initialize()
    {
        $this->belongs_to('alumnos', 'model: Alumnos', 'fk: alumno_id');
        $this->belongs_to('grupo', 'model: Gruppos', 'fk: grupo_id');

    }
}