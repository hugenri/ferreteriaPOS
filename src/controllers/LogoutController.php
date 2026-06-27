<?php

namespace src\controllers;

use src\core\Controller;
use src\core\Session;

class LogoutController extends Controller{

    private $session;

    function __construct(){

        parent::__construct();

		$this->session = new Session();
    }



    public function index() {        
        // Cerrar la sesión
        $this->session->closeSession();
            $this->redirect('login');
       
    }
}


