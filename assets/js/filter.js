/**
 * filter.js
 * Fungsi: Mengambil data Jurusan & Laptop dari REST API custom (laptopku/v1)
 *         lalu merender kartu laptop secara dinamis tanpa reload halaman.
 *         Variabel `laptopkuAjax` (restUrl, nonce) di-inject dari PHP via wp_localize_script.
 */

document.addEventListener('DOMContentLoaded', function () {
    const selectJurusan = document.getElementById('filter-jurusan');
    const inputBudget   = document.getElementById('filter-budget');
    const inputBrand    = document.getElementById('filter-brand');
    const formFilter    = document.getElementById('form-filter-laptop');
    const hasilWrapper  = document.getElementById('hasil-laptop');
    const templateKartu = document.getElementById('template-kartu-laptop');

    if (!formFilter) {
        return; // bukan halaman katalog, hentikan script
    }

    /**
     * Ambil daftar jurusan untuk mengisi dropdown filter
     */
    function muatJurusan() {
        fetch(laptopkuAjax.restUrl + 'jurusan')
            .then((res) => res.json())
            .then((data) => {
                data.forEach((jurusan) => {
                    const opt = document.createElement('option');
                    opt.value = jurusan.nama.toLowerCase().replace(/\s+/g, '-');
                    opt.textContent = jurusan.nama;
                    selectJurusan.appendChild(opt);
                });
            })
            .catch(() => {
                console.error('Gagal memuat data jurusan.');
            });
    }

    /**
     * Ambil & render daftar laptop sesuai filter yang dipilih user
     */
    function muatLaptop(params = {}) {
        hasilWrapper.innerHTML = '<p class="text-muted">Memuat data laptop...</p>';

        const query = new URLSearchParams(params).toString();
        fetch(laptopkuAjax.restUrl + 'laptop?' + query)
            .then((res) => res.json())
            .then((data) => renderLaptop(data))
            .catch(() => {
                hasilWrapper.innerHTML = '<p class="text-danger">Gagal memuat data laptop.</p>';
            });
    }

    /**
     * Render array data laptop ke dalam grid kartu Bootstrap
     */
    function renderLaptop(daftarLaptop) {
        hasilWrapper.innerHTML = '';

        if (!daftarLaptop.length) {
            hasilWrapper.innerHTML = '<p class="text-muted">Tidak ada laptop yang sesuai dengan filter.</p>';
            return;
        }

        daftarLaptop.forEach((laptop) => {
            const clone = templateKartu.content.cloneNode(true);

            clone.querySelector('.laptop-gambar').src = laptop.gambar || 'https://via.placeholder.com/300x180?text=LaptopKu';
            clone.querySelector('.laptop-nama').textContent = laptop.nama;
            clone.querySelector('.laptop-brand').textContent = laptop.brand;
            clone.querySelector('.laptop-ram').textContent = laptop.ram;
            clone.querySelector('.laptop-cpu').textContent = laptop.cpu;
            clone.querySelector('.laptop-harga').textContent = Number(laptop.harga).toLocaleString('id-ID');
            clone.querySelector('.laptop-link').href = laptop.link;

            hasilWrapper.appendChild(clone);
        });
    }

    // Submit form filter -> ambil ulang data laptop sesuai kriteria
    formFilter.addEventListener('submit', function (e) {
        e.preventDefault();
        muatLaptop({
            jurusan: selectJurusan.value,
            budget_max: inputBudget.value,
            brand: inputBrand.value,
        });
    });

    // Reset filter -> tampilkan ulang semua laptop
    document.getElementById('btn-reset-filter').addEventListener('click', function () {
        setTimeout(() => muatLaptop(), 0);
    });

    // Load awal saat halaman dibuka
    muatJurusan();
    muatLaptop();
});

/**
 * hapusLaptop(id)
 * Fungsi opsional untuk tombol Delete di halaman admin custom (di luar wp-admin bawaan).
 * Memanggil endpoint DELETE /laptopku/v1/laptop/{id} yang hanya bisa diakses admin.
 */
function hapusLaptop(id) {
    if (!confirm('Yakin ingin menghapus data laptop ini?')) {
        return;
    }

    fetch(laptopkuAjax.restUrl + 'laptop/' + id, {
        method: 'DELETE',
        headers: {
            'X-WP-Nonce': laptopkuAjax.nonce,
        },
    })
        .then((res) => res.json())
        .then((data) => {
            alert(data.message || 'Data berhasil dihapus.');
            location.reload();
        })
        .catch(() => {
            alert('Gagal menghapus data.');
        });
}
