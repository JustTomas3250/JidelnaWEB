<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;

class AuthController extends Controller {
    // GET zobrazí přihlašovací formulář, POST přihlásí
    public function login()
    {
        if (Auth::check()) {
            $this->redirect('/');
        }

        $error = null;
        $email = trim($_POST['email'] ?? '');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['heslo'] ?? '';

            if ($email === '' || $password === '') {
                $error = 'Vyplňte e-mail i heslo.';
            } elseif (Auth::attempt($email, $password)) {
                $this->redirect('/');
            } else {
                $error = 'Nesprávný e-mail nebo heslo.';
            }
        }

        $this->renderView('Auth/Prihlaseni', ['error' => $error, 'email' => $email], 'Přihlášení');
    }

    // odhlášení (jen POST)
    public function logout()
    {
        Auth::logout();
        Auth::startSession();
        $this->uspech('/Prihlaseni', 'Odhlášení proběhlo úspěšně.');
    }

    //stránka účet
    public function ucet()
    {
        $this->renderView('Auth/Ucet', [], 'Účet');
    }

    // změna hesla
    public function zmenitHeslo()
    {
        $soucasne = $_POST['soucasne_heslo'] ?? '';
        $nove     = $_POST['nove_heslo'] ?? '';
        $znovu    = $_POST['nove_heslo_znovu'] ?? '';

        $model = $this->loadModel('Uzivatel');
        $id = Auth::user()['id'];

        if (!password_verify($soucasne, $model->getHash($id) ?? '')) {
            $this->chyba('/Ucet', 'Současné heslo není správně.');
        }
        if (mb_strlen($nove) < 8) {
            $this->chyba('/Ucet', 'Nové heslo musí mít alespoň 8 znaků.');
        }
        if ($nove !== $znovu) {
            $this->chyba('/Ucet', 'Nová hesla se neshodují.');
        }
        if ($nove === $soucasne) {
            $this->chyba('/Ucet', 'Nové heslo musí být jiné než současné.');
        }

        $model->nastavHeslo($id, password_hash($nove, PASSWORD_DEFAULT), false);
        session_regenerate_id(true);

        $this->uspech('/Ucet', 'Heslo bylo úspěšně změněno.');
    }
}
