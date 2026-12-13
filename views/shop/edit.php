{# Formulaire pour modifier ou supprimer une crèmerie (shop_edit.gotmpl de cone-pistache) #}
{{ include('layouts/header.php', {title: 'Modifier ' ~ shop.name}) }}
<section class="shop-create">
    <header class="shop-create__header">
        <h1>Modifier {{ shop.name }}</h1>
    </header>

    {# enctype="multipart/form-data" : obligatoire pour envoyer des fichiers (les photos) #}
    <form class="shop-create__form site-form" method="post" action="{{ base }}/shop/edit?id={{ shop.id }}" enctype="multipart/form-data" novalidate>
        {{ include('shop/fields.php') }}

        <div class="shop-create__actions">
            <a class="shop-create__cancel site-button" href="{{ base }}/">Annuler</a>
            <button class="shop-create__submit site-button" type="submit">Enregistrer</button>
        </div>
    </form>
</section>

<section class="shop-edit__delete">
    <h2 class="shop-edit__delete-title">Supprimer la crèmerie</h2>
    <p class="shop-edit__delete-text">Cette action supprimera définitivement la crèmerie.</p>
    {# data-confirm : shop-form.js demande une confirmation avant de supprimer #}
    <form method="post" action="{{ base }}/shop/delete" data-confirm="Supprimer {{ shop.name }} ?">
        <input type="hidden" name="id" value="{{ shop.id }}">
        <button class="shop-edit__delete-button site-button site-button__danger" type="submit">Supprimer la crèmerie</button>
    </form>
</section>
{{ include('layouts/footer.php') }}
