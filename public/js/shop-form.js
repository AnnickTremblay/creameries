// Validation JS du formulaire de crèmerie, avant l'envoi au serveur
// PHP refait la même validation dans ShopController

// Format canadien, ex. H1Y 1W5 ou H1Y1W5
const postalCodePattern = /^[A-Za-z]\d[A-Za-z] ?\d[A-Za-z]\d$/;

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
 * @param {HTMLFormElement} form - Le formulaire de crèmerie
 * @returns {boolean}
 */
function validateForm(form) {
    // On enlève les erreurs du dernier essai
    form.querySelectorAll(".js-error").forEach((error) => error.remove());
    form.querySelectorAll(".site-form-input__error").forEach((field) => field.classList.remove("site-form-input__error"));

    let valid = true;
    const required = [
        ["name", "Le nom est obligatoire"],
        ["address", "L'adresse est obligatoire"],
        ["city_id", "La ville est obligatoire"],
    ];

    for (const [id, message] of required) {
        const field = form.querySelector("#" + id);
        if (field.value.trim() === "") {
            showError(field, message);
            valid = false;
        }
    }

    // Le code postal est facultatif, mais s'il est rempli il doit avoir le bon format
    const postalCode = form.querySelector("#postal_code");
    if (postalCode.value.trim() !== "" && !postalCodePattern.test(postalCode.value.trim())) {
        showError(postalCode, "Le code postal doit avoir le format H1Y 1W5");
        valid = false;
    }

    // L'image 1 est obligatoire, et chaque image remplie doit être une adresse web
    for (let i = 1; i <= 3; i++) {
        const image = form.querySelector("#image" + i + "_url");
        const value = image.value.trim();
        if (i === 1 && value === "") {
            showError(image, "L'image 1 est obligatoire");
            valid = false;
        } else if (value !== "" && !image.checkValidity()) {
            // checkValidity : le navigateur vérifie le format d'un champ type="url"
            showError(image, "L'image " + i + " doit être une adresse web (https://…)");
            valid = false;
        }
    }

    // Au moins une catégorie doit être cochée
    const checked = form.querySelectorAll('input[name="categories[]"]:checked');
    if (checked.length === 0) {
        showError(form.querySelector(".shop-create__category-list"), "Choisir au moins une catégorie");
        valid = false;
    }

    return valid;
}

function main() {
    const form = document.querySelector(".shop-create__form");
    if (form) {
        form.addEventListener("submit", (event) => {
            if (!validateForm(form)) {
                event.preventDefault();
            }
        });
    }

    // Demande une confirmation avant de supprimer une crèmerie
    document.querySelectorAll("form[data-confirm]").forEach((deleteForm) => {
        deleteForm.addEventListener("submit", (event) => {
            if (!confirm(deleteForm.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });
}

main();
