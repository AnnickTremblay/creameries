{# Détail d'une commande du client #}
{{ include('layouts/header.php', {title: 'Commande ' ~ order.order_number}) }}
<section class="shop-create">
    <header class="shop-create__header">
        <h1>Commande {{ order.order_number }}</h1>
        {# Le statut de la base (payee ou annulee) affiché en français #}
        {% set statusNames = {'payee': 'Payée', 'annulee': 'Annulée'} %}
        <p>Le {{ order.created_at|date('d/m/Y à H:i') }} · {{ statusNames[order.status] ?? order.status }}</p>
    </header>

    <div class="shop-list">
        {% for item in items %}
        <div class="shop-card">
            <article class="shop-card__body">
                <h2 class="shop-card__title">{{ item.name }}</h2>
                <p>{{ item.quantity }} × {{ item.unit_price|number_format(2, ',', ' ') }} $
                   = <strong>{{ (item.quantity * item.unit_price)|number_format(2, ',', ' ') }} $</strong></p>
            </article>
        </div>
        {% endfor %}
    </div>

    <p class="shop-list__count">Total : <strong>{{ total|number_format(2, ',', ' ') }} $</strong></p>
    <a class="site-button site-button__back" href="{{ base }}/account/orders">Retour à mes commandes</a>
</section>
{{ include('layouts/footer.php') }}