@extends('layouts.frontend')

@section('title', 'Pendaftaran Berhasil - ' . $data['event_judul'])

@section('content')

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">

                {{-- Card Sukses --}}
                <div class="text-center mb-4">
                    <div style="width:80px; height:80px; background:#d8f3dc; border-radius:50%;
                                display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"
                             fill="none" stroke="#1B4332" stroke-width="2.5">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>
                    <h2 class="fw-bold" style="color:#1B4332;">Pendaftaran Berhasil!</h2>
                    <p class="text-muted">Terima kasih telah mendaftar. Berikut ringkasan pendaftaran kamu.</p>
                </div>

                {{-- Ringkasan Event --}}
                <div class="card border-0 shadow-sm mb-4" style="border-radius:16px; overflow:hidden;">
                    @if($data['event_gambar'])
                        <img src="{{ asset('storage/' . $data['event_gambar']) }}"
                             alt="{{ $data['event_judul'] }}"
                             style="width:100%; height:180px; object-fit:cover;">
                    @endif
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3" style="color:#1B4332;">{{ $data['event_judul'] }}</h5>
                        <div class="d-flex align-items-center gap-2 mb-2 text-muted small">
                            <i class="ti ti-calendar"></i>
                            <span>{{ $data['event_tanggal'] }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 text-muted small">
                            <i class="ti ti-map-pin"></i>
                            <span>{{ $data['event_lokasi'] }}</span>
                        </div>
                    </div>
                </div>

                {{-- Ringkasan Data Pendaftar --}}
                <div class="card border-0 shadow-sm mb-4" style="border-radius:16px;">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3" style="color:#1B4332;">
                            <i class="ti ti-user-check me-2"></i>Data Pendaftar
                        </h6>

                        <div class="row g-3">
                            <div class="col-6">
                                <div class="text-muted small mb-1">Nama Lengkap</div>
                                <div class="fw-semibold">{{ $data['nama'] }}</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted small mb-1">Usia</div>
                                <div class="fw-semibold">{{ $data['usia'] }} tahun</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted small mb-1">Email</div>
                                <div class="fw-semibold">{{ $data['email'] }}</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted small mb-1">No. HP/WhatsApp</div>
                                <div class="fw-semibold">{{ $data['no_hp'] }}</div>
                            </div>
                        </div>

                        <hr class="my-3">

                        <div class="d-flex align-items-center justify-content-between">
                            <div class="text-muted small">Nomor Pendaftaran</div>
                            <div class="fw-bold" style="color:#1B4332;">#{{ str_pad($data['id'], 4, '0', STR_PAD_LEFT) }}</div>
                        </div>

                        @if($data['kuota'])
                        <div class="d-flex align-items-center justify-content-between mt-2">
                            <div class="text-muted small">Posisi Pendaftaran</div>
                            <div class="fw-bold" style="color:#1B4332;">
                                {{ $data['terdaftar_ke'] }} / {{ $data['kuota'] }} peserta
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Info penting --}}
                <div class="alert d-flex gap-3 mb-4"
                     style="background:#fff8e1; border:1px solid #ffe082; border-radius:12px; padding:16px;">
                    <i class="ti ti-info-circle text-warning mt-1" style="font-size:20px; flex-shrink:0;"></i>
                    <div style="font-size:14px; color:#7a5700;">
                        <strong>Informasi Penting:</strong><br>
                        Simpan halaman ini atau catat nomor pendaftaran kamu. Panitia akan menghubungi kamu melalui
                        nomor WhatsApp atau email yang telah didaftarkan untuk informasi lebih lanjut mengenai kegiatan.
                    </div>
                </div>

                {{-- Tombol aksi --}}
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('events.show', $data['event_slug']) }}"
                       class="btn btn-outline-success flex-grow-1">
                        <i class="ti ti-arrow-left me-1"></i> Kembali ke Detail Kegiatan
                    </a>
                    <a href="{{ route('events.index') }}"
                       class="btn btn-success flex-grow-1">
                        <i class="ti ti-calendar-event me-1"></i> Lihat Kegiatan Lainnya
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

<style>
* { font-family: 'Plus Jakarta Sans', -apple-system, sans-serif !important; }
body { font-size: 16px; font-weight: 400; }
.btn { font-size: .9rem !important; font-weight: 700 !important; padding: .75rem 1.5rem !important; }
</style>

@endsection
