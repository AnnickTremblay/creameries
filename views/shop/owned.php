{# Mes crèmeries (owned_shops.gotmpl de cone-pistache) : les crèmeries de la propriétaire connectée #}
{{ include('layouts/header.php', {title: 'Mes crèmeries'}) }}
<h1>Mes crèmeries</h1>

{% if shops %}
    {# shops|length : le filtre length compte les crèmeries du tableau (comme count() en PHP) #}
    <p class="shop-list__count">{{ shops|length }} crèmerie(s)</p>
    <div class="shop-list">
        {% for shop in shops %}
            <div class="shop-card">
                <article class="shop-card__body">
                    {# 1re image de la crèmerie (si elle en a une), cliquable vers la fiche, comme l'accueil #}
                    {% if shop.image_url %}
                        <figure class="shop-card__figure">
                            <a class="shop-card__link" href="{{ base }}/shop/show?id={{ shop.id }}">
                                <img class="shop-card__image" src="{{ shop.image_url }}" alt="Photo de {{ shop.name }}" loading="lazy">
                            </a>
                        </figure>
                    {% endif %}
                    <h2 class="shop-card__title">
                        <a class="shop-card__link" href="{{ base }}/shop/show?id={{ shop.id }}">{{ shop.name }}</a>
                    </h2>
                    <address>
                        {{ shop.address }}<br>
                        {{ shop.city_name }}, {{ shop.province_name }}
                    </address>
                    {# Toujours le bouton Modifier : ce sont ses crèmeries #}
                    <a class="shop-card__button site-button" href="{{ base }}/shop/edit?id={{ shop.id }}">Modifier</a>
                    {# Gérer les produits : Amélie enlève le commentaire quand T16 est fusionnée #}
                    {# <a class="shop-card__button site-button" href="{{ base }}/products?shop_id={{ shop.id }}">Gérer les produits</a> #}
                    {# Commandes reçues : Annick enlève le commentaire en T19 #}
                    {# <a class="shop-card__button site-button" href="{{ base }}/shop/orders?id={{ shop.id }}">Commandes reçues</a> #}
                </article>
            </div>
        {% endfor %}
    </div>
{% else %}
    {# Aucune crèmerie : on l'invite à en ajouter une #}
    <p class="shop-list__count shop-list__empty">
        Vous n'avez pas encore de crèmerie. <a href="{{ base }}/shop/create">Ajouter une crèmerie</a>
    </p>
{% endif %}
{{ include('layouts/footer.php') }}