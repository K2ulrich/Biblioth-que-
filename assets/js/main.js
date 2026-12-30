/**
 * main.js
 * Interactions JavaScript côté client :
 * - menu mobile
 * - confirmation avant suppression / retrait
 * - validation légère des formulaires (en complément de la validation serveur,
 *   qui reste la seule validation faisant foi pour la sécurité)
 */

document.addEventListener('DOMContentLoaded', function () {
    initialiserMenuMobile();
    initialiserConfirmations();
    initialiserValidationFormulaires();
});

/**
 * Ouvre / ferme le menu de navigation sur petit écran.
 */
function initialiserMenuMobile() {
    var bouton = document.getElementById('boutonMenu');
    var navigation = document.getElementById('navigationPrincipale');

    if (!bouton || !navigation) {
        return;
    }

    bouton.addEventListener('click', function () {
        var estOuvert = navigation.classList.toggle('ouvert');
        bouton.setAttribute('aria-expanded', estOuvert ? 'true' : 'false');
    });
}

/**
 * Demande une confirmation avant l'envoi de tout formulaire portant
 * un attribut data-confirmation sur son bouton de soumission.
 */
function initialiserConfirmations() {
    document.querySelectorAll('button[data-confirmation]').forEach(function (bouton) {
        bouton.addEventListener('click', function (evenement) {
            var message = bouton.getAttribute('data-confirmation') || 'Confirmez-vous cette action ?';
            if (!window.confirm(message)) {
                evenement.preventDefault();
            }
        });
    });
}

/**
 * Ajoute une validation JavaScript de confort sur les formulaires principaux.
 * Cette validation ne remplace jamais la validation serveur : elle améliore
 * seulement l'expérience utilisateur en affichant les erreurs immédiatement.
 */
function initialiserValidationFormulaires() {
    document.querySelectorAll('form').forEach(function (formulaire) {
        formulaire.addEventListener('submit', function (evenement) {
            var champsInvalides = formulaire.querySelectorAll(':invalid');

            if (champsInvalides.length > 0) {
                evenement.preventDefault();
                champsInvalides[0].focus();

                champsInvalides.forEach(function (champ) {
                    champ.classList.add('champ-invalide');
                });
            }
        });

        formulaire.querySelectorAll('input, textarea').forEach(function (champ) {
            champ.addEventListener('input', function () {
                champ.classList.remove('champ-invalide');
            });
        });
    });
}
