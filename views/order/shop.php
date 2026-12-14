{# Commandes reçues par une crèmerie (propriétaire ou admin) #}
{{ include('layouts/header.php', {title: 'Commandes reçues : ' ~ shop.name}) }}
<section class="shop-create">
    <header class="shop-create__header">
        <h1>Commandes reçues : {{ shop.name }}</h1>
    </header>

    {% if lines %}
    <div class="shop-list">
        {% for line in lines %}
        <div class="shop-card">
            <article class="shop-card__body">
                <h2 class="shop-card__title">{{ line.order_number }}</h2>
                <p>Le {{ line.created_at|date('d/m/Y à H:i') }} · {{ line.first_name }} {{ line.last_name }}</p>
                <p>{{ line.name }} : {{ line.quantity }} × {{ line.unit_price|number_format(2, ',', ' ') }} $</p>
            </article>
        </div>
        {% endfor %}
    </div>
    {% else %}
    {# Même classe que le compteur pour avoir la marge à gauche #}
    <p class="shop-list__count">Aucune commande pour le moment.</p>
    {% endif %}
    <a class="site-button site-button__back" href="{{ base }}/shop/owned">Retour à mes crèmeries</a>
</section>
{{ include('layouts/footer.php') }}
