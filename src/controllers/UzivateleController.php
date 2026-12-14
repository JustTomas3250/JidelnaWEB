<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Uzivatel;
use PDOException;

class UzivateleController extends Controller {
    // záložka v URL => oprávnění (super admini se nezobrazují ani nespravují)
    const ZALOZKY = ['stravnici' => 1, 'kuchari' => 2, 'admini' => 3];

    // heslo nových a resetovaných účtů – uživatel si ho musí při přihlášení změnit
    const VYCHOZI_HESLO = 'heslo';

    public function index($zalozka)
    {
        $opravneni = self::ZALOZKY[$zalozka] ?? null;

        if (!$opravneni) {
            $this->redirect('/Error');
        }

        $this->renderView('Uzivatele/Uzivatele', [
            'uzivatele' => $this->loadModel('Uzivatel')->getPodleOpravneni($opravneni),
            'typ'       => $opravneni,
            'muzeUpravovat' => $this->muzeSpravovat($opravneni),
        ], 'Uživatelé');
    }

    public function pridat()
    {
        [$jmeno, $email, $porce, $prava] = $this->nactiFormular(3);

        try {
            $this->loadModel('Uzivatel')->pridat($jmeno, password_hash(self::VYCHOZI_HESLO, PASSWORD_DEFAULT), $email, $porce, $prava);
        } catch (PDOException $e) {
            $this->chyba($this->zalozka($prava), "E-mail $email už používá jiný uživatel.");
        }

        $this->uspech($this->zalozka($prava), "Uživatel $jmeno byl přidán s výchozím heslem „" . self::VYCHOZI_HESLO . "“.");
    }

    public function upravit()
    {
        $model = $this->loadModel('Uzivatel');
        $cil = $this->najdiUzivatele($model);

        // porce se ve formuláři ukazuje jen u strávníků – jinak zůstane původní
        [$jmeno, $email, $porce, $prava] = $this->nactiFormular($cil['velikost_porce']);

        try {
            $model->upravit($cil['id'], $jmeno, $email, $porce, $prava);
        } catch (PDOException $e) {
            $this->chyba($this->zalozka($cil['opravneni']), "E-mail $email už používá jiný uživatel.");
        }

        $this->uspech($this->zalozka($prava), "Uživatel $jmeno byl upraven.");
    }

    public function resetovatHeslo()
    {
        $model = $this->loadModel('Uzivatel');
        $cil = $this->najdiUzivatele($model);

        $model->nastavHeslo($cil['id'], password_hash(self::VYCHOZI_HESLO, PASSWORD_DEFAULT), true);

        $this->uspech($this->zalozka($cil['opravneni']),
            "Heslo uživatele {$cil['jmeno']} bylo obnoveno na „" . self::VYCHOZI_HESLO . "“. Při dalším přihlášení si ho bude muset změnit.");
    }

    // admin spravuje strávníky a kuchaře, super admin navíc adminy
    private function muzeSpravovat($opravneni)
    {
        return in_array($opravneni, [1, 2]) || ($opravneni == 3 && Auth::getAuthNum() == 4);
    }

    private function zalozka($opravneni)
    {
        return '/Uzivatele/' . (array_search($opravneni, self::ZALOZKY) ?: 'stravnici');
    }

    // uživatel podle uzivatel_id z formuláře, kterého smí přihlášený spravovat
    private function najdiUzivatele($model)
    {
        $cil = $model->get((int) ($_POST['uzivatel_id'] ?? 0));

        if (!$cil || !$this->muzeSpravovat($cil['opravneni'])) {
            $this->chyba('/Uzivatele/stravnici', 'Tohoto uživatele nemůžete upravovat.');
        }

        return $cil;
    }

    // zkontroluje pole formuláře uživatele; vrátí [jmeno, email, porce, opravneni], při chybě přesměruje zpět
    private function nactiFormular($vychoziPorce)
    {
        $jmeno = trim($_POST['jmeno'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $porce = (int) ($_POST['porce'] ?? $vychoziPorce);
        $prava = (int) ($_POST['prava'] ?? 0);
        $zpet  = $this->zalozka($prava);

        if (!$this->muzeSpravovat($prava)) {
            $this->chyba($zpet, 'Toto oprávnění nemůžete přidělit.');
        }
        if ($jmeno === '' || mb_strlen($jmeno) > 100) {
            $this->chyba($zpet, 'Jméno musí mít 1 až 100 znaků.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
            $this->chyba($zpet, 'Zadejte platný e-mail.');
        }
        if (!isset(Uzivatel::PORCE[$porce])) {
            $this->chyba($zpet, 'Vyberte velikost porce.');
        }

        return [$jmeno, $email, $porce, $prava];
    }
}
