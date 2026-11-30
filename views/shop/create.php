{# Formulaire pour ajouter une crèmerie (shop_create.gotmpl de cone-pistache) #}
{{ include('layouts/header.php', {title: 'Ajouter une crèmerie'}) }}
<section class="shop-create">
    <header class="shop-create__header">
        <h1>Ajouter une crèmerie</h1>
    </header>

    <form class="shop-create__form site-form" method="post" action="{{ base }}/shop/create" novalidate>
        {{ include('shop/fields.php') }}

        <div class="shop-create__actions">
            <a class="shop-create__cancel site-button" href="{{ base }}/">Annuler</a>
            <button class="shop-create__submit site-button" type="submit">Ajouter la crèmerie</button>
        </div>
    </form>
</section>
{{ include('layouts/footer.php') }}
