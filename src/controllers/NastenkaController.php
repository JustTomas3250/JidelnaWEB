<?php

namespace App\Controllers;

use App\Core\Controller;

class NastenkaController extends Controller {
    public function index()
    {
        $this->renderView('Nastenka/Nastenka');
    }
}

?>