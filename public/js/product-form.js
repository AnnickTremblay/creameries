// Validation JS du formulaire de produit, avant l'envoi au serveur
// PHP refait la même validation dans ProductController

// Prix : un nombre avec 0, 1 ou 2 décimales, avec un point ou une virgule (ex. 4,50)
const pricePattern = /^\d+([.,]\d{1,2})?$/;

/**
 * Affiche un message d'erreur sous un champ
 *
 * @param {HTMLElement} field - Le champ en erreur
 * @param {string} message - Le message à afficher
 */
function showError(field, message) {
    const error = document.createElement("p");
    error.className = "site-form-error js-error";
    error.textContent = message;
    field.classList.add("site-form-input__error");
    field.after(error);
}

/**
 * Vérifie les champs et retourne true si tout est valide
 *
 * @param {HTMLFormElement} form - Le formulaire de produit
 * @returns {boolean}
 */
function validateForm(form) {
    // On enlève les erreurs du dernier essai
    form.querySelectorAll(".js-error").forEach((error) => error.remove());
    form.querySelectorAll(".site-form-input__error").forEach((field) => field.classList.remove("site-form-input__error"));

    let valid = true;

    const name = form.querySelector("#name");
    if (name.value.trim() === "") {
        showError(name, "Le nom est obligatoire");
        valid = false;
    }

    const price = form.querySelector("#price");
    if (!pricePattern.test(price.value.trim())) {
        showError(price, "Le prix doit être un nombre, ex. 4,50");
        valid = false;
    }

    return valid;
}

function main() {
    const form = document.querySelector(".product-form");
    if (form) {
        form.addEventListener("submit", (event) => {
            if (!validateForm(form)) {
                event.preventDefault();
            }
        });
    }

    // Demande une confirmation avant de supprimer un produit
    document.querySelectorAll("form[data-confirm]").forEach((deleteForm) => {
        deleteForm.addEventListener("submit", (event) => {
            if (!confirm(deleteForm.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });
}

main();
