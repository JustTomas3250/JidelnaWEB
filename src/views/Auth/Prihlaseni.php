<?php
/** @var string|null $error */
/** @var string $email */

use App\Core\Auth;
?>
<div class="mx-auto mt-6 w-full max-w-md">
    <div class="mb-6 text-center">
        <span class="mx-auto grid size-20 place-items-center rounded-full bg-tangerine text-4xl shadow-[0_5px_0_0_var(--color-tangerine-dark)]" aria-hidden="true">🍽️</span>
        <h1 class="mt-4 text-4xl">Školní jídelna</h1>
        <p class="mt-1 text-ink-soft">Přihlas se a mrkni, co je dobrého.</p>
    </div>

    <div class="card bg-white">
        <?php if ($error) : ?>
            <p class="mb-5 rounded-2xl bg-rose px-4 py-3 font-semibold" role="alert">
                <span aria-hidden="true">😕</span> <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form method="post" action="/Prihlaseni" class="flex flex-col gap-4">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Auth::csrfToken()) ?>">

            <label class="flex flex-col gap-1.5">
                <span class="font-semibold">Školní e-mail</span>
                <input type="email" name="email" required autofocus autocomplete="username"
                       placeholder="prijmeni@students.skola.cz"
                       value="<?= htmlspecialchars($email) ?>"
                       class="input">
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-semibold">Heslo</span>
                <input type="password" name="heslo" required autocomplete="current-password" class="input">
            </label>

            <button type="submit" class="btn btn-primary mt-2 w-full text-lg">Přihlásit se</button>
        </form>
    </div>

    <p class="mt-6 text-center text-sm text-ink-soft">
        Přístupové údaje ti přidělí správce jídelny.
    </p>
</div>
