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

    public function ucet() {
        $this->renderView('Auth/Ucet');
    }
}

?>
