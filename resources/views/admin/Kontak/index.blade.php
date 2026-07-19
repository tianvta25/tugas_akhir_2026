@extends('layouts.admin')

@section('title', 'Kontak')

@section('content')

@if (session('success'))
    <div class="alert-success"><i class="ti ti-circle-check"></i> {{ session('success') }}</div>
@endif

<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
    <div>
        <div class="section-title">Kontak & Media Sosial</div>
        <p style="font-size:13px;color:#888;margin-top:2px">Informasi kontak dan media sosial YIARI Ketapang</p>
    </div>
    <a href="{{ route('admin.kontak.edit') }}" class="btn btn-green">
        <i class="ti ti-pencil"></i> Edit Kontak
    </a>
</div>

@if ($kontak)

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">

        {{-- Informasi Kontak --}}
        <div class="card">
            <div class="card-title"><i class="ti ti-building"></i>Informasi Kontak</div>

            <div style="display:flex;flex-direction:column;gap:12px">
                <div style="display:flex;align-items:flex-start;gap:10px">
                    <div style="width:32px;height:32px;background:#e8f5ea;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="ti ti-map-pin" style="color:#2d7a3a;font-size:15px"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#aaa;margin-bottom:2px">Alamat</div>
                        <div style="font-size:13px;color:#333">{{ $kontak->alamat ?? '-' }}</div>
                    </div>
                </div>

                <div style="display:flex;align-items:flex-start;gap:10px">
                    <div style="width:32px;height:32px;background:#e8f5ea;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="ti ti-phone" style="color:#2d7a3a;font-size:15px"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#aaa;margin-bottom:2px">Telepon</div>
                        <div style="font-size:13px;color:#333">{{ $kontak->telepon ?? '-' }}</div>
                    </div>
                </div>

                <div style="display:flex;align-items:flex-start;gap:10px">
                    <div style="width:32px;height:32px;background:#e8f5ea;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="ti ti-brand-whatsapp" style="color:#2d7a3a;font-size:15px"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#aaa;margin-bottom:2px">WhatsApp</div>
                        <div style="font-size:13px;color:#333">{{ $kontak->whatsapp ?? '-' }}</div>
                    </div>
                </div>

                <div style="display:flex;align-items:flex-start;gap:10px">
                    <div style="width:32px;height:32px;background:#e8f5ea;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="ti ti-mail" style="color:#2d7a3a;font-size:15px"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#aaa;margin-bottom:2px">Email</div>
                        <div style="font-size:13px;color:#333">{{ $kontak->email ?? '-' }}</div>
                    </div>
                </div>

                <div style="display:flex;align-items:flex-start;gap:10px">
                    <div style="width:32px;height:32px;background:#e8f5ea;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="ti ti-world" style="color:#2d7a3a;font-size:15px"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#aaa;margin-bottom:2px">Website</div>
                        @if ($kontak->website)
                            <a href="{{ $kontak->website }}" target="_blank" style="font-size:13px;color:#2d7a3a">
                                {{ $kontak->website }}
                            </a>
                        @else
                            <div style="font-size:13px;color:#333">-</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Media Sosial --}}
        <div class="card">
            <div class="card-title"><i class="ti ti-share"></i>Media Sosial</div>

            <div style="display:flex;flex-direction:column;gap:12px">
                <div style="display:flex;align-items:center;gap:10px">
                    <div style="width:32px;height:32px;background:#fce8f3;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="ti ti-brand-instagram" style="color:#c13584;font-size:15px"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#aaa;margin-bottom:2px">Instagram</div>
                        <div style="font-size:13px;color:#333">{{ $kontak->instagram ? '@'.$kontak->instagram : '-' }}</div>
                    </div>
                </div>

                <div style="display:flex;align-items:center;gap:10px">
                    <div style="width:32px;height:32px;background:#e7f0fb;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="ti ti-brand-facebook" style="color:#1877f2;font-size:15px"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#aaa;margin-bottom:2px">Facebook</div>
                        <div style="font-size:13px;color:#333">{{ $kontak->facebook ?? '-' }}</div>
                    </div>
                </div>

                <div style="display:flex;align-items:center;gap:10px">
                    <div style="width:32px;height:32px;background:#fee2e2;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="ti ti-brand-youtube" style="color:#ff0000;font-size:15px"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#aaa;margin-bottom:2px">YouTube</div>
                        <div style="font-size:13px;color:#333">{{ $kontak->youtube ?? '-' }}</div>
                    </div>
                </div>

                <div style="display:flex;align-items:center;gap:10px">
                    <div style="width:32px;height:32px;background:#e7f5fb;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="ti ti-brand-twitter" style="color:#1da1f2;font-size:15px"></i>
                    </div>
                    <div>
                        <div style="font-size:11px;color:#aaa;margin-bottom:2px">Twitter / X</div>
                        <div style="font-size:13px;color:#333">{{ $kontak->twitter ? '@'.$kontak->twitter : '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

    </div>

@else
    <div class="card" style="text-align:center;padding:48px 20px">
        <i class="ti ti-phone" style="font-size:48px;color:#d1d5db;display:block;margin-bottom:12px"></i>
        <div style="font-size:15px;font-weight:600;color:#374151;margin-bottom:6px">Informasi kontak belum diisi</div>
        <p style="font-size:13px;color:#9ca3af;margin-bottom:16px">Lengkapi informasi kontak YIARI Ketapang.</p>
        <a href="{{ route('admin.kontak.edit') }}" class="btn-add" style="display:inline-flex">
            <i class="ti ti-plus"></i> Isi Kontak Sekarang
        </a>
    </div>
@endif

@endsection
