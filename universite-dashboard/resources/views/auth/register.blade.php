<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un compte Administrateur</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">

</head>
<body>

<div class="login-container">
    <form method="POST" action="/register" class="login-form">
        @csrf
        <h2>Créer un compte</h2>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <input type="text" name="nom" placeholder="Nom complet" required value="{{ old('nom') }}">
        <input type="email" name="email" placeholder="Adresse email" required value="{{ old('email') }}">
        <input type="password" name="password" placeholder="Mot de passe" required>
        <input type="password" name="password_confirmation" placeholder="Confirmer mot de passe" required>

        <button type="submit">S'inscrire</button>

        <p class="register-link">Déjà un compte ? <a href="/login">Se connecter</a></p>
    </form>
</div>

</body>
</html>
