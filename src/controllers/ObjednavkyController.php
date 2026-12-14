<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Objednavky;
use DateTime;
use PDOException;

class ObjednavkyController extends Controller {
    public function index()
    {
        $model = $this->loadModel('Objednavky');
        $den = $this->platneDatum($_GET['den'] ?? '') ?? date('Y-m-d');

        $this->renderView('Objednavky/Objednavky', [
            'vybrany'    => $den,
            'dnySMenu'   => $model->getDnySMenu(),
            'dnesniMenu' => $model->getMenu($den),
            'objednavky' => $model->getObjednavky(),
            // kuchař potřebuje seznam všech jídel pro okno „Přidat jídlo do menu“
            'jidla'      => Auth::jeKuchar() ? $this->loadModel('Jidlo')->getSNaposledy($den) : [],
        ], 'Objednávky');
    }

    // strávník objedná (nebo změní) jídlo na daný den
    public function objednat()
    {
        $datum = $this->overitDatum();

        try {
            $this->loadModel('Objednavky')->objednej($datum, (int) ($_POST['jidlo_id'] ?? 0));
        } catch (PDOException $e) {
            // cizí klíč – jídlo ten den není v menu
            $this->chyba("/Objednavky?den=$datum", 'Toto jídlo se v tento den nevaří.');
        }

        $this->uspech("/Objednavky?den=$datum", 'Jídlo bylo objednáno.');
    }

    public function zrusit()
    {
        $datum = $this->overitDatum();

        $this->loadModel('Objednavky')->zrus($datum);

        $this->uspech("/Objednavky?den=$datum", 'Objednávka byla zrušena.');
    }

    // kuchař přidá jedno nebo víc jídel do menu
    public function pridat()
    {
        $datum = $this->overitDatum();
        $jidlaId = array_filter(array_unique(array_map('intval', (array) ($_POST['jidla'] ?? []))));

        if (!$jidlaId) {
            $this->chyba("/Objednavky?den=$datum", 'Vyberte alespoň jedno jídlo.');
        }

        $model = $this->loadModel('Objednavky');
        try {
            foreach ($jidlaId as $jidloId) {
                $model->pridejDoMenu($datum, $jidloId);
            }
        } catch (PDOException $e) {
            // cizí klíč – jídlo mezitím někdo smazal
            $this->chyba("/Objednavky?den=$datum", 'Některé jídlo už neexistuje.');
        }

        $this->uspech("/Objednavky?den=$datum", count($jidlaId) === 1 ? 'Jídlo bylo přidáno do menu.' : 'Jídla byla přidána do menu.');
    }

    public function smazat()
    {
        $datum = $this->overitDatum();

        try {
            $this->loadModel('Objednavky')->smazZMenu($datum, (int) ($_POST['jidlo_id'] ?? 0));
        } catch (PDOException $e) {
            // cizí klíč z tabulky Objednavky
            $this->chyba("/Objednavky?den=$datum", 'Jídlo si už někdo objednal, nejde ho smazat.');
        }

        $this->uspech("/Objednavky?den=$datum", 'Jídlo bylo smazáno z menu.');
    }

    // datum z formuláře musí být platné a před uzávěrkou; vrátí ho ve tvaru Y-m-d
    private function overitDatum()
    {
        $datum = $this->platneDatum($_POST['datum'] ?? '');

        if (!$datum) {
            $this->chyba('/Objednavky', 'Neplatné datum.');
        }
        if (!Objednavky::lzeObjednat($datum)) {
            $this->chyba("/Objednavky?den=$datum", 'Uzávěrka na tento den už proběhla.');
        }

        return $datum;
    }

    // "2026-12-14" → stejný text; nesmysl jako "2026-02-31" → null
    private function platneDatum($text)
    {
        if (!is_string($text)) {
            return null;
        }
        $d = DateTime::createFromFormat('!Y-m-d', $text);
        return ($d && $d->format('Y-m-d') === $text) ? $text : null;
    }
}
