{# Confirmation de la commande (même carte que les pages de connexion) #}
{{ include('layouts/header.php', {title: 'Commande confirmée'}) }}
<div class="auth-page grid">
    <div class="auth-page__card">
        <h1 class="auth-page__title">Merci pour votre commande !</h1>
        <p class="auth-page__text">Numéro de commande : <strong>{{ number }}</strong></p>
        {# Paiement simulé : la commande est enregistrée avec le statut payee #}
        <p class="auth-page__text">Total payé : <strong>{{ total|number_format(2, ',', ' ') }} $</strong></p>
        <a href="{{ base }}/" class="auth-page__button site-button">Retour aux crèmeries</a>
    </div>
</div>
{{ include('layouts/footer.php') }}
