<?php

namespace Controller;

use Model\ModelFileNoSQL;
use View\ViewHomeNoSQL;

class ControllerHomeNoSQL {
    
    private ModelFileNoSQL $model;
    private ViewHomeNoSQL $view;

    public function __construct(ModelFileNoSQL $model, ViewHomeNoSQL $view)
    {
        $this->model = $model;
        $this->view = $view;
    }

    public function render():void{
        $files = $this->model->findAllNoSQL();
        $this->view->setData($files)->displayAll();
    }
}