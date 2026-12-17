@extends('layouts.app')

@section('title', 'Form Pesanan Souvenir')

@section('content')
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <p class="text-brand fw-semibold mb-1">Pemesanan Online</p>
                    <h1 class="section-title mb-0">Form Pesanan Souvenir</h1>
                </div>
                <span class="badge text-bg-light border px-3 py-2">
                    <i class="bi bi-geo-alt-fill text-brand me-1"></i>API Wilayah Indonesia
                </span>
            </div>

            @if ($apiUnavailable)
                <div class="alert alert-warning d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-wifi-off fs-5"></i>
                    <div>
                        Daftar wilayah sedang tidak dapat dimuat dari API pihak ketiga. Anda tetap dapat mengisi nama penerima dan mencoba memuat ulang nanti.
                    </div>
                </div>
            @endif

            <div class="card card-soft">
                <div class="card-body p-4 p-lg-5">
                    <form id="form-pesanan" novalidate>
                        <div class="mb-3">
                            <label for="nama" class="form-label fw-semibold">Nama penerima</label>
                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                class="form-control"
                                placeholder="Masukkan nama lengkap penerima"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="produk" class="form-label fw-semibold">Produk souvenir</label>
                            <select id="produk" name="produk" class="form-select">
                                <option value="">Pilih produk (opsional)</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}">
                                        {{ $product->name }} — Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="provinsi" class="form-label fw-semibold">Provinsi</label>
                                <select id="provinsi" name="provinsi" class="form-select" required>
                                    <option value="">Pilih provinsi</option>
                                    @foreach ($provinsi as $p)
                                        <option value="{{ $p['id'] }}">{{ $p['name'] }}</option>
                                    @endforeach
                                </select>
                                <div class="form-text">
                                    {{ count($provinsi) }} provinsi dimuat dari <code>emsifa/api-wilayah-indonesia</code>.
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="kota" class="form-label fw-semibold">Kota / Kabupaten</label>
                                <select id="kota" name="kota" class="form-select" required>
                                    <option value="">Pilih kota</option>
                                </select>
                                <div id="kota-status" class="form-text">
                                    Pilih provinsi terlebih dahulu untuk memuat daftar kota.
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="alamat" class="form-label fw-semibold">Alamat lengkap</label>
                            <textarea
                                id="alamat"
                                name="alamat"
                                rows="2"
                                class="form-control"
                                placeholder="Jalan, nomor rumah, RT/RW, kode pos"
                            ></textarea>
                        </div>

                        <div id="ringkasan-tujuan" class="alert alert-info d-none mb-4">
                            <div class="fw-semibold mb-1"><i class="bi bi-check-circle-fill me-1"></i>Tujuan Pengiriman Terpilih</div>
                            <div id="ringkasan-text" class="small mb-0"></div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-brand px-4">
                                <i class="bi bi-bag-check me-1"></i>Konfirmasi Pesanan
                            </button>
                            <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary">
                                Lihat Katalog
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
const provinsiSelect = document.getElementById('provinsi');
const kotaSelect = document.getElementById('kota');
const kotaStatus = document.getElementById('kota-status');
const ringkasanBox = document.getElementById('ringkasan-tujuan');
const ringkasanText = document.getElementById('ringkasan-text');

function updateSummary() {
    const provOpt = provinsiSelect.options[provinsiSelect.selectedIndex];
    const kotaOpt = kotaSelect.options[kotaSelect.selectedIndex];
    const nama = document.getElementById('nama').value.trim();

    if (provinsiSelect.value && kotaSelect.value) {
        const penerima = nama ? `${nama} — ` : '';
        ringkasanText.textContent = `${penerima}${kotaOpt.text}, ${provOpt.text}`;
        ringkasanBox.classList.remove('d-none');
    } else {
        ringkasanBox.classList.add('d-none');
    }
}

provinsiSelect.addEventListener('change', async function () {
    ringkasanBox.classList.add('d-none');

    if (!this.value) {
        kotaSelect.innerHTML = '<option value="">Pilih kota</option>';
        kotaStatus.textContent = 'Pilih provinsi terlebih dahulu untuk memuat daftar kota.';
        return;
    }

    kotaSelect.innerHTML = '<option value="">Memuat...</option>';
    kotaStatus.textContent = 'Mengambil daftar kota dari /pesan/kota/' + this.value + '...';

    try {
        const res = await fetch('/pesan/kota/' + encodeURIComponent(this.value));
        const data = await res.json();

        kotaSelect.innerHTML = '<option value="">Pilih kota</option>';
        data.forEach(k => {
            const opt = document.createElement('option');
            opt.value = k.id;
            opt.textContent = k.name;
            kotaSelect.appendChild(opt);
        });

        kotaStatus.textContent = data.length > 0
            ? `${data.length} kota / kabupaten tersedia.`
            : 'Data kota tidak tersedia saat ini.';
    } catch (err) {
        kotaSelect.innerHTML = '<option value="">Gagal memuat kota</option>';
        kotaStatus.textContent = 'Tidak dapat terhubung ke server wilayah.';
    }
});

kotaSelect.addEventListener('change', updateSummary);
document.getElementById('nama').addEventListener('input', updateSummary);

document.getElementById('form-pesanan').addEventListener('submit', function (e) {
    e.preventDefault();
    updateSummary();
});
</script>
@endpush
