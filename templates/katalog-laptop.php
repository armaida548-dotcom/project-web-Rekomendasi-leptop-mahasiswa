<?php
/**
 * Template: katalog-laptop.php
 * Fungsi: Tampilan publik halaman "Temukan Laptop".
 *         Data diambil secara dinamis lewat AJAX ke REST API (lihat assets/js/filter.js)
 *         sehingga filter jurusan/budget/brand tidak reload halaman.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="container py-5" id="laptopku-katalog">

    <h2 class="mb-4 fw-bold">Temukan Laptop Sesuai Jurusanmu</h2>

    <!-- FORM FILTER (READ dengan parameter) -->
    <form id="form-filter-laptop" class="row g-3 mb-4 p-3 border rounded bg-light">
        <div class="col-md-4">
            <label for="filter-jurusan" class="form-label">Jurusan</label>
            <select id="filter-jurusan" class="form-select">
                <option value="">-- Semua Jurusan --</option>
                <!-- Diisi otomatis oleh filter.js dari endpoint /laptopku/v1/jurusan -->
            </select>
        </div>
        <div class="col-md-4">
            <label for="filter-budget" class="form-label">Budget Maksimal (Rp)</label>
            <input type="number" id="filter-budget" class="form-control" min="0" placeholder="Contoh: 10000000">
        </div>
        <div class="col-md-4">
            <label for="filter-brand" class="form-label">Brand</label>
            <input type="text" id="filter-brand" class="form-control" placeholder="Contoh: Asus">
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Cari Laptop</button>
            <button type="reset" class="btn btn-outline-secondary" id="btn-reset-filter">Reset</button>
        </div>
    </form>

    <!-- HASIL PENCARIAN (diisi dinamis oleh JS) -->
    <div id="hasil-laptop" class="row g-4">
        <p class="text-muted">Memuat data laptop...</p>
    </div>

</div>

<!-- Template kartu laptop (dipakai berulang oleh JS, disembunyikan dari tampilan) -->
<template id="template-kartu-laptop">
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <img src="" class="card-img-top laptop-gambar" alt="Gambar Laptop" style="height:180px;object-fit:cover;">
            <div class="card-body">
                <h5 class="card-title laptop-nama"></h5>
                <p class="card-text mb-1"><strong>Brand:</strong> <span class="laptop-brand"></span></p>
                <p class="card-text mb-1"><strong>RAM:</strong> <span class="laptop-ram"></span> GB</p>
                <p class="card-text mb-1"><strong>CPU:</strong> <span class="laptop-cpu"></span></p>
                <p class="card-text mb-1"><strong>Harga:</strong> Rp<span class="laptop-harga"></span></p>
                <a href="#" class="btn btn-sm btn-primary laptop-link">Lihat Detail</a>
            </div>
        </div>
    </div>
</template>
