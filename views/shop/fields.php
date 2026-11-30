{# Champs communs aux formulaires Ajouter et Modifier (shop_create.gotmpl + shop_address_fields.gotmpl) #}
<div class="shop-create__field site-form-field">
    <label for="name" class="site-form-label">Nom <span aria-hidden="true">*</span></label>
    <input type="text" id="name" name="name" value="{{ shop.name }}" maxlength="150"
           class="site-form-input{% if errors.name is defined %} site-form-input__error{% endif %}" required>
    {% if errors.name is defined %}<p class="site-form-error">{{ errors.name }}</p>{% endif %}
</div>

<div class="shop-create__field site-form-field">
    <label for="description" class="site-form-label">Description</label>
    <textarea id="description" name="description" rows="6" maxlength="2000"
              class="site-form-input{% if errors.description is defined %} site-form-input__error{% endif %}">{{ shop.description }}</textarea>
    {% if errors.description is defined %}<p class="site-form-error">{{ errors.description }}</p>{% endif %}
</div>

<div class="shop-create__field site-form-field">
    <label for="address" class="site-form-label">Adresse <span aria-hidden="true">*</span></label>
    <input type="text" id="address" name="address" value="{{ shop.address }}" maxlength="255"
           autocomplete="street-address" class="site-form-input{% if errors.address is defined %} site-form-input__error{% endif %}" required>
    {% if errors.address is defined %}<p class="site-form-error">{{ errors.address }}</p>{% endif %}
</div>

<div class="shop-create__field site-form-field">
    <label for="city_id" class="site-form-label">Ville <span aria-hidden="true">*</span></label>
    <select id="city_id" name="city_id" class="site-form-input{% if errors.city_id is defined %} site-form-input__error{% endif %}" required>
        <option value="">Choisir une ville</option>
        {# optgroup : les villes sont groupées sous leur province, triées par province dans City #}
        {% for city in cities %}
            {# Nouvelle province : on ferme le groupe d'avant et on en ouvre un autre #}
            {% if loop.first or city.province_name != cities[loop.index0 - 1].province_name %}
                {% if not loop.first %}</optgroup>{% endif %}
                <optgroup label="{{ city.province_name }}">
            {% endif %}
            {# selected : garde la ville déjà choisie #}
            <option value="{{ city.id }}" {% if city.id == shop.city_id %}selected{% endif %}>{{ city.name }}</option>
            {% if loop.last %}</optgroup>{% endif %}
        {% endfor %}
    </select>
    {% if errors.city_id is defined %}<p class="site-form-error">{{ errors.city_id }}</p>{% endif %}
</div>

<div class="shop-create__field site-form-field">
    <label for="postal_code" class="site-form-label">Code postal</label>
    <input type="text" id="postal_code" name="postal_code" value="{{ shop.postal_code }}" maxlength="7"
           placeholder="H1Y 1W5" autocomplete="postal-code"
           class="site-form-input{% if errors.postal_code is defined %} site-form-input__error{% endif %}">
    {% if errors.postal_code is defined %}<p class="site-form-error">{{ errors.postal_code }}</p>{% endif %}
</div>
