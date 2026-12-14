{# En-tête et menu de toutes les pages (base.gotmpl + nav.gotmpl de cone-pistache) #}
<!DOCTYPE html>
<html lang="fr-CA">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ title }} - Cone</title>
        <link rel="stylesheet" href="{{ asset }}/css/style.css">
        {# nav.js : bouton du mode sombre #}
        <script type="module" src="{{ asset }}/js/nav.js"></script>
        {# password.js : bouton Afficher/Cacher des mots de passe #}
        <script type="module" src="{{ asset }}/js/password.js"></script>
        {# scripts : JS en plus pour une seule page, envoyé par le contrôleur #}
        {% for script in scripts|default([]) %}
            <script type="module" src="{{ asset }}/js/{{ script }}"></script>
        {% endfor %}
    </head>
    <body>
        {# Thème gardé (T24) : on remet le mode sombre avant l'affichage de la page, sinon elle flashe en blanc
           Pas encore de choix : on suit le thème de l'ordi ou du cellulaire #}
        <script>
            if (localStorage.getItem('theme') === 'dark' || (localStorage.getItem('theme') === null && matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.body.classList.add('dark-mode');
            }
        </script>
        <header class="header">
            <nav class="nav">
                <a href="{{ base }}/" class="nav-logo brand-logo">Cone</a>
                {# La case à cocher ouvre et ferme le menu sur mobile, sans JS #}
                <input type="checkbox" id="nav-toggle" class="nav-toggle">
                <label for="nav-toggle" class="nav-toggle__label">
                    <span>&#x2630;</span>
                </label>
                <ul class="nav-list">
                    <li class="nav-list__item"><a href="{{ base }}/" class="nav-list__link">Crèmeries</a></li>
                    {% if guest %}
                        <li class="nav-list__item"><a href="{{ base }}/login" class="nav-list__link">Se connecter</a></li>
                        <li class="nav-list__item"><a href="{{ base }}/register" class="nav-list__link">Créer un compte</a></li>
                    {% else %}
                        {# Mes favoris : caché jusqu'à ce que la page existe (Sprint 3) #}
                        {# <li class="nav-list__item"><a href="{{ base }}/favorites" class="nav-list__link">Mes favoris</a></li> #}
                        {# Liens des propriétaires et de l'admin seulement. La vraie protection est dans le contrôleur #}
                        {% if session.user_role in ['owner', 'admin'] %}
                            <li class="nav-list__item"><a href="{{ base }}/shop/create" class="nav-list__link">Ajouter une crèmerie</a></li>
                            <li class="nav-list__item"><a href="{{ base }}/shop/owned" class="nav-list__link">Mes crèmeries</a></li>
                        {% endif %}
                        {# Panier : seulement pour les clients (T17) #}
                        {% if session.user_role == 'client' %}
                            <li class="nav-list__item"><a href="{{ base }}/cart" class="nav-list__link">Panier</a></li>
                        {% endif %}
                        <li class="nav-list__item"><a href="{{ base }}/account" class="nav-list__link">Mon compte</a></li>
                        {# La route /logout est en GET, donc un lien suffit #}
                        <li class="nav-list__item"><a href="{{ base }}/logout" class="nav-list__link">Se déconnecter</a></li>
                    {% endif %}
                </ul>
            </nav>
        </header>
        <main>
            {# user_name|title : met une majuscule au prénom et nom  gardés dans la session au login, même s'ils sont tapés en minuscules #}
            {% if not guest %}
                <p class="greeting">Bonjour {{ session.user_name|title }}</p>
            {% endif %}
