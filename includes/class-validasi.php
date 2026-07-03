<?php
/**
 * Class: Laptopku_Validasi
 * Fungsi: Kumpulan aturan validasi form (laptop, jurusan, kontak).
 *         Dipisah ke file sendiri agar mudah ditest dan dipakai ulang
 *         (dipanggil dari admin meta box maupun form kontak publik).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Laptopku_Validasi {

    /**
     * Validasi data laptop sebelum disimpan ke database.
     * @param array $data
     * @return array daftar pesan error (kosong = valid)
     */
    public static function validasi_laptop( $data ) {
        $errors = [];

        if ( empty( $data['brand'] ) ) {
            $errors[] = 'Brand laptop wajib diisi.';
        }

        if ( $data['harga'] === '' || ! is_numeric( $data['harga'] ) || (int) $data['harga'] < 0 ) {
            $errors[] = 'Harga harus berupa angka dan tidak boleh negatif.';
        }

        if ( $data['ram'] === '' || ! is_numeric( $data['ram'] ) || (int) $data['ram'] <= 0 ) {
            $errors[] = 'RAM harus berupa angka lebih dari 0.';
        }

        if ( empty( $data['cpu'] ) ) {
            $errors[] = 'Prosesor (CPU) wajib diisi.';
        }

        if ( ! in_array( $data['kategori'], [ 'ringan', 'menengah', 'berat' ], true ) ) {
            $errors[] = 'Kategori performa tidak valid.';
        }

        return $errors;
    }

    /**
     * Validasi form kontak (nama, email, pesan) di halaman publik "Hubungi Kami".
     * @param array $data
     * @return array daftar pesan error (kosong = valid)
     */
    public static function validasi_kontak( $data ) {
        $errors = [];

        if ( empty( trim( $data['nama'] ?? '' ) ) ) {
            $errors[] = 'Nama wajib diisi.';
        }

        if ( empty( $data['email'] ) || ! is_email( $data['email'] ) ) {
            $errors[] = 'Format email tidak valid.';
        }

        if ( empty( trim( $data['pesan'] ?? '' ) ) ) {
            $errors[] = 'Pesan tidak boleh kosong.';
        } elseif ( strlen( $data['pesan'] ) < 10 ) {
            $errors[] = 'Pesan minimal 10 karakter.';
        }

        return $errors;
    }
}
