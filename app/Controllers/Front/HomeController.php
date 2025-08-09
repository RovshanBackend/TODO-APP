<?php

namespace App\Controllers\Front;
use App\Core\BaseController;

class HomeController extends BaseController {

    public function index() {

        $title = 'Xoş gəldiniz!';
        $description = 'Burada əsas məzmun olacaq.';

        $this->render("front/home", ['title' => $title, 'description' => $description]);
    }
}