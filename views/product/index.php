{# Produits d'une crèmerie : la liste, avec les boutons Ajouter un produit et Voir la fiche #}
{{ include('layouts/header.php', {title: 'Produits de ' ~ shop.name}) }}
<section class="shop-create">
    <header class="shop-create__header">
        <h1>Produits de {{ shop.name }}</h1>
        <div class="shop-create__actions">
            <a class="shop-create__submit site-button" href="{{ base }}/product/create?shop_id={{ shop.id }}">Ajouter un produit</a>
            <a class="shop-create__cancel site-button" href="{{ base }}/shop/show?id={{ shop.id }}">Voir la fiche de la crèmerie</a>
        </div>
    </header>

    {# deleteError : le produit a déjà été commandé, il ne peut pas être supprimé #}
    {% if deleteError is defined %}<p class="shop-list__count site-form-error" role="alert">{{ deleteError }}</p>{% endif %}

    {% if products %}
    <div class="shop-list">
        {% for item in products %}
        <div class="shop-card">
            <article class="shop-card__body product-card">
                <h2 class="shop-card__title">{{ item.name }}</h2>
                <p>{{ item.price|number_format(2, ',', ' ') }} $</p>
                {# product-card__actions : les 2 boutons ont la même largeur #}
                <div class="product-card__actions">
                    <a class="shop-card__button site-button" href="{{ base }}/product/edit?id={{ item.id }}">Modifier</a>
                    {# data-confirm : product-form.js demande une confirmation avant de supprimer #}
                    <form method="post" action="{{ base }}/product/delete" data-confirm="Supprimer {{ item.name }} ?">
                        <input type="hidden" name="id" value="{{ item.id }}">
                        <button class="shop-card__button site-button site-button__danger" type="submit">Supprimer</button>
                    </form>
                </div>
            </article>
        </div>
        {% endfor %}
    </div>
    {% else %}
    {# Même classe que l'accueil pour avoir la marge à gauche #}
    <p class="shop-list__count shop-list__empty">Aucun produit pour le moment.</p>
    {% endif %}
</section>
{{ include('layouts/footer.php') }}
