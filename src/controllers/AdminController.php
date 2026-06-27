<?php

namespace src\controllers;
use src\core\Controller;

class AdminController extends Controller
{




    public function index()
    {
        $this->view->loadView("admin/index");
    }
   

}
