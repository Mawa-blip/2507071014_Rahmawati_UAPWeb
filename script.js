document.addEventListener('DOMContentLoaded', function () {
    var tautanHapus = document.querySelectorAll('[data-konfirmasi]');
    tautanHapus.forEach(function (tautan) {
        tautan.addEventListener('click', function (event) {
            if (!window.confirm(tautan.getAttribute('data-konfirmasi'))) {
                event.preventDefault();
            }
        });
    });
});
