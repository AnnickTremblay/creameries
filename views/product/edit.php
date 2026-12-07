{# Formulaire pour modifier un produit #}
{{ include('layouts/header.php', {title: 'Modifier ' ~ product.name}) }}
<section class="shop-create">
    <header class="shop-create__header">
        <h1>Modifier {{ product.name }}</h1>
        <p>Crèmerie : {{ shop.name }}</p>
    </header>

    <form class="shop-create__form product-form site-form" method="post" action="{{ base }}/product/edit?id={{ product.id }}" novalidate>
        {{ include('product/fields.php') }}
        <div class="shop-create__actions">
            <a class="shop-create__cancel site-button" href="{{ base }}/products?shop_id={{ shop.id }}">Annuler</a>
            <button class="shop-create__submit site-button" type="submit">Enregistrer</button>
        </div>
    </form>
</section>
{{ include('layouts/footer.php') }}
