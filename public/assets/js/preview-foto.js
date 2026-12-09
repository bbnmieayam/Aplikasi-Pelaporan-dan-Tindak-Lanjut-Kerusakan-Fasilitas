const input = document.getElementById('foto');
if (input) {
    input.addEventListener('change', function () {
        const img = document.getElementById('preview');
        const file = input.files[0];
        if (!file || !file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = function () {
            img.src = reader.result;
            img.hidden = false;
        };
        reader.readAsDataURL(file);
    });
}
