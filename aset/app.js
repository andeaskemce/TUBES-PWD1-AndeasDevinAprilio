// Menjalankan kode setelah halaman selesai dimuat
document.addEventListener('DOMContentLoaded', () => {

    // Mengambil seluruh formulir yang membutuhkan konfirmasi
    const forms = document.querySelectorAll('form[data-confirm]');

    forms.forEach((form) => {

        form.addEventListener('submit', (event) => {

            // Mengambil pesan konfirmasi
            const message =
                form.dataset.confirm || 'Yakin ingin melanjutkan?';

            // Membatalkan proses jika pengguna memilih batal
            if (!window.confirm(message)) {
                event.preventDefault();
            }

        });

    });

});