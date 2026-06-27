<?php

namespace src\controllers;

use src\core\Controller;

class ErrorController extends Controller
{



	function __construct()
	{

		parent::__construct();

	}

	public function error404()
	{

		$this->view->loadView('error/error404');

	}


	public function error403()
	{

		$this->view->loadView('error/error403');

	}

}



?>