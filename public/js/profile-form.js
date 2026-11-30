// Validation JS du formulaire Mon compte, avant l'envoi au serveur
// PHP refait la vérification des longueurs dans ProfileController

// Format canadien, ex. H1Y 1W5 ou H1Y1W5
const postalCodePattern = /^[A-Za-z]\d[A-Za-z] ?\d[A-Za-z]\d$/;
// Chiffres, espaces, tirets, points, parenthèses et le + du code de pays
const phonePattern = /^[0-9 ()+.-]{7,20}$/;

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
 * Vérifie les champs remplis et retourne true si tout est valide
 * Tous les champs du profil sont facultatifs
 *
 * @param {HTMLFormElement} form - Le formulaire du profil
 * @returns {boolean}
 */
function validateForm(form) {
    // On enlève les erreurs du dernier essai
    form.querySelectorAll(".js-error").forEach((error) => error.remove());
    form.querySelectorAll(".site-form-input__error").forEach((field) => field.classList.remove("site-form-input__error"));

    let valid = true;

    const phone = form.querySelector("#phone");
    if (phone.value.trim() !== "" && !phonePattern.test(phone.value.trim())) {
        showError(phone, "Le téléphone doit avoir le format 514 555-1234");
        valid = false;
    }

    const postalCode = form.querySelector("#postal_code");
    if (postalCode.value.trim() !== "" && !postalCodePattern.test(postalCode.value.trim())) {
        showError(postalCode, "Le code postal doit avoir le format H1Y 1W5");
        valid = false;
    }

    // La date de naissance ne peut pas être dans le futur
    const birthDate = form.querySelector("#birth_date");
    if (birthDate.value !== "" && new Date(birthDate.value) > new Date()) {
        showError(birthDate, "La date de naissance ne peut pas être dans le futur");
        valid = false;
    }

    return valid;
}

function main() {
    const form = document.querySelector(".profile-form");
    if (!form) {
        return;
    }

    form.addEventListener("submit", (event) => {
        if (!validateForm(form)) {
            event.preventDefault();
        }
    });
}

main();
