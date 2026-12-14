{# Accueil : recherche, filtres, tri et liste des crèmeries (home.gotmpl + shop_list.gotmpl de cone-pistache) #}
{{ include('layouts/header.php', {title: 'Crèmeries'}) }}
<h1>Crèmeries</h1>

{# live-search : live-search.js envoie le formulaire à /api/shops sans recharger la page
   Sans JavaScript, le formulaire recharge l'accueil avec les mêmes filtres (GET) #}
<live-search endpoint="{{ base }}/api/shops">
    <form class="grid" method="get" action="{{ base }}/" role="search">
        <div class="filter-form__container">
            <div class="filter-form__row">
                <div class="filter-form__field">
                    <label for="search">Rechercher</label>
                    <input type="search" id="search" name="search" value="{{ form.search }}"
                           placeholder="Rechercher une crèmerie" autocomplete="off">
                </div>
                <div class="filter-form__field">
                    <label for="city">Ville</label>
                    <select id="city" name="city_id">
                        <option value="">Toutes les villes</option>
                        {% for city in cities %}
                        <option value="{{ city.id }}" {% if city.id == form.city_id %}selected{% endif %}>{{ city.name }} ({{ city.province_name }})</option>
                        {% endfor %}
                    </select>
                </div>
                <div class="filter-form__field">
                    <label for="sort">Trier par</label>
                    <select id="sort" name="sort">
                        <option value="name" {% if form.sort == 'name' %}selected{% endif %}>Nom (A à Z)</option>
                        <option value="rating" {% if form.sort == 'rating' %}selected{% endif %}>Note (plus élevée d'abord)</option>
                        <option value="newest" {% if form.sort == 'newest' %}selected{% endif %}>Date d'ajout (plus récente d'abord)</option>
                    </select>
                </div>
            </div>
            <fieldset class="filter-form__fieldset">
                <legend>Sortes de glaces</legend>
                {# categories[] : envoie un tableau à PHP ; checked garde les cases cochées après la recherche #}
                {% for category in allCategories %}
                <div class="filter-form__category">
                    <input type="checkbox" id="category-{{ category.id }}" name="categories[]" value="{{ category.id }}"
                           {% if category.id in form.categories %}checked{% endif %}>
                    <label for="category-{{ category.id }}">{{ category.name }}</label>
                </div>
                {% endfor %}
            </fieldset>
        </div>
        <div class="filter-form__actions">
            <button type="submit">Appliquer</button>
            <a href="{{ base }}/">Effacer</a>
        </div>
    </form>

    {# Garder cet ordre : le compteur juste après le formulaire, puis la liste (live-search.js les déplace) #}
    {% if shops %}
    <p class="shop-list__count">{{ shops|length }} crèmerie(s) trouvée(s)</p>
    <div class="shop-list">
        {% for shop in shops %}
        <div class="shop-card">
            <article class="shop-card__body">
                {# 1re image de la crèmerie (si elle en a une), cliquable vers la fiche, comme cone-pistache #}
                {% if shop.image_url %}
                <figure class="shop-card__figure">
                    <a class="shop-card__link" href="{{ base }}/shop/show?id={{ shop.id }}">
                        <img class="shop-card__image" src="{{ shop.image_url }}" alt="Photo de {{ shop.name }}" loading="lazy">
                    </a>
                </figure>
                {% endif %}
                {# Le nom devient un lien vers la fiche de la crèmerie (T14) #}
                <h2 class="shop-card__title">
                    <a class="shop-card__link" href="{{ base }}/shop/show?id={{ shop.id }}">{{ shop.name }}</a>
                </h2>
                {# Nombre de produits de la crèmerie, en vert sous le nom #}
                <p class="shop-card__count">{{ shop.product_count }} produit(s)</p>
                <address>
                    {{ shop.address }}<br>
                    {{ shop.city_name }}, {{ shop.province_name }}
                </address>
                {# Note moyenne : seulement si la crèmerie a des avis (T23) #}
                {% if shop.average_rating %}
                <p class="shop-card__rating">Note moyenne : {{ shop.average_rating }}/5</p>
                {% endif %}
                {% if shop.description %}
                <p class="shop-card__description">{{ shop.description }}</p>
                {% endif %}
                {# Bouton vers la liste des produits sur la fiche #}
                <a class="shop-card__button site-button" href="{{ base }}/shop/show?id={{ shop.id }}#produits">Voir les produits</a>
                {# Bouton Modifier pour l'admin ou la propriétaire de cette crèmerie #}
                {% if not guest and (session.user_role == 'admin' or session.user_id == shop.owner_id) %}
                <a class="shop-card__button site-button" href="{{ base }}/shop/edit?id={{ shop.id }}">Modifier</a>
                {% endif %}
            </article>
        </div>
        {% endfor %}
    </div>
    {% else %}
    {# Même classe que le compteur pour avoir la marge à gauche #}
    <p class="shop-list__count shop-list__empty">Aucune crèmerie trouvée</p>
    {% endif %}
</live-search>
{{ include('layouts/footer.php') }}
