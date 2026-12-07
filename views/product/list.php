{# Liste des produits sur la fiche d'une crèmerie (incluse par shop/show.php d'Annick) #}
{# Reçoit seulement products : chaque produit a id, name et price #}
{# id produits : le bouton Voir les produits de l'accueil arrive directement ici #}
<section id="produits" class="shop-detail__section shop-detail__section--products">
    <h2 class="shop-detail__heading">Produits</h2>
    {% if products %}
    <ul class="shop-detail__products">
        {% for product in products %}
        <li class="shop-detail__product">
            <span>{{ product.name }}</span>
            <strong>{{ product.price|number_format(2, ',', ' ') }} $</strong>
            {# Bouton du panier : seulement pour un client connecté (T17) #}
            {% if not guest and session.user_role == 'client' %}
            <form class="cart-add" method="post" action="{{ base }}/cart/add">
                <input type="hidden" name="product_id" value="{{ product.id }}">
                <label for="quantity-{{ product.id }}" class="site-form-label">Quantité</label>
                <input type="number" id="quantity-{{ product.id }}" name="quantity" value="1" min="1" max="99" class="site-form-input" required>
                <button class="site-button" type="submit">Ajouter au panier</button>
            </form>
            {% endif %}
        </li>
        {% endfor %}
    </ul>
    {% else %}
    <p>Aucun produit pour le moment.</p>
    {% endif %}
</section>
