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

    // L'image 1 est obligatoire (sauf si la crèmerie en a déjà une) et chaque photo fait 2 Mo au plus
    for (let i = 1; i <= 3; i++) {
        const image = form.querySelector("#image" + i);
        const file = image.files[0];
        // required : mis par fields.php seulement quand il n'y a pas encore d'image
        if(image.required && !file) {
            showError(image, "L'image " + i + " est obligatoire.");
            valid = false;
        } else if (file && file.size > 2000000) {
            showError(image, "L'image " + i + " doit faire moins de 2 Mo.");
            // On vide le champ : on peut enregistrer sans cette photo ou en choisir une autre
            image.value = "";
            // Vider le champ ne déclenche pas "change" : on le déclenche pour effacer l'aperçu
            image.dispatchEvent(new Event("change"));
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
