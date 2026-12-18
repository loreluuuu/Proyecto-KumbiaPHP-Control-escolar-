<?php

class Docentes extends ActiveRecord
{
    protected function initialize()
    {
        $this->belongs_to('departamentos', 'model: Departamentos', 'fk: departamento_id');
    }
}