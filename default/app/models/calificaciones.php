<?php

class Calificaciones extends ActiveRecord
{
    protected function initialize()
    {
        $this->belongs_to('inscripciones', 'model: Inscripciones', 'fk: inscripcion_id');
    }
}