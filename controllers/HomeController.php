<?php

require_once 'core/Controller.php';
require_once 'models/Menu.php';

class HomeController extends Controller {

    public function index()
    {
        $menuModel = new Menu();

        $menu = $menuModel->getMenu();

        $this->view('home', [
            'menu' => $menu
        ]);
    }
}