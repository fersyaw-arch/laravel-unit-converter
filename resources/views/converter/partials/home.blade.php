@php
    $categoryDescriptions = [
        'length'      => 'Konversi satuan jarak dan panjang seperti millimeter, centimeter, meter, kilometer, inch, foot, yard, dan mile.',
        'weight'      => 'Konversi satuan massa dan berat meliputi milligram, gram, kilogram, ounce, dan pound.',
        'temperature' => 'Konversi skala suhu antara Celsius, Fahrenheit, dan Kelvin dengan validasi batas nol mutlak.',
    ];
@endphp

<section class="card">
    <h1 style="margin-top: 0;">Selamat Datang di Unit Converter</h1>
    <p class="text-muted" style="margin: 0;">
        Aplikasi konversi satuan berbasis web yang memproses perhitungan secara akurat di sisi server. Pilih salah satu kategori konversi di bawah ini atau melalui menu navigasi di atas untuk memulai.
    </p>

    <div class="category-grid">
        @foreach ($categories as $categoryKey => $categoryLabel)
            <a
                href="{{ route('converter.show', ['category' => $categoryKey]) }}"
                class="category-card"
            >
                <h2 style="margin: 0 0 0.5rem; font-size: 1.1rem;">
                    {{ $categoryLabel }}
                </h2>
                <p class="text-muted" style="margin: 0;">
                    {{ $categoryDescriptions[$categoryKey] ?? 'Buka halaman konversi satuan.' }}
                </p>
            </a>
        @endforeach
    </div>
</section>
