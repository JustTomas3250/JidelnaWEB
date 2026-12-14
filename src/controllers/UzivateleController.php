<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;

class UzivateleController extends Controller {
    public function index($type) {
        $uzivateleModel = $this->loadModel('Uzivatele');
        
        $typ = $this->getNumFromStr($type);

        if ($typ == 0)
            $this->redirect('/Error');

        $zprava = $_SESSION['uzivatele_zprava'] ?? null;
        unset($_SESSION['uzivatele_zprava']);

        $this->renderView('Uzivatele/Uzivatele', ["uzivatele" => $uzivateleModel->getOpravneni($typ), "typ" => $typ, "zprava" => $zprava]);
    }

    public function upravit() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            $this->redirect('/Uzivatele');
        }

        $jmeno = $_POST['jmeno'];
        $email = $_POST['email'];
        $porce = $_POST['porce'];
        $prava = $_POST['prava'];
        $id = $_POST['uzivatel_id'];

        $uzivateleModel = $this->loadModel('Uzivatele');

        $uzivateleModel->upravit($id, $jmeno, $email, $porce);
        $uzivateleModel->upravitPrava($id, $prava);

        $this->redirect("Uzivatele/" . $this->getStrFromNum($prava));
    }

    public function pridat() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            $this->redirect('/Uzivatele');
        }

        $jmeno = $_POST['jmeno'];
        $email = $_POST['email'];
        $porce = $_POST['porce'];
        $prava = $_POST['prava'];

        if ($prava == 3 && Auth::getAuthNum() != 4)
            $this->redirect("Uzivatele/" . $this->getStrFromNum($prava));

        $uzivateleModel = $this->loadModel('Uzivatele');

        $heslo = $this->generovatHeslo();

        $uzivateleModel->pridat($jmeno, $heslo, $email, $porce, $prava);

        $this->redirect("Uzivatele/" . $this->getStrFromNum($prava));
    }

    public function resetovatHeslo() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            $this->redirect('/Uzivatele/stravnici');
        }

        $uzivateleModel = $this->loadModel('Uzivatele');

        $id = (int) ($_POST['uzivatel_id'] ?? 0);
        $cil = $uzivateleModel->get($id);

        if (!$cil) {
            $this->redirect('/Uzivatele/stravnici');
        }

        $zpet = "/Uzivatele/" . ($this->getStrFromNum($cil['opravneni']) ?: 'stravnici');

        // adminům a super adminům může heslo resetovat jen super admin
        if ($cil['opravneni'] > 2 && Auth::getAuthNum() != 4) {
            $this->redirect($zpet);
        }

        $uzivateleModel->resetovatHeslo($id, $this->generovatHeslo());

        $_SESSION['uzivatele_zprava'] = "Heslo uživatele {$cil['jmeno']} bylo obnoveno na výchozí. Při dalším přihlášení si ho bude muset změnit.";
        $this->redirect($zpet);
    }

    private function getNumFromStr($type) {
        if ($type == 'stravnici') return 1;
        if ($type == 'kuchari') return 2;
        if ($type == 'admini') return 3;
        return 0;
    }

    private function getStrFromNum($type) {
        if ($type == 1) return 'stravnici';
        if ($type == 2) return 'kuchari';
        if ($type == 3) return 'admini';
        return '';
    }

    private function generovatHeslo() {
        $heslo = "heslo";

        return password_hash($heslo, PASSWORD_DEFAULT);
    }
}

?>