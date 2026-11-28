<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - FS Oujda</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

    <div class="admin-layout">
        @include('partials.nav')

        <main class="admin-main-content">
            @yield('body')
        </main>
    </div>

</body>
</html>
<script>
    window.addEventListener("load", function() {
        let scrollPos = localStorage.getItem('scrollPosition');
        if (scrollPos) {
            window.scrollTo(0, parseInt(scrollPos));
            localStorage.removeItem('scrollPosition');
        }
    });

    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function() {
            localStorage.setItem('scrollPosition', window.scrollY);
        });
    });
</script>
