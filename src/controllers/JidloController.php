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

        $nazev = "jidlo-$jidloId-" . bin2hex(random_bytes(4)) . '.' . $povolene[$mime];

        $jidloModel = $this->loadModel('Jidlo');

        if (move_uploaded_file($fotka['tmp_name'], "../public/data/jidla/$nazev")) {
            $oldImg = $jidloModel->get($jidloId)['img'];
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