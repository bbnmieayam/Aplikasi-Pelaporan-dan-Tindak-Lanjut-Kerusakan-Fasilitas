document.querySelectorAll('form[data-konfirmasi]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        if (!confirm(form.dataset.konfirmasi)) e.preventDefault();
    });
});
