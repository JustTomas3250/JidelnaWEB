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

        $this->renderView('Uzivatele/Uzivatele', ["uzivatele" => $uzivateleModel->getOpravneni($typ), "typ" => $typ]);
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
        $heslo = "heslo123";

        return password_hash($heslo, PASSWORD_DEFAULT);
    }
}

?>