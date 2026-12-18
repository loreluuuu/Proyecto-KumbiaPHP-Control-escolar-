<?php

class Alumnos extends ActiveRecord
{
    protected function initialize()
    {
        $this->belongs_to('carreras', 'model: Carreras', 'fk: carrera_id');
    }

}