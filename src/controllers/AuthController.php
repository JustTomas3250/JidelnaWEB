<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;

class AuthController extends Controller {
    /**
     * GET  /Prihlaseni – zobrazí formulář
     * POST /Prihlaseni – zpracuje přihlášení
     */
    public function login()
    {
        if (Auth::check()) {
            $this->redirect('/');
        }

        $error = null;
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['heslo'] ?? '';

            if (!Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
                $error = 'Platnost formuláře vypršela, zkuste to prosím znovu.';
            } elseif ($email === '' || $password === '') {
                $error = 'Vyplňte e-mail i heslo.';
            } elseif (Auth::attempt($email, $password)) {
                $this->redirect('/');
            } else {
                $error = 'Nesprávný e-mail nebo heslo.';
            }
        }

        $this->renderView('Auth/Prihlaseni', [
            'error' => $error,
            'email' => $email,
        ], 'Přihlášení');
    }

    // POST /Odhlaseni – odhlášení (jen POST s CSRF tokenem, aby nešlo odhlásit cizím odkazem)
    public function logout()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            Auth::logout();
            $this->redirect('/Prihlaseni');
        }

        $this->redirect('/');
    }

    // GET /Ucet – informace o uživateli a formulář pro změnu hesla
    public function ucet()
    {
        // jednorázové zprávy po změně hesla (Post/Redirect/Get)
        $chyba = $_SESSION['ucet_chyba'] ?? null;
        $uspech = $_SESSION['ucet_uspech'] ?? null;
        unset($_SESSION['ucet_chyba'], $_SESSION['ucet_uspech']);

        $this->renderView('Auth/Ucet', [
            'chyba'  => $chyba,
            'uspech' => $uspech,
        ], 'Účet');
    }

    // POST /ZmenitHeslo – změna hesla (při prvním přihlášení povinná)
    public function zmenitHeslo()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::verifyCsrf($_POST['csrf_token'] ?? null)) {
            $this->redirect('/Ucet');
        }

        $soucasne = $_POST['soucasne_heslo'] ?? '';
        $nove     = $_POST['nove_heslo'] ?? '';
        $znovu    = $_POST['nove_heslo_znovu'] ?? '';

        $model = $this->loadModel('Uzivatel');
        $id = Auth::user()['id'];

        $chyba = null;
        if (!password_verify($soucasne, $model->getHash($id) ?? '')) {
            $chyba = 'Současné heslo není správně.';
        } elseif (mb_strlen($nove) < 8) {
            $chyba = 'Nové heslo musí mít alespoň 8 znaků.';
        } elseif ($nove !== $znovu) {
            $chyba = 'Nová hesla se neshodují.';
        } elseif ($nove === $soucasne) {
            $chyba = 'Nové heslo musí být jiné než současné.';
        }

        if ($chyba) {
            $_SESSION['ucet_chyba'] = $chyba;
            $this->redirect('/Ucet');
        }

        $model->zmenHeslo($id, password_hash($nove, PASSWORD_DEFAULT));
        session_regenerate_id(true);

        $_SESSION['ucet_uspech'] = 'Heslo bylo úspěšně změněno.';
        $this->redirect('/Ucet');
    }
}

?>
