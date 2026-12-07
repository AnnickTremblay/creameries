{# Panier du client (mêmes cartes et boutons que la page Gérer les produits) #}
{{ include('layouts/header.php', {title: 'Mon panier'}) }}
<section class="shop-create">
    <header class="shop-create__header">
        <h1>Mon panier</h1>
    </header>

    {% if lines %}
    <div class="shop-list">
        {% for line in lines %}
        <div class="shop-card">
            <article class="shop-card__body product-card">
                <h2 class="shop-card__title">{{ line.name }}</h2>
                <p>{{ line.price|number_format(2, ',', ' ') }} $ l'unité</p>

                {# Changer la quantité : 0 retire le produit #}
                {# id du formulaire : le bouton Mettre à jour plus bas l'envoie avec form= #}
                <form id="cart-update-{{ line.id }}" class="cart-quantity" method="post" action="{{ base }}/cart/update">
                    <input type="hidden" name="product_id" value="{{ line.id }}">
                    <label for="quantity-{{ line.id }}" class="site-form-label">Quantité</label>
                    <input type="number" id="quantity-{{ line.id }}" name="quantity" value="{{ line.quantity }}"
                           min="0" max="99" class="site-form-input" required>
                </form>

                <p>Sous-total : <strong>{{ line.subtotal|number_format(2, ',', ' ') }} $</strong></p>

                {# product-card__actions : les 2 boutons ont la même largeur #}
                <div class="product-card__actions">
                    <button form="cart-update-{{ line.id }}" class="shop-card__button site-button" type="submit">Mettre à jour</button>
                    <form method="post" action="{{ base }}/cart/remove">
                        <input type="hidden" name="product_id" value="{{ line.id }}">
                        <button class="shop-card__button site-button site-button__danger" type="submit">Retirer</button>
                    </form>
                </div>
            </article>
        </div>
        {% endfor %}
    </div>

    <div class="cart-summary">
        <p>Total : <strong>{{ total|number_format(2, ',', ' ') }} $</strong></p>
        {# Passer la commande : enregistre la commande dans la base (T18) #}
        <form method="post" action="{{ base }}/cart/checkout">
            <button class="shop-create__submit site-button" type="submit">Passer la commande</button>
        </form>
    </div>
    {% else %}
    {# Même classe que l'accueil pour avoir la marge à gauche #}
    <p class="shop-list__count shop-list__empty">Votre panier est vide. <a href="{{ base }}/">Voir les crèmeries</a></p>
    {% endif %}
</section>
{{ include('layouts/footer.php') }}
