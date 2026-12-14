<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Objednavky;

class NastenkaController extends Controller {
    public function index()
    {
        $prava = Auth::getAuthNum();
        $model = $this->loadModel('Objednavky');
        $dnes  = date('Y-m-d');
        $data  = [];

        if ($prava <= 3) {
            // dnešek a zítřek: menu s počty objednávek a moje objednávka
            foreach ([$dnes, date('Y-m-d', strtotime('+1 day'))] as $datum) {
                $data['dny'][$datum] = ['menu' => $model->getMenu($datum), 'objednavka' => $model->getObjednavka($datum)];
            }
        }

        if ($prava == 1) {
            // dalších pár objednávek po zítřku
            $dalsi = array_filter($model->getObjednavky(), fn ($o) => $o['datum'] > array_key_last($data['dny']));
            usort($dalsi, fn ($a, $b) => strcmp($a['datum'], $b['datum']));
            $data['dalsi'] = array_slice($dalsi, 0, 4);
        }

        if (Auth::jeKuchar()) {
            // pracovní dny v příštích 14 dnech bez menu, které jde ještě doplnit
            $variSe = array_flip($model->getDnySMenu());
            $data['bezMenu'] = [];
            for ($i = 1; $i <= 14; $i++) {
                $datum = date('Y-m-d', strtotime("+$i day"));
                if (date('N', strtotime($datum)) <= 5 && !isset($variSe[$datum]) && Objednavky::lzeObjednat($datum)) {
                    $data['bezMenu'][] = $datum;
                }
            }
        }

        if ($prava >= 3) {
            $data['pocty'] = $this->loadModel('Uzivatel')->getPocty();
        }

        $this->renderView('Nastenka/Nastenka', $data, 'Nástěnka');
    }
}
