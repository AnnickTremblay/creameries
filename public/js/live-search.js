/**
 * Erreur d'une requête à l'API
 */
class RequestError extends Error {}

/**
 * Une crèmerie reçue de /api/shops (colonnes de Shop::search())
 * @typedef {Object} Shop
 * @property {number} id
 * @property {string} name
 * @property {string|null} description
 * @property {string} address
 * @property {string} city_name
 * @property {string} province_name
 * @property {string|null} image_url
 * @property {number} product_count
 * @property {string|null} average_rating
 * @property {boolean} can_edit
 */

/**
 * Recherche, filtre et trie les crèmeries sans recharger la page (live-search.js de cone-pistache, adapté au PHP)
 */
class LiveSearch extends HTMLElement {
    static observedAttributes = ["endpoint"];

    static #defaultEndpoint = "/api/shops";

    /** @type {string} */
    #endpoint = LiveSearch.#defaultEndpoint;

    attributeChangedCallback(name, oldValue, newValue) {
        if(name !== "endpoint") {
            return;
        }

        if(newValue !== null && newValue !== undefined) {
            this.#endpoint = newValue;
        } else {
            this.#endpoint = LiveSearch.#defaultEndpoint;
        }
    }

    connectedCallback() {
        const form = this.querySelector("form");

        if(!form) {
            return;
        }

        const shopsEl = this.#createShopsElement(form);
        const errorEl = this.#createErrorElement();
        shopsEl.before(errorEl);

        form.addEventListener("submit", (event) => {
            this.#searchShops(event, form, shopsEl, errorEl);
        });
    }

    /**
     * Construit une adresse url avec les valeurs du formulaire comme données
     * @param {string} path
     * @param {FormData} formData
     * @returns {URL}
     */
    #buildUrl(path, formData) {
        const url = new URL(path, window.location.origin);

        for (const [name, value] of formData) {
            url.searchParams.append(name, value);
        }

        return url;
    }

    /**
     * Récupère la liste de crèmeries auprès de l'API
     * @param {URL} url
     * @returns {Promise<Array<Shop>>}
     * @throws {RequestError}
     */
    async #getShops(url) {
        try {
            const response = await fetch(url, {
                headers: { Accept: "application/json" },
            });

            if(!response.ok) {
                throw new RequestError(`Erreur HTTP : ${response.status}`);
            }

            const data = await response.json();

            if(data === null || !Array.isArray(data.shops)) {
                throw new RequestError("Aucune liste de crèmeries retournée par le serveur.");
            }

            return data.shops;
        } catch(error) {
            if(error instanceof RequestError) {
                throw error;
            }

            if(error instanceof SyntaxError) {
                throw new RequestError("Aucun JSON valide n'a été retourné par le serveur.");
            }

            throw new RequestError("Impossible de joindre le serveur.");
        }
    }

    /**
     * Crée un lien vers une page
     * @param {string} className
     * @param {string} path - Ex. /shop/show?id=3
     * @returns {HTMLAnchorElement}
     */
    #createLink(className, path) {
        const linkEl = document.createElement("a");
        linkEl.className = className;
        linkEl.href = new URL(path, window.location.origin).href;

        return linkEl;
    }

    /**
     * Crée la figure avec la 1re image de la crèmerie, cliquable vers la fiche
     * @param {Shop} shop
     * @returns {HTMLElement}
     */
    #createShopFigure(shop) {
        const imageEl = document.createElement("img");
        imageEl.className = "shop-card__image";
        imageEl.src = shop.image_url;
        imageEl.alt = `Photo de ${shop.name}`;
        imageEl.loading = "lazy";

        const linkEl = this.#createLink("shop-card__link", `/shop/show?id=${shop.id}`);
        linkEl.append(imageEl);

        const figureEl = document.createElement("figure");
        figureEl.className = "shop-card__figure";
        figureEl.append(linkEl);

        return figureEl;
    }

    /**
     * Crée le titre avec le nom de la crèmerie, cliquable vers la fiche
     * @param {Shop} shop
     * @returns {HTMLHeadingElement}
     */
    #createShopTitle(shop) {
        const linkEl = this.#createLink("shop-card__link", `/shop/show?id=${shop.id}`);
        linkEl.textContent = shop.name;

        const titleEl = document.createElement("h2");
        titleEl.className = "shop-card__title";
        titleEl.append(linkEl);

        return titleEl;
    }

    /**
     * Crée l'adresse : la rue, puis la ville et la province
     * @param {Shop} shop
     * @returns {HTMLElement}
     */
    #createShopAddress(shop) {
        const addressEl = document.createElement("address");
        addressEl.append(
            shop.address,
            document.createElement("br"),
            `${shop.city_name}, ${shop.province_name}`,
        );

        return addressEl;
    }

    /**
     * Crée un paragraphe avec une classe
     * @param {string} className
     * @param {string} text
     * @returns {HTMLParagraphElement}
     */
    #createParagraph(className, text) {
        const paragraphEl = document.createElement("p");
        paragraphEl.className = className;
        paragraphEl.textContent = text;

        return paragraphEl;
    }

    /**
     * Crée une carte pour une crèmerie, comme celles de home.php
     * @param {Shop} shop
     * @returns {HTMLDivElement}
     */
    #createShopCard(shop) {
        const cardBodyEl = document.createElement("article");
        cardBodyEl.className = "shop-card__body";

        if(shop.image_url) {
            cardBodyEl.append(this.#createShopFigure(shop));
        }

        cardBodyEl.append(
            this.#createShopTitle(shop),
            this.#createParagraph("shop-card__count", `${shop.product_count} produit(s)`),
            this.#createShopAddress(shop),
        );

        if(shop.average_rating) {
            cardBodyEl.append(this.#createParagraph("shop-card__rating", `Note moyenne : ${shop.average_rating}/5`));
        }

        if(shop.description) {
            cardBodyEl.append(this.#createParagraph("shop-card__description", shop.description));
        }

        const productsEl = this.#createLink("shop-card__button site-button", `/shop/show?id=${shop.id}#produits`);
        productsEl.textContent = "Voir les produits";
        cardBodyEl.append(productsEl);

        // Bouton Modifier seulement pour l'admin ou la propriétaire (can_edit vient de apiSearch)
        if(shop.can_edit) {
            const editEl = this.#createLink("shop-card__button site-button", `/shop/edit?id=${shop.id}`);
            editEl.textContent = "Modifier";
            cardBodyEl.append(editEl);
        }

        const cardEl = document.createElement("div");
        cardEl.className = "shop-card";
        cardEl.append(cardBodyEl);

        return cardEl;
    }

    /**
     * Affiche le nombre de crèmeries trouvées et la liste des cartes
     * @param {Array<Shop>} shops
     * @param {HTMLDivElement} shopsEl
     * @returns {void}
     */
    #renderShops(shops, shopsEl) {
        if (shops.length === 0) {
            shopsEl.replaceChildren(this.#createParagraph("shop-list__count shop-list__empty", "Aucune crèmerie trouvée"));
            return;
        }

        const countShopsEl = this.#createParagraph("shop-list__count", `${shops.length} crèmerie(s) trouvée(s)`);

        const shopListEl = document.createElement("div");
        shopListEl.className = "shop-list";

        for (const shop of shops) {
            shopListEl.append(this.#createShopCard(shop));
        }

        shopsEl.replaceChildren(countShopsEl, shopListEl);
    }

    /**
     * Crée un conteneur pour les résultats et y met la liste affichée par le serveur
     * @param {HTMLFormElement} form
     * @returns {HTMLDivElement}
     */
    #createShopsElement(form) {
        const shopsEl = document.createElement("div");
        shopsEl.id = "shops";

        // Le compteur est juste après le formulaire, puis la liste (voir home.php)
        const messageEl = form.nextElementSibling;
        const listEl = messageEl.nextElementSibling;

        form.after(shopsEl);
        shopsEl.append(messageEl);

        if (listEl !== null && listEl.className === "shop-list") {
            shopsEl.append(listEl);
        }

        return shopsEl;
    }

    /**
     * Crée un élément qui affiche les erreurs d'une recherche
     * @returns {HTMLParagraphElement}
     */
    #createErrorElement() {
        const errorEl = document.createElement("p");
        errorEl.id = "shops-error";
        errorEl.setAttribute("role", "alert");

        return errorEl;
    }

    /**
     * Bloque le rechargement, demande les crèmeries à l'API et les affiche, l'adresse de la page change aussi (historique)
     * @param {SubmitEvent} event
     * @param {HTMLFormElement} form
     * @param {HTMLDivElement} shopsEl
     * @param {HTMLParagraphElement} errorEl
     * @returns {Promise<void>}
     */
    async #searchShops(event, form, shopsEl, errorEl) {
        event.preventDefault();
        errorEl.textContent = "";

        const formData = new FormData(form);
        const apiUrl = this.#buildUrl(this.#endpoint, formData);
        const pageUrl = this.#buildUrl(window.location.pathname, formData);

        try {
            const shops = await this.#getShops(apiUrl);

            window.history.pushState(null, "", pageUrl);

            this.#renderShops(shops, shopsEl);
        } catch {
            errorEl.textContent = "La liste des crèmeries est irrécupérable.";
        }
    }
}

customElements.define("live-search", LiveSearch);
