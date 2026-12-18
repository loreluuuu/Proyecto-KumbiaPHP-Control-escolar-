<?php

class Periodos extends ActiveRecord
{
    protected function initialize()
    {
        $this->has_many('grupos', 'model: Grupos', 'fk: periodo_id');
    }
}