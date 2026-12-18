<?php

class Carreras extends ActiveRecord
{
    protected function initialize()
    {
        $this->has_many('alumnos', 'model: Alumnos', 'fk: carrera_id');
        $this->has_many('materias', 'model: Materias', 'fk: carrera_id');
    }
}