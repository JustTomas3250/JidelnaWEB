<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Objednavky;

class ObjednavkyController extends Controller {
    public function index() {
        $objednavkyModel = $this->loadModel("Objednavky");

        $dnySMenu = $objednavkyModel->getDnySMenu();

        $this->renderView(
            'Objednavky/Objednavky',
            [
                "dnySMenu" => $dnySMenu,
                "menu" => $objednavkyModel->getAll(),
                "objednavky" => $objednavkyModel->getObjednavky()
            ]
        );
    }

    // POST /Objednat – objedná (nebo změní) jídlo na daný den
    public function objednat() {
        $datum = $this->overitPozadavek();
        $jidloId = (int) ($_POST['jidlo_id'] ?? 0);

        try {
            $this->loadModel('Objednavky')->objednej($datum, $jidloId);
        } catch (\PDOException $e) {
            // jídlo ten den není v menu → spadne na cizím klíči
        }

        $this->redirect('/Objednavky?den=' . $datum);
    }

    // POST /Zrusit – zruší objednávku na daný den
    public function zrusit() {
        $datum = $this->overitPozadavek();

        $this->loadModel('Objednavky')->zrus($datum);

        $this->redirect('/Objednavky?den=' . $datum);
    }

    /**
     * Společné kontroly pro objednání i zrušení: POST, CSRF token, platné datum a uzávěrka.
     * Když něco nesedí, přesměruje zpět. Jinak vrátí datum ve formátu Y-m-d.
     */
    private function overitPozadavek() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            $this->redirect('/Objednavky');
        }

        $datum = $_POST['datum'] ?? '';
        $d = \DateTime::createFromFormat('!Y-m-d', $datum);
        if (!$d || $d->format('Y-m-d') !== $datum) {
            $this->redirect('/Objednavky');
        }

        if (!Objednavky::lzeObjednat($datum)) {
            $this->redirect('/Objednavky?den=' . $datum);
        }

        return $datum;
    }
}
?>
