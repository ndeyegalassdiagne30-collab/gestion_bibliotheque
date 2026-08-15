<div class="max-w-md mx-auto mt-10">
    <div class="card p-8">
        <h1 class="page-title text-center">Connexion</h1>
        <p class="muted text-center text-sm mt-1 mb-7">Accédez à votre espace</p>

        <form method="post" action="<?= $base ?>/login" class="space-y-5">
            <input type="hidden" name="_token" value="<?= csrf() ?>">

            <div>
                <label for="email" class="label">Adresse e-mail</label>
                <input type="email" id="email" name="email" required class="input">
            </div>

            <div>
                <label for="password" class="label">Mot de passe</label>
                <input type="password" id="password" name="password" required class="input">
            </div>

            <button type="submit" class="btn btn-primary w-full">Se connecter</button>
        </form>
    </div>
</div>
