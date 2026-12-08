{# Mes commandes : l'historique du client #}
{{ include('layouts/header.php', {title: 'Mes commandes'}) }}
<section class="shop-create">
    <header class="shop-create__header">
        <h1>Mes commandes</h1>
    </header>

    {% if orders %}
    <div class="shop-list">
        {% for order in orders %}
        <div class="shop-card">
            <article class="shop-card__body">
                <h2 class="shop-card__title">{{ order.order_number }}</h2>
                {# date : affiche la date de la base au format québécois #}
                <p>Le {{ order.created_at|date('d/m/Y à H:i') }}</p>
                <p>Total : <strong>{{ order.total|number_format(2, ',', ' ') }} $</strong></p>
                <a class="shop-card__button site-button" href="{{ base }}/account/order?id={{ order.id }}">Voir le détail</a>
            </article>
        </div>
        {% endfor %}
    </div>
    {% else %}
    <p>Vous n'avez pas encore de commande. <a href="{{ base }}/">Voir les crèmeries</a></p>
    {% endif %}
</section>
{{ include('layouts/footer.php') }}