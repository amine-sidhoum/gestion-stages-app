<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <div class="form">

        <form action="/login-admin" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="a1">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="a1">
                <label>mot de passe</label>
                <input type="password" name="password" required>
            </div>
            @if ($errors->any())
                <div style="background-color: #fee2e2; border: 1px solid #ef4444; color: #b91c1c; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 15px; text-align: center; font-weight: 500;">
                    Mot de passe ou email incorrect.
                </div>
            @endif
            <button type="submit" class="submit-btn">Connexion</button>
            <a href="{{ url('/') }}" class="cancel-btn">Annuler</a>

        </form>
    </div>
</body>
</html>
