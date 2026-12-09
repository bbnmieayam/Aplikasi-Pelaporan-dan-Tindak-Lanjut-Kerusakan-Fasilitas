// Filter tabel berdasarkan kata kunci
const cari = document.getElementById('cari');
if (cari) {
    cari.addEventListener('input', function () {
        const kata = cari.value.toLowerCase();
        document.querySelectorAll('table.daftar tr').forEach(function (baris, i) {
            if (i > 0) baris.hidden = !baris.textContent.toLowerCase().includes(kata);
        });
    });
}

// Modal untuk memperbesar foto bukti
document.querySelectorAll('img.foto:not(#preview)').forEach(function (img) {
    const modal = document.createElement('dialog');
    const besar = img.cloneNode();
    besar.className = 'foto-besar';
    modal.appendChild(besar);
    document.body.appendChild(modal);
    img.style.cursor = 'zoom-in';
    img.addEventListener('click', function () { modal.showModal(); });
    modal.addEventListener('click', function () { modal.close(); });
});
