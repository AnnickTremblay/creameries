{# Page Mon compte : le profil de la personne connectée #}
{{ include('layouts/header.php', {title: 'Mon compte'}) }}
<div class="auth-page grid">
    <div class="auth-page__card">
        <h1 class="auth-page__title">Mon compte</h1>
        <p class="auth-page__text">Bonjour {{ session.user_name }} !</p>
        {# Le rôle de la session (client, owner ou admin) affiché en français #}
        {% set roleNames = {'client': 'Client', 'owner': 'Propriétaire', 'admin': 'Admin'} %}
        <p class="auth-page__text">Type de compte : <strong>{{ roleNames[session.user_role] ?? session.user_role }}</strong></p>
        {# Mes commandes : seulement pour les clients (T19) #}
        {% if session.user_role == 'client' %}
        <p class="auth-page__text"><a href="{{ base }}/account/orders">Mes commandes</a></p>
        {% endif %}

        {% if saved %}
        <p class="auth-page__text" role="status">Votre profil a été enregistré</p>
        {% endif %}

        <form method="post" action="{{ base }}/account" class="auth-page__form site-form profile-form" novalidate>

            <div class="auth-page__group site-form-field">
                <label for="phone" class="auth-page__label site-form-label">Téléphone</label>
                <input type="tel" id="phone" name="phone" value="{{ profile.phone }}" maxlength="20"
                       autocomplete="tel" placeholder="514 555-1234"
                       class="auth-page__input site-form-input{% if errors.phone is defined %} site-form-input__error{% endif %}">
                {% if errors.phone is defined %}<p class="site-form-error">{{ errors.phone }}</p>{% endif %}
            </div>

            <div class="auth-page__group site-form-field">
                <label for="address" class="auth-page__label site-form-label">Adresse</label>
                <input type="text" id="address" name="address" value="{{ profile.address }}" maxlength="255"
                       autocomplete="street-address"
                       class="auth-page__input site-form-input{% if errors.address is defined %} site-form-input__error{% endif %}">
                {% if errors.address is defined %}<p class="site-form-error">{{ errors.address }}</p>{% endif %}
            </div>

            <div class="auth-page__group site-form-field">
                <label for="city_id" class="auth-page__label site-form-label">Ville</label>
                <select id="city_id" name="city_id" class="auth-page__input site-form-input">
                    <option value="">Choisir une ville</option>
                    {# optgroup : les villes groupées sous leur province, comme dans le formulaire de crèmerie #}
                    {% for city in cities %}
                        {% if loop.first or city.province_name != cities[loop.index0 - 1].province_name %}
                            {% if not loop.first %}</optgroup>{% endif %}
                            <optgroup label="{{ city.province_name }}">
                        {% endif %}
                        {# selected : garde la ville déjà enregistrée #}
                        <option value="{{ city.id }}" {% if city.id == profile.city_id %}selected{% endif %}>{{ city.name }}</option>
                        {% if loop.last %}</optgroup>{% endif %}
                    {% endfor %}
                </select>
                {% if errors.city_id is defined %}<p class="site-form-error">{{ errors.city_id }}</p>{% endif %}
            </div>

            <div class="auth-page__group site-form-field">
                <label for="postal_code" class="auth-page__label site-form-label">Code postal</label>
                <input type="text" id="postal_code" name="postal_code" value="{{ profile.postal_code }}" maxlength="7"
                       autocomplete="postal-code" placeholder="H1Y 1W5"
                       class="auth-page__input site-form-input{% if errors.postal_code is defined %} site-form-input__error{% endif %}">
                {% if errors.postal_code is defined %}<p class="site-form-error">{{ errors.postal_code }}</p>{% endif %}
            </div>

            <div class="auth-page__group site-form-field">
                <label for="birth_date" class="auth-page__label site-form-label">Date de naissance</label>
                <input type="date" id="birth_date" name="birth_date" value="{{ profile.birth_date }}"
                       class="auth-page__input site-form-input">
            </div>

            <button type="submit" class="auth-page__button site-button">Enregistrer</button>
        </form>
    </div>
</div>
{{ include('layouts/footer.php') }}
