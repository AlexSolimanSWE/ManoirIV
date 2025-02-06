<?php



namespace App\Core;



class Controller

{

protected $view;

public function __construct($view)
{
    $this->view = $view;
}

protected function view($view, $data = [])

    {

        require_once "../app/Views/{$view}.php";

    }
}