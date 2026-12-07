{# Champs communs aux formulaires Ajouter et Modifier un produit (mêmes classes que les crèmeries) #}
<div class="shop-create__field site-form-field">
    <label for="name" class="site-form-label">Nom <span aria-hidden="true">*</span></label>
    <input type="text" id="name" name="name" value="{{ product.name }}" maxlength="150"
           class="site-form-input{% if errors.name is defined %} site-form-input__error{% endif %}" required>
    {% if errors.name is defined %}<p class="site-form-error">{{ errors.name }}</p>{% endif %}
</div>

<div class="shop-create__field site-form-field">
    <label for="price" class="site-form-label">Prix ($) <span aria-hidden="true">*</span></label>
    {# inputmode decimal : clavier avec les chiffres sur cellulaire #}
    <input type="text" id="price" name="price" value="{{ product.price }}" inputmode="decimal" placeholder="4,50"
           class="site-form-input{% if errors.price is defined %} site-form-input__error{% endif %}" required>
    {% if errors.price is defined %}<p class="site-form-error">{{ errors.price }}</p>{% endif %}
</div>
