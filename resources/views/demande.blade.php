<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demande</title>
    <link rel="stylesheet" href="{{ asset('css/demande.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="form-container">
        <h2 class="badge">Informations de l'Étudiant</h2>

        <form action="/submit-student" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Nom :</label>
                <input type="text" name="nom" placeholder="Entrez votre nom" pattern="[A-Z a-z]{3,20}" required>
            </div>

            <div class="form-group">
                <label>Prénom :</label>
                <input type="text" name="prenom" placeholder="Entrez votre prenom" required pattern="[A-Z a-z]{3,20}">
            </div>

            <div class="form-group">
                <label>Filière :</label>
                <input type="text" name="filiere" placeholder="Ex: Génie Informatique" required maxlength="50">
            </div>

            <div class="form-group">
                <label>Niveau :</label>
                <select name="niveau" required>
                    <option value="">Choisir le niveau</option>
                    <option value="1ère année">1ère année</option>
                    <option value="2ème année">2ème année</option>
                    <option value="3ème année">3ème année</option>
                    <option value="4ème année">4ème année</option>
                    <option value="5ème année">5ème année</option>
                    <option value="diplome">Diplôme</option>
                </select>
            </div>

            <div class="form-group">
                <label>Nom de l'école :</label>
                <input type="text" name="ecole" placeholder="Nom de votre école" required>
            </div>

            <div class="form-group">
                <label>CNE :</label>
                <input type="text" name="cne" placeholder="F123456" required pattern="[A-Z]{1,2}[0-9]{5,6}">
            </div>

            <div class="form-group">
                <label>Date de début :</label>
                <input type="date" name="date_debut" required>
            </div>

            <div class="form-group">
                <label>Date de fin :</label>
                <input type="date" name="date_fin" required>
            </div>

            <div class="form-group">
                <label>Tél :</label>
                <input type="text" name="tel" placeholder="0612345678" required pattern="[0-9]{10}">
            </div>

            <div class="form-group">
                <label>Email :</label>
                <input type="email" name="email" placeholder="example@gmail.com" required>
            </div>

            <div class="form-group">
                <label>Numéro Massar :</label>
                <input type="text" name="massar" placeholder="H13001234" required>
            </div>

            <div class="form-group">
                <label>Service souhaité :</label>
                <select name="service_id" class="form-control" required>
                <option value="">Sélectionner un service</option>
                @foreach(\App\Models\Service::all() as $service)
                    <option value="{{ $service->id }}">{{ $service->nom_service }}</option>
                @endforeach
            </select>
            </div>

           <div class="form-group">
                <label>Adresse :</label>
                <textarea name="adresse" placeholder="Votre adresse" required></textarea>
            </div>

            <div class="form-group">
                <label>CV (PDF ou Word) :</label>
                <input type="file" name="cv" accept=".pdf,.doc,.docx" required>
            </div>

            <button type="submit" class="submit-btn">Envoyer</button>
            <a href="{{ url('/') }}" class="cancel-btn">Annuler</a>
        </form>
    </div>

    @if(session('success'))
        <script>
            Swal.fire({
                title: 'Succès !',
                text: "{{ session('success') }}",
                icon: 'success',
                timer: 2500,
                showConfirmButton: false,
                background: '#ffffff',
                customClass: {
                    container: 'my-swal-container'
                }
            });
        </script>
    @endif
</body>
</html>
