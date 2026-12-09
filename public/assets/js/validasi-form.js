document.querySelectorAll('input, textarea').forEach(function (el) {
    function cek() {
        let pesan = '';
        if (el.type === 'file' && el.files[0]) {
            const f = el.files[0];
            if (!['image/jpeg', 'image/png'].includes(f.type)) pesan = 'Foto harus JPG atau PNG.';
            else if (f.size > 2 * 1024 * 1024) pesan = 'Ukuran foto maksimal 2 MB.';
        } else if (el.name === 'deskripsi' && el.value.trim().length < 10) {
            pesan = 'Deskripsi minimal 10 karakter.';
        } else if (el.name === 'lokasi' && !el.value.trim()) {
            pesan = 'Lokasi wajib diisi.';
        } else if (el.name === 'konfirmasi' && el.value !== el.form.password.value) {
            pesan = 'Konfirmasi password tidak sama.';
        }
        el.setCustomValidity(pesan);
    }
    el.addEventListener('input', cek);
    el.addEventListener('change', cek);
    if (el.form) el.form.addEventListener('submit', cek);
    if (el.form) el.form.querySelector('button').addEventListener('click', cek);
});
