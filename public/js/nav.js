
/**
 * Initialise la fonctionnalité du mode sombre
 *
 * @returns {void}
 */
function main() {
    const darkModeClass = 'dark-mode';
    const buttonClass = 'dark-mode-button';
    const navList = document.querySelector('.nav-list');

    if (!navList) {
        return;
    }

    const button = createDarkModeButton(buttonClass);
    const item = document.createElement('li');
    item.classList.add('nav-list__item');
    item.append(button);

    navList.append(item);

    // Le mode sombre est peut-être déjà mis par header.php (choix gardé) : le bouton doit alors proposer le Mode clair
    if (document.body.classList.contains(darkModeClass)) {
        button.setAttribute("aria-label", "Mode clair");
    }

    button.addEventListener("click", () => {
        toggleDarkMode(button, darkModeClass);
    });
}

main();

/**
 * Crée le bouton du mode sombre
 *
 * @param {string} buttonClass - Classe CSS du bouton
 * @returns {HTMLButtonElement} Le bouton créé
 */
function createDarkModeButton(buttonClass) {
    const button = document.createElement("button");
    const icon = document.createElement("img");

    icon.src = "/public/images/mode-sombre.svg";
    icon.alt = "Mode sombre";
    icon.classList.add("dark-mode-icon");

    button.type = "button";
    button.setAttribute("aria-label", "Mode sombre");
    button.classList.add(buttonClass);
    button.append(icon);

    return button;
}

/**
 * Active ou désactive le mode sombre, et garde le choix pour les prochaines pages
 *
 * @param {HTMLButtonElement} button - Le bouton du mode sombre
 * @param {string} darkModeClass - Classe CSS du mode sombre
 * @returns {void}
 */
function toggleDarkMode(button, darkModeClass) {
    const darkModeEnabled =
        document.body.classList.toggle(darkModeClass);

    button.setAttribute(
        "aria-label",
        darkModeEnabled ? "Mode clair" : "Mode sombre"
    );

    // localStorage : le choix reste dans le navigateur, même après avoir fermé l'onglet
    if (darkModeEnabled) {
        localStorage.setItem('theme', 'dark');
    } else {
        localStorage.setItem('theme', 'light');
    }
}
