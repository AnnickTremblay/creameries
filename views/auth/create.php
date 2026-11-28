{# Formulaire de connexion (login.gotmpl de cone-pistache). #}
{{ include('layouts/header.php', {title: 'Se connecter'}) }}
<div class="auth-page grid">
    <div class="auth-page__card">
        <h1 class="auth-page__title">Se connecter</h1>

        <form method="post" action="{{ base }}/login" class="auth-page__form site-form">

            {# errors.message : courriel ou mot de passe incorrect. #}
            {% if errors.message is defined %}
                <ul class="auth-page__errors site-form-errors"><li class="auth-page__errors-item">{{ errors.message }}</li></ul>
            {% endif %}

            <div class="auth-page__group site-form-field">
                <label for="email" class="auth-page__label site-form-label">Courriel</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ user.email }}"
                    autocomplete="email"
                    placeholder="Exemple@courriel.com"
                    class="auth-page__input site-form-input{% if errors.email is defined %} auth-page__input--error site-form-input__error{% endif %}"
                    required
                >
                {% if errors.email is defined %}<p class="auth-page__error site-form-error">{{ errors.email }}</p>{% endif %}
            </div>

            <div class="auth-page__group site-form-field">
                <label for="password" class="auth-page__label site-form-label">Mot de passe</label>
                <password-toggle>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        placeholder="********"
                        class="auth-page__input site-form-input{% if errors.password is defined %} auth-page__input--error site-form-input__error{% endif %}"
                        required
                    >
                </password-toggle>
                {% if errors.password is defined %}<p class="auth-page__error site-form-error">{{ errors.password }}</p>{% endif %}
            </div>

            <button type="submit" class="auth-page__button site-button">Se connecter</button>
        </form>

        <p class="auth-page__text">
            Pas de compte? <a href="{{ base }}/register" class="auth-page__link">Créer un compte</a>
        </p>
    </div>
</div>
{{ include('layouts/footer.php') }}
