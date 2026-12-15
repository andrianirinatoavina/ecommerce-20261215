document.addEventListener('DOMContentLoaded', function () {

    const formulaires = document.querySelectorAll('.form-suppression');

    formulaires.forEach(function (formulaire) {

        formulaire.addEventListener('submit', function (event) {

            const confirmation = confirm(
                'Voulez-vous vraiment supprimer cet élément ?'
            );

            if (!confirmation) {
                event.preventDefault();
            }

        });

    });

});