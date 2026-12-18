<?php

class Departamentos extends ActiveRecord
{
    protected function initialize()
    {
        $this->has_many('docentes');
    }
}