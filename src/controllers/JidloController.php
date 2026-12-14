<?php

namespace App\Controllers;

use App\Core\Auth;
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

        if (!$jidlo)
            $this->redirect("/Error");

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

    /**
     * Bezpečný a unikátní název souboru pro fotku jídla.
     * "Svíčková na smetaně" → "svickova-na-smetane-3fa9c1b2.jpg"
     */
    private function nazevFotky($nazevJidla, $pripona)
    {
        // diakritika pryč, vše kromě písmen a číslic → pomlčka, malá písmena
        $slug = iconv('UTF-8', 'ASCII//TRANSLIT', $nazevJidla) ?: '';
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $slug), '-'));
        $slug = substr($slug, 0, 40) ?: 'jidlo';

        // náhodná koncovka zajistí unikátnost (i u dvou jídel se stejným názvem)
        return "$slug-" . bin2hex(random_bytes(4)) . ".$pripona";
    }

    public function pridat() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            $this->redirect('/Jidla');
        }

        $jidloModel = $this->loadModel('Jidlo');

        $nazev = $_POST['nazev'];
        $typ = $_POST['typ'];
        $popis = $_POST['popis'] ?? null;
        $alergeny = $_POST['alergeny'] ?? null;
        $fotka = $_FILES['fotka'] ?? null;

        $jeFotka = true;

        $povolene = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $nazevFotky = '';
        if (!$fotka || $fotka['error'] !== UPLOAD_ERR_OK) {
            $jeFotka = false;
        }
        else {
            $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($fotka['tmp_name']);
            if (!isset($povolene[$mime])) {
                $jeFotka = false;
            }
            else {
                $nazevFotky = $this->nazevFotky($nazev, $povolene[$mime]);
            }
        }

        if ($jeFotka && !move_uploaded_file($fotka['tmp_name'], "../public/data/jidla/$nazevFotky")) {
            $jeFotka = false;
        }

        $jidloModel->insert($nazev, $typ, $popis, $alergeny, $jeFotka ? $nazevFotky : null);

        $this->redirect('/Jidla');
    }

    public function smazat() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            $this->redirect('/Jidla');
        }

        $jidloModel = $this->loadModel('Jidlo');

        $jidloId = $_POST['jidlo_id'];

        $jidlo = $jidloModel->get($jidloId);

        if ($jidlo['img'] != null) {
            unlink("../public/data/jidla/" . $jidlo['img']);
        }

        $jidloModel->delete($jidloId);

        $this->redirect('/Jidla');
    }

    public function zmenit() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            $this->redirect('/Jidla');
        }

        $jidloId = (int) ($_POST['jidlo_id'] ?? 0);
        $text = $_POST['input_text'];
        $type = $_POST['zmenit_text'];

        $jidloModel = $this->loadModel('Jidlo');

        $jidloModel->updateValue($type, $text, $jidloId);

        $this->redirect("/Jidlo/$jidloId");
    }

    public function upravitFoto() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            $this->redirect('/Jidla');
        }

        $jidloId = (int) ($_POST['jidlo_id'] ?? 0);
        $fotka = $_FILES['fotka'] ?? null;
        
        if (!$fotka || $fotka['error'] !== UPLOAD_ERR_OK) {
            $this->redirect("/Jidlo/$jidloId");
        }

        $povolene = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($fotka['tmp_name']);
        if (!isset($povolene[$mime])) {
            $this->redirect("/Jidlo/$jidloId");
        }

        $jidloModel = $this->loadModel('Jidlo');
        $jidlo = $jidloModel->get($jidloId);

        $nazev = $this->nazevFotky($jidlo['nazev'], $povolene[$mime]);

        if (move_uploaded_file($fotka['tmp_name'], "../public/data/jidla/$nazev")) {
            $oldImg = $jidlo['img'];
            unlink("../public/data/jidla/$oldImg");

            $jidloModel->updateImg($jidloId, $nazev);
        }

        $this->redirect("/Jidlo/$jidloId");
    }

    public function smazatFoto() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            $this->redirect('/Jidla');
        }

        $jidloModel = $this->loadModel('Jidlo');

        $jidloId = (int) ($_POST['jidlo_id'] ?? 0);
        $img = $jidloModel->get($jidloId)['img'];

        unlink("../public/data/jidla/$img");

        $jidloModel->updateImg($jidloId, '');

        $this->redirect("/Jidlo/$jidloId");
    }
}

?>