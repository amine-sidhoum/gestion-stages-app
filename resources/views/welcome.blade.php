<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>
<body>

    <a href="{{ url('/login') }}" class="admin-link">Connexion</a>

    <div class="welcome-container">
        <div class="welcome-card">

            <div class="badge">Faculté des Sciences</div>

            <h1>Demande de Stage</h1>
            <p class="subtitle">Bienvenue sur la plateforme de gestion des demandes de stage de la Faculté des Sciences. Cliquez ci-dessous pour soumettre votre demande.</p>

            <a href="{{ url('/stage/create') }}" class="btn stage-btn">Envoyer une demande de stage</a>

            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <p>Remplissez le formulaire avec vos informations</p>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <p>Joignez votre CV </p>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <p>Recevez une réponse par email</p>
                </div>
            </div>

            <div class="footer-note">
                Besoin d'aide ? Contactez le service de scolarité de la Faculté des Sciences.
            </div>

        </div>
    </div>

</body>
</html>
