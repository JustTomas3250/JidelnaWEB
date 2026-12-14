<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Objednavky;

class ObjednavkyController extends Controller {
    public function index() {
        $objednavkyModel = $this->loadModel("Objednavky");

        $dnySMenu = $objednavkyModel->getDnySMenu();

        // kuchařka potřebuje seznam všech jídel pro okno „Přidat jídlo“
        $jidla = [];
        if (in_array(Auth::getAuthNum(), [2, 3])) {
            $den = $_GET['den'] ?? '';
            $d = \DateTime::createFromFormat('!Y-m-d', $den);
            if (!$d || $d->format('Y-m-d') !== $den) {
                $den = (new \DateTime('now', new \DateTimeZone('Europe/Prague')))->format('Y-m-d');
            }
            $jidla = $this->loadModel('Jidlo')->getSNaposledy($den);
        }

        $this->renderView(
            'Objednavky/Objednavky',
            [
                "dnySMenu" => $dnySMenu,
                "menu" => $objednavkyModel->getAll(),
                "objednavky" => $objednavkyModel->getObjednavky(),
                "jidla" => $jidla
            ]
        );
    }

    // POST /Pridat – kuchařka přidá jedno nebo více jídel do menu na daný den
    public function pridat() {
        $datum = $this->overitPozadavek();
        $jidlaId = array_unique(array_map('intval', (array) ($_POST['jidla'] ?? [])));

        $model = $this->loadModel('Objednavky');
        foreach (array_slice($jidlaId, 0, 20) as $jidloId) {
            if ($jidloId > 0) {
                $model->pridejDoMenu($datum, $jidloId);
            }
        }

        $this->redirect('/Objednavky?den=' . $datum);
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

    public function smazat() {
        $datum = $this->overitPozadavek();
        $jidloId = (int) ($_POST['jidlo_id'] ?? 0);

        try {
            $this->loadModel('Objednavky')->smazZMenu($datum, $jidloId);
        } catch (\PDOException $e) {
            // jídlo ten den není v menu → spadne na cizím klíči
        }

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
