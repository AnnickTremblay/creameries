{# Page d'erreur, avec la même carte que les pages de connexion pour avoir les marges #}
{{ include('layouts/header.php', {'title': 'Erreur'})}}
<div class="auth-page grid">
    <div class="auth-page__card">
        <h1 class="auth-page__title">Une erreur est survenue</h1>
        {# msg : le message envoyé par le contrôleur, ex. Crèmerie introuvable #}
        <p class="auth-page__text">{{ msg }}</p>
        <a href="{{ base }}/" class="auth-page__button site-button">Retour à l'accueil</a>
    </div>
</div>
{{ include('layouts/footer.php')}}
