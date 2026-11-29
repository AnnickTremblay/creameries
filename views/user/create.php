{# Formulaire d'inscription (register.gotmpl de cone-pistache). #}
{{ include('layouts/header.php', {title: 'Créer un compte'}) }}
<div class="auth-page grid">
    <div class="auth-page__card">
        <h1 class="auth-page__title">Créer un compte</h1>

        <form method="post" action="{{ base }}/register" class="auth-page__form site-form">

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
                {% if errors.email is defined %}
                    <p class="auth-page__error site-form-error">{{ errors.email }}</p>
                {% endif %}
            </div>

            <div class="auth-page__group site-form-field">
                <label for="first_name" class="auth-page__label site-form-label">Prénom</label>
                <input
                    type="text"
                    id="first_name"
                    name="first_name"
                    value="{{ user.first_name }}"
                    autocomplete="given-name"
                    placeholder="Prénom"
                    class="auth-page__input site-form-input{% if errors.first_name is defined %} auth-page__input--error site-form-input__error{% endif %}"
                    required
                >
                {% if errors.first_name is defined %}
                    <p class="auth-page__error site-form-error">{{ errors.first_name }}</p>
                {% endif %}
            </div>

            <div class="auth-page__group site-form-field">
                <label for="last_name" class="auth-page__label site-form-label">Nom</label>
                <input
                    type="text"
                    id="last_name"
                    name="last_name"
                    value="{{ user.last_name }}"
                    autocomplete="family-name"
                    placeholder="Nom"
                    class="auth-page__input site-form-input{% if errors.last_name is defined %} auth-page__input--error site-form-input__error{% endif %}"
                    required
                >
                {% if errors.last_name is defined %}
                    <p class="auth-page__error site-form-error">{{ errors.last_name }}</p>
                {% endif %}
            </div>

            <div class="auth-page__group site-form-field">
                <label for="password" class="auth-page__label site-form-label">
                    Mot de passe
                </label>
                <password-toggle>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="new-password"
                        placeholder="********"
                        class="auth-page__input site-form-input{% if errors.password is defined %} auth-page__input--error site-form-input__error{% endif %}"
                        required
                    >
                </password-toggle>

                <span class="auth-page__hint site-form-hint">
                    (entre 6 et 20 caractères)
                </span>
                <p id="password-feedback" class="auth-page__feedback" hidden></p>
                {% if errors.password is defined %}
                    <p class="auth-page__error site-form-error">{{ errors.password }}</p>
                {% endif %}
            </div>

            {# password_confirm : le mot de passe retapé, comparé dans UserController. #}
            <div class="auth-page__group site-form-field">
                <label for="password_confirm" class="auth-page__label site-form-label">
                    Confirmer le mot de passe
                </label>
                <password-toggle>
                    <input
                        type="password"
                        id="password_confirm"
                        name="password_confirm"
                        autocomplete="new-password"
                        placeholder="********"
                        class="auth-page__input site-form-input{% if errors.password_confirm is defined %} auth-page__input--error site-form-input__error{% endif %}"
                        required
                    >
                </password-toggle>
                {% if errors.password_confirm is defined %}
                    <p class="auth-page__error site-form-error">{{ errors.password_confirm }}</p>
                {% endif %}
            </div>

            {# role : client par défaut ; owner pour un propriétaire de crèmerie. #}
            <div class="auth-page__group site-form-field">
                <span class="auth-page__label site-form-label">Je suis</span>
                <label><input type="radio" name="role" value="client" {% if user.role != 'owner' %}checked{% endif %}> Client</label>
                <label><input type="radio" name="role" value="owner" {% if user.role == 'owner' %}checked{% endif %}> Propriétaire d'une crèmerie</label>
            </div>

            <button type="submit" class="auth-page__button site-button">Créer le compte</button>
        </form>
    </div>
</div>
{{ include('layouts/footer.php') }}
