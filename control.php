<?php
class Controller {
    public function view($view, $data = []) {
        $viewPath = __DIR__ . "/../app/views/" . $view . ".php";
        require $viewPath;
    }
}