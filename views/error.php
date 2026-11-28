{{ include('layouts/header.php', {'title': 'Error'})}}
<h1 class="text-danger">
    Une erreur est survenue.
</h1>
<h2 class="text-danger">
    {{ msg }}
</h2>
<a href="{{ base }}/">Retour à l'accueil</a>
{{ include('layouts/footer.php')}}