// Interaksi kecil untuk halaman pegawai. Tidak ada logika bisnis di sini.
(function () {
    // Buka dan tutup dialog: <button data-dialog-open="id"> dan <button data-dialog-close>
    document.addEventListener('click', function (e) {
        var openBtn = e.target.closest('[data-dialog-open]');
        if (openBtn) {
            var dlg = document.getElementById(openBtn.getAttribute('data-dialog-open'));
            if (dlg && typeof dlg.showModal === 'function') {
                // Isi kolom dialog dari atribut data-fill-*
                Object.keys(openBtn.dataset).forEach(function (key) {
                    if (key.indexOf('fill') !== 0) return;
                    var name = key.charAt(4).toLowerCase() + key.slice(5);
                    var target = dlg.querySelector('[data-fill="' + name + '"]');
                    if (!target) return;
                    if ('value' in target) { target.value = openBtn.dataset[key]; }
                    else { target.textContent = openBtn.dataset[key]; }
                });
                var formAction = openBtn.getAttribute('data-form-action');
                var form = dlg.querySelector('form');
                if (formAction && form) form.setAttribute('action', formAction);
                dlg.showModal();
                var first = dlg.querySelector('input:not([type=hidden]), select, textarea');
                if (first) first.focus();
            }
            return;
        }

        if (e.target.closest('[data-dialog-close]')) {
            var parent = e.target.closest('dialog');
            if (parent) parent.close();
            return;
        }

        // Klik di area gelap di luar dialog menutupnya
        if (e.target.tagName === 'DIALOG') { e.target.close(); return; }

        if (e.target.closest('[data-print]')) { window.print(); }
    });

    // Konfirmasi sebelum aksi penting: <form data-confirm="Yakin?">
    // Tombol kirim dikunci setelah diklik supaya tidak terkirim dua kali.
    document.addEventListener('submit', function (e) {
        var form = e.target;
        var msg = form.getAttribute('data-confirm');
        if (msg && !window.confirm(msg)) { e.preventDefault(); return; }

        window.setTimeout(function () {
            form.querySelectorAll('button[type=submit]').forEach(function (b) { b.disabled = true; });
        }, 0);
    });

    // Buka kembali dialog yang formnya gagal divalidasi
    var reopen = document.querySelector('dialog[data-open-on-error]');
    if (reopen && typeof reopen.showModal === 'function') reopen.showModal();
})();
