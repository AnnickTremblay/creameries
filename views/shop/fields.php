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

{# Images : adresses web (URL), la 1re est obligatoire (shop_image_fields.gotmpl de cone-pistache) #}
<section class="shop-create__images">
    <h2>Images</h2>
    <div class="shop-create__images-panel">
        {# 1..3 : on répète le même champ pour image1_url, image2_url et image3_url #}
        {% for i in 1..3 %}
            {% set key = 'image' ~ i ~ '_url' %}
            <div class="shop-create__field site-form-field">
                <label for="{{ key }}" class="site-form-label">
                    Image {{ i }} {% if i == 1 %}<span aria-hidden="true">*</span>{% else %}(facultative){% endif %}
                </label>
                {# attribute(shop, key) : lit shop.image1_url, shop.image2_url… #}
                <input type="url" id="{{ key }}" name="{{ key }}" value="{{ attribute(shop, key) }}" maxlength="500"
                       placeholder="https://…" {% if i == 1 %}required{% endif %}
                       class="site-form-input{% if errors[key] is defined %} site-form-input__error{% endif %}">
                {% if errors[key] is defined %}<p class="site-form-error">{{ errors[key] }}</p>{% endif %}
            </div>
        {% endfor %}
    </div>
</section>

{# Catégories : cases à cocher, au moins une. name="categories[]" envoie un tableau à PHP #}
<section class="shop-create__categories">
    <h2>Catégories <span>(au moins une)</span></h2>
    <fieldset>
        <legend class="shop-create__visually-hidden">Choisir au moins une catégorie</legend>
        <div class="shop-create__category-list">
            {% for category in allCategories %}
            <div class="shop-create__category">
                {# checked : garde les catégories déjà choisies (base ou formulaire renvoyé) #}
                <input type="checkbox" id="category-{{ category.id }}" name="categories[]" value="{{ category.id }}"
                       {% if category.id in shop.categories|default([]) %}checked{% endif %}>
                <label for="category-{{ category.id }}">{{ category.name }}</label>
            </div>
            {% endfor %}
        </div>
    </fieldset>
    {% if errors.categories is defined %}<p class="site-form-error">{{ errors.categories }}</p>{% endif %}
</section>
