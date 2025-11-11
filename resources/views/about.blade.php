@extends('Layouts.app')

@section('content')
    <h1 class="mb-4">About EduFun</h1>
    <p>EduFun adalah platform pendidikan yang bertujuan menyediakan materi gratis untuk mahasiswa pada
        bidang Data Science, Interactive Multimedia, Network Security, dan Software Engineering. Fokus kami adalah pada
        kebutuhan pengguna (student-centric), menyediakan materi per-kategori, daftar mata kuliah, dan detail konten yang
        mudah diakses.</p>

    <h2 class="mt-4">Main Features</h2>
    <ul class="list-group list-group-flush">
        <li class="list-group-item">Halaman Home menampilkan artikel terbaru beserta gambar dan cuplikan.</li>
        <li class="list-group-item">Halaman Category menunjukkan kategori mata kuliah; pemilihan berdasarkan NIM
            (ganjil/genap) sesuai instruksi
            tugas.</li>
        <li class="list-group-item">Halaman Detail menampilkan materi lengkap, tanggal, dan penulis.</li>
    </ul>
@endsection
