<?php

class Aulas extends ActiveRecord
{
    protected function initialize()
    {
        $this->has_many('grupos', 'model: Grupos', 'fk: aula_id');
    }
}