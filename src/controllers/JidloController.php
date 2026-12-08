<?php

namespace App\Controllers;

use App\Core\Controller;

class JidloController extends Controller {
    public function index()
    {
        $jidloModel = $this->loadModel("Jidlo");

        // všechna jídla i s datem, kdy se naposledy vařila (vzhledem k dnešku)
        $dnes = (new \DateTime('now', new \DateTimeZone('Europe/Prague')))->format('Y-m-d');
        $jidla = $jidloModel->getSNaposledy($dnes);

        foreach ($jidla as &$jidlo) {
            $jidlo['img'] = $this->pathToImg($jidlo['img'] ?? '');
        }

        $this->renderView('Jidlo/Jidla', ["jidla" => $jidla, "dnes" => $dnes], "Seznam jídel");
    }

    public function jidlo($id)
    {
        $jidloModel = $this->loadModel("Jidlo");

        $jidlo = $jidloModel->get($id);
        $jidlo['img'] = $this->pathToImg($jidlo['img'] ?? '');

        $this->renderView('Jidlo/Jidlo', ["jidlo" => $jidlo], $jidlo['nazev']);
    }

    /** Vrátí veřejnou URL obrázku jídla, nebo výchozí obrázek, když soubor neexistuje. */
    private function pathToImg($img)
    {
        $img = basename($img ?? '');

        if ($img === '' || !is_file("../public/data/jidla/$img")) {
            $img = 'default.png';
        }

        return "/data/jidla/$img";
    }
}

?>