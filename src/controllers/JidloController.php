<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\JidloHelper;
use PDOException;

class JidloController extends Controller {
    const POVOLENE_FOTKY = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public function index()
    {
        $dnes = date('Y-m-d');
        $jidla = $this->loadModel('Jidlo')->getSNaposledy($dnes);

        $this->renderView('Jidlo/Jidla', ['jidla' => $jidla, 'dnes' => $dnes], 'Seznam jídel');
    }

    public function jidlo($id)
    {
        $jidlo = $this->loadModel('Jidlo')->get($id);

        if (!$jidlo) {
            $this->redirect('/Error');
        }

        $this->renderView('Jidlo/Jidlo', ['jidlo' => $jidlo], $jidlo['nazev']);
    }

    public function pridat()
    {
        [$nazev, $typ, $cena, $popis, $alergeny] = $this->nactiFormular('/Jidla');
        $img = $this->ulozFotku($nazev, '/Jidla');

        $this->loadModel('Jidlo')->insert($nazev, $typ, $cena, $popis, $alergeny, $img);

        $this->uspech('/Jidla', "Jídlo „{$nazev}“ bylo přidáno.");
    }

    // úprava textů jídla, případně i výměna fotky (nová fotka je nepovinná)
    public function upravit()
    {
        $model = $this->loadModel('Jidlo');
        $jidlo = $this->najdiJidlo($model);
        $zpet = "/Jidlo/{$jidlo['id']}";

        [$nazev, $typ, $cena, $popis, $alergeny] = $this->nactiFormular($zpet);
        $img = $this->ulozFotku($nazev, $zpet);

        $model->update($jidlo['id'], $nazev, $typ, $cena, $popis, $alergeny);

        if ($img) {
            $this->smazSouborFotky($jidlo['img']);
            $model->updateImg($jidlo['id'], $img);
        }

        $this->uspech($zpet, 'Změny byly uloženy.');
    }

    public function smazat()
    {
        $model = $this->loadModel('Jidlo');
        $jidlo = $this->najdiJidlo($model);

        try {
            $model->delete($jidlo['id']);
        } catch (PDOException $e) {
            // cizí klíč z tabulky Menu – jídlo už někdy bylo v menu
            $this->chyba("/Jidlo/{$jidlo['id']}", 'Jídlo už bylo v menu, proto ho nejde smazat.');
        }

        $this->smazSouborFotky($jidlo['img']);

        $this->uspech('/Jidla', "Jídlo „{$jidlo['nazev']}“ bylo smazáno.");
    }

    public function smazatFoto()
    {
        $model = $this->loadModel('Jidlo');
        $jidlo = $this->najdiJidlo($model);

        $this->smazSouborFotky($jidlo['img']);
        $model->updateImg($jidlo['id'], null);

        $this->uspech("/Jidlo/{$jidlo['id']}", 'Fotka byla smazána.');
    }

    // jídlo podle jidlo_id z formuláře; když neexistuje, vrátí uživatele na seznam
    private function najdiJidlo($model)
    {
        $jidlo = $model->get((int) ($_POST['jidlo_id'] ?? 0));

        if (!$jidlo) {
            $this->chyba('/Jidla', 'Jídlo nebylo nalezeno.');
        }

        return $jidlo;
    }

    // zkontroluje pole formuláře jídla; vrátí [nazev, typ, cena, popis, alergeny], při chybě přesměruje na $zpet
    private function nactiFormular($zpet)
    {
        $nazev    = trim($_POST['nazev'] ?? '');
        $typ      = $_POST['typ'] ?? '';
        $cena     = filter_var($_POST['cena'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 999]]);
        $popis    = trim($_POST['popis'] ?? '');
        $alergeny = JidloHelper::alergeny($_POST['alergeny'] ?? '');

        if ($nazev === '' || mb_strlen($nazev) > 50) {
            $this->chyba($zpet, 'Název musí mít 1 až 50 znaků.');
        }
        if ($typ === '' || !isset(JidloHelper::TYPY[$typ])) {
            $this->chyba($zpet, 'Vyberte typ jídla.');
        }
        if ($cena === false) {
            $this->chyba($zpet, 'Cena musí být celé číslo od 1 do 999 Kč.');
        }
        if (mb_strlen($popis) > 255) {
            $this->chyba($zpet, 'Popis může mít nejvýš 255 znaků.');
        }
        foreach ($alergeny as $a) {
            if (!ctype_digit($a) || $a < 1 || $a > 14) {
                $this->chyba($zpet, 'Alergeny zadejte jako čísla 1–14 oddělená čárkou.');
            }
        }
        $alergeny = array_unique(array_map('intval', $alergeny));
        sort($alergeny);

        return [$nazev, $typ, $cena, $popis ?: null, $alergeny ? implode(', ', $alergeny) : null];
    }

    // uloží nahranou fotku pod unikátním názvem; vrátí název souboru, nebo null, když se žádná nenahrávala
    private function ulozFotku($nazevJidla, $zpet)
    {
        $fotka = $_FILES['fotka'] ?? null;

        if (!$fotka || $fotka['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        // typ se pozná z obsahu souboru, ne z přípony (tu jde snadno podvrhnout)
        $mime = $fotka['error'] === UPLOAD_ERR_OK ? (new \finfo(FILEINFO_MIME_TYPE))->file($fotka['tmp_name']) : '';
        if (!isset(self::POVOLENE_FOTKY[$mime])) {
            $this->chyba($zpet, 'Fotka musí být obrázek JPG, PNG nebo WEBP do 8 MB.');
        }

        $nazev = $this->nazevFotky($nazevJidla, self::POVOLENE_FOTKY[$mime]);

        if (!move_uploaded_file($fotka['tmp_name'], JidloHelper::SLOZKA_FOTEK . $nazev)) {
            $this->chyba($zpet, 'Fotku se nepodařilo uložit.');
        }

        return $nazev;
    }

    // "Svíčková na smetaně" → "svickova-na-smetane-3fa9c1b2.jpg" (náhodná koncovka = unikátní název)
    private function nazevFotky($nazevJidla, $pripona)
    {
        $slug = iconv('UTF-8', 'ASCII//TRANSLIT', $nazevJidla) ?: '';
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $slug), '-'));
        $slug = substr($slug, 0, 40) ?: 'jidlo';

        return "$slug-" . bin2hex(random_bytes(4)) . ".$pripona";
    }

    private function smazSouborFotky($img)
    {
        $cesta = JidloHelper::SLOZKA_FOTEK . basename($img ?? '');

        if ($img && basename($img) !== 'default.png' && is_file($cesta)) {
            unlink($cesta);
        }
    }
}
