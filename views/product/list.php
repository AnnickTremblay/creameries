{# Liste des produits sur la fiche d'une crèmerie (incluse par shop/show.php d'Annick) #}
{# Reçoit seulement products : chaque produit a id, name et price #}
<section class="shop-detail__section shop-detail__section--products">
    <h2 class="shop-detail__heading">Produits</h2>
    {% if products %}
    <ul class="shop-detail__products">
        {% for product in products %}
        <li class="shop-detail__product">
            <span>{{ product.name }}</span>
            <strong>{{ product.price|number_format(2, ',', ' ') }} $</strong>
            {# Bouton du panier : ajouté en T17 #}
        </li>
        {% endfor %}
    </ul>
    {% else %}
    <p>Aucun produit pour le moment.</p>
    {% endif %}
</section>
