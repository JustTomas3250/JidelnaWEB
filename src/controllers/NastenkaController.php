<?php
namespace App\Controllers;

use App\Core\Controller;

class NastenkaController extends Controller {
    public function index()
    {
        $objednavkyModel = $this->loadModel("Objednavky");

        $this->renderView('Nastenka/Nastenka', ["dnesniJidlo" => $objednavkyModel->getToday()], "Nástěnka");
    }
}
?>