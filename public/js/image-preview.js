/**
 * Affiche l'aperçu de la photo choisie (input type="file"), avant l'envoi du formulaire
 * Adapté de cone-pistache : on lit un fichier au lieu d'une adresse web
 */
class ImagePreview extends HTMLElement {
    /** @type {HTMLInputElement | null} */
    input = null;

    /** @type {HTMLDivElement | null} */
    preview = null;

    connectedCallback() {
        this.input = this.querySelector('input[type="file"]');
        if (!this.input) return;

        // La boîte de l'aperçu, juste sous le champ
        this.preview = document.createElement("div");
        this.preview.className = "image-preview";
        this.input.after(this.preview);

        this.input.addEventListener("change", () => this.showPreview());
    }

    /**
     * Affiche la photo choisie et le bouton pour la retirer
     *
     * @returns {void}
     */
    showPreview() {
        // On vide l'ancien aperçu
        this.preview.replaceChildren();
        const file = this.input.files[0];
        if (!file) return;

        const image = document.createElement("img");
        image.alt = "Aperçu de la photo choisie";
        // Le navigateur crée une adresse temporaire pour lire la photo sans l'envoyer
        image.src = URL.createObjectURL(file);
        image.addEventListener("load", () => URL.revokeObjectURL(image.src));
        image.addEventListener("error", () => {
            const message = document.createElement("p");
            message.textContent = "Ce fichier n'est pas une image valide.";
            image.replaceWith(message);
        });

        // Vide le champ : la photo choisie par erreur ne sera pas envoyée
        const button = document.createElement("button");
        button.type = "button";
        button.className = "image-preview__remove";
        button.textContent = "Retirer la photo";
        button.addEventListener("click", () => {
            this.input.value = "";
            this.showPreview();
            this.input.focus();
        });

        this.preview.append(image, button);
    }
}

customElements.define("image-preview", ImagePreview);