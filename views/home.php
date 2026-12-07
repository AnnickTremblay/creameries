{# Accueil : liste des crèmeries (home.gotmpl + shop_list.gotmpl de cone-pistache) #}
{{ include('layouts/header.php', {title: 'Crèmeries'}) }}
<h1>Crèmeries</h1>

{% if shops %}
    <p class="shop-list__count">{{ shops|length }} crèmerie(s) trouvée(s)</p>
    <div class="shop-list">
        {% for shop in shops %}
        <div class="shop-card">
            <article class="shop-card__body">
                {# 1re image de la crèmerie (si elle en a une), cliquable vers la fiche, comme cone-pistache #}
                {% if shop.image_url %}
                <figure class="shop-card__figure">
                    <a class="shop-card__link" href="{{ base }}/shop/show?id={{ shop.id }}">
                        <img class="shop-card__image" src="{{ shop.image_url }}" alt="Photo de {{ shop.name }}" loading="lazy">
                    </a>
                </figure>
                {% endif %}
                {# Le nom devient un lien vers la fiche de la crèmerie (T14) #}
                <h2 class="shop-card__title">
                    <a class="shop-card__link" href="{{ base }}/shop/show?id={{ shop.id }}">{{ shop.name }}</a>
                </h2>
                {# Nombre de produits de la crèmerie, en vert sous le nom #}
                <p class="shop-card__count">{{ shop.product_count }} produit(s)</p>
                <address>
                    {{ shop.address }}<br>
                    {{ shop.city_name }}, {{ shop.province_name }}
                </address>
                {% if shop.description %}
                <p class="shop-card__description">{{ shop.description }}</p>
                {% endif %}
                {# Bouton vers la liste des produits sur la fiche #}
                <a class="shop-card__button site-button" href="{{ base }}/shop/show?id={{ shop.id }}#produits">Voir les produits</a>
                {# Bouton Modifier pour l'admin ou la propriétaire de cette crèmerie #}
                {% if not guest and (session.user_role == 'admin' or session.user_id == shop.owner_id) %}
                <a class="shop-card__button site-button" href="{{ base }}/shop/edit?id={{ shop.id }}">Modifier</a>
                {% endif %}
            </article>
        </div>
        {% endfor %}
    </div>
{% else %}
    {# Même classe que le compteur pour avoir la marge à gauche #}
    <p class="shop-list__count shop-list__empty">Aucune crèmerie trouvée</p>
{% endif %}
{{ include('layouts/footer.php') }}