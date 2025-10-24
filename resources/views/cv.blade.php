@extends('layouts.app')

@section('content')
<div class="grid grid-cols-3 gap-8">
    {{-- Sidebar kiri --}}
    <aside>
        <h2 class="text-xl font-semibold mb-3">Kontak</h2>
        <ul class="text-sm mb-6">
            <li><strong>Email:</strong> dhanuangg@example.com</li>
            <li><strong>Phone:</strong> +62 812 3456 7890</li>
            <li><strong>Location:</strong> Yogyakarta, Indonesia</li>
        </ul>

        <h2 class="text-xl font-semibold mb-3">Pendidikan</h2>
        <p>S1 Sistem Informasi</p>
        <p class="text-gray-600 text-sm mb-6">
          SD N Jono (2011-2017) <br>
          MTS Al Islam Jono (2017-2020) <br>
          SMKS Pancasil 1 Kutoarjo (2020-2023) <br>
            Universitas Teknologi Yogyakarta (2023 - Sekarang)
        </p>

        <h2 class="text-xl font-semibold mb-3">Kemampuan</h2>
        @component('components.skill', ['name' => 'PHP', 'level' => 85]) @endcomponent
        @component('components.skill', ['name' => 'JavaScript', 'level' => 80]) @endcomponent
        @component('components.skill', ['name' => 'HTML & CSS', 'level' => 90]) @endcomponent
        @component('components.skill', ['name' => 'MySQL', 'level' => 75]) @endcomponent
    </aside>

    {{-- Konten utama --}}
    <section class="col-span-2">
        <div class="flex items-center gap-6 mb-6">
            <img src="{{ asset('images/profil.jpg') }}" alt="Foto Profil" class="w-28 h-28 rounded-full border-4 border-blue-600 object-cover">
            <div>
                <h1 class="text-2xl font-bold">Rahmad Dhanu Widi Anggoro</h1>
                <p class="text-gray-700">Web Developer / Mahasiswa Sistem Informasi</p>
            </div>
        </div>

        <h2 class="text-xl font-bold mb-2">Tentang Saya</h2>
        <p class="text-gray-700 leading-relaxed mb-6">
            Saya adalah mahasiswa Sistem Informasi yang memiliki minat kuat dalam pengembangan web.
            Fokus saya adalah menciptakan sistem informasi yang efisien, responsif, dan mudah digunakan.
            Saya terbiasa bekerja dengan HTML, CSS, JavaScript, dan PHP untuk membangun website dinamis
            serta memahami analisis kebutuhan pengguna dan desain antarmuka (UI/UX).
        </p>

        <h2 class="text-xl font-bold mb-3">Pengalaman</h2>
        @component('components.card', [
            'title' => 'Junior Web Developer',
            'desc' => 'Mengembangkan website wisata Purworejo menentukan rute terdekat.'
        ]) @endcomponent

        @component('components.card', [
            'title' => 'Junior Web Developer',
            'desc' => 'Membuat tampilan login pada web site wisata purworejo yang saya buat sebelumnya.'
        ]) @endcomponent
    </section>
</div>
@endsection
