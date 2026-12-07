{# Formulaire pour ajouter un produit (comme Ajouter une crèmerie) #}
{{ include('layouts/header.php', {title: 'Ajouter un produit'}) }}
<section class="shop-create">
    <header class="shop-create__header">
        <h1>Ajouter un produit</h1>
        <p>Crèmerie : {{ shop.name }}</p>
    </header>

    <form class="shop-create__form product-form site-form" method="post" action="{{ base }}/product/create" novalidate>
        {# shop_id caché : le produit est ajouté à cette crèmerie #}
        <input type="hidden" name="shop_id" value="{{ shop.id }}">
        {{ include('product/fields.php') }}
        <div class="shop-create__actions">
            <a class="shop-create__cancel site-button" href="{{ base }}/products?shop_id={{ shop.id }}">Annuler</a>
            <button class="shop-create__submit site-button" type="submit">Ajouter le produit</button>
        </div>
    </form>
</section>
{{ include('layouts/footer.php') }}
