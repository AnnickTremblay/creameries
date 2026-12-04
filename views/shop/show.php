{# Fiche d'une crèmerie (shop_detail.gotmpl de cone-pistache), sans les favoris et les avis (Sprint 3) #}
{{ include('layouts/header.php', {title: shop.name}) }}

<div class="shop-detail">
    <article class="shop-detail__body grid">
        <header class="shop-detail__header">
            <h1 class="shop-detail__title">{{ shop.name }}</h1>
            {# Bouton Modifier pour l'admin ou la propriétaire, comme à l'accueil #}
            {# guest : true si personne n'est connecté (créé dans View.php, disponible dans toutes les vues) #}
            {% if not guest and (session.user_role == 'admin' or session.user_id == shop.owner_id) %}
            <a class="site-button" href="{{ base }}/shop/edit?id={{ shop.id }}">Modifier la crèmerie</a>
            {% endif %}
        </header>

        <section class="shop-detail__section shop-detail__section--address">
            <h2 class="shop-detail__heading">Adresse</h2>
             <address>
                {{ shop.address }}<br>
                {{ shop.city_name }}, {{ shop.province_name }} {{ shop.postal_code }}
            </address>
        </section>

        {% if images %}
        <section class="shop-detail__section shop-detail__section--photos">
            <h2 class="shop-detail__heading">Photos</h2>
            <ul class="shop-photos">
                {% for image in images %}
                <li>
                    <figure class="shop-detail__figure">
                        {# Pas de figcaption : la table shop_images n'a pas de légende (seulement image_url et position) #}
                        <img class="shop-detail__image" src="{{ image.image_url }}" alt="Photo {{ loop.index }} de {{ shop.name }}" loading="lazy">
                    </figure>
                </li>
                {% endfor %}
            </ul>
        </section>
        {% endif %}

        {# Description facultative (TEXT NULL) : la section s'affiche seulement si elle est remplie #}
        {% if shop.description %}
        <section class="shop-detail__section shop-detail__section--description">
            <h2 class="shop-detail__heading">Description</h2>
            <p class="shop-detail__description">{{ shop.description }}</p>
        </section>
        {% endif %}

        {# categories : plusieurs par crèmerie (table categories + liaison shop_categories, N à N) #}
        {% if categories %}
        <section class="shop-detail__section shop-detail__section--categories">
            <h2 class="shop-detail__heading">Catégories</h2>
            <ul class="shop-detail__tags">
                {% for category in categories %}<li class="shop-detail__tag">{{ category.name }}</li>{% endfor %}
            </ul>
        </section>
        {% endif %}

        {# Produits : la liste est faite par Amélie (T16). Elle s'affiche quand show() envoie products #}
        {% if products is defined %}
            {{ include('product/list.php', {products: products}) }}
        {% endif %}
    </article>
</div>
{{ include('layouts/footer.php') }}