<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">@vite(['resources/css/app.css'])<title>Connexion Admin</title></head>
<body>
<main class="login-page">
    <form class="login-card" method="POST" action="{{ route('login.submit') }}">
        @csrf
        <a class="brand" href="{{ url('/') }}"><span>AZLA</span>-STORE</a>
        <h1>Administration</h1>
        @if($errors->any())<div class="errors">{{ $errors->first() }}</div>@endif
        <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
        <label>Mot de passe<input type="password" name="password" required></label>
        <button class="btn btn-dark" type="submit">Se connecter</button>
    </form>
</main>
</body>
</html>
