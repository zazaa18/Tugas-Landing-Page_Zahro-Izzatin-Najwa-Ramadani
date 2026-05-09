<?php

class Controller {

    public function view($view, $data = [])
    {
        extract($data);

        require 'views/header.php';
        require 'views/' . $view . '.php';
        require 'views/footer.php';
    }
}