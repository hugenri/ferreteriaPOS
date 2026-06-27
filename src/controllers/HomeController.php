<?php

namespace src\controllers;

use src\core\Controller;

class HomeController extends Controller{
	
	
    
	
	 public function index() {
                $this->view->loadView("home/index");
    }
	
	
}
