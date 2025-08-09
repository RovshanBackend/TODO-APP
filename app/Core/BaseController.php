<?php

namespace App\Core;
use Carbon\Carbon;

class BaseController {

    public function render($view, $data = []) {
        
        Carbon::setLocale('az');
        $data ['Carbon'] = new Carbon();
        extract($data);


        
        require_once __DIR__ . "/../Views/layouts/header.php";
        require_once __DIR__ . "/../Views/$view.php";
        require_once __DIR__ . "/../Views/layouts/footer.php";
    }
}