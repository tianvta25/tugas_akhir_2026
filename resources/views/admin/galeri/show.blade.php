@extends('layouts.admin')

@section('title', 'Detail Galeri')

@section('content')
<style>
    *, *::before, *::after { box-sizing: border-box; }
    .page-wrap { max-width: 860px; margin: 0 auto; }

    .detail-card { background: #fff; border: 1px solid #dceee3; border-radius: 16px; overflow: hidden; }

    .detail-hero { width: 100%; max-height: 380px; object-fit: cover; display: block; background: #e9f5ee; }
    .detail-hero-placeholder { width: 100%; height: 280px; background: #e9f5ee; display: flex; align-items: center; justify-content: center; }
    .detail-hero-placeholder svg { width: 56px; height: 56px; stroke: #95d5b2; fill: none; stroke-width: 1.3; }

    .detail-body { padding: 28px 32px; }

    .badge-row { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; flex-wrap: wrap; }
    .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .badge-kategori { background: #d8f3dc; color: #1B4332; }
    .badge-cover    { background: #A8D5B8; color: #1B4332; }
    .badge-status-pub  { background: #d8f0e4; color: #1B4332; }
    .badge-status-draft { background: #f0f0f0; color: #666; }

    .detail-title { font-size: 22px; font-weight: 700; color: #1B4332; margin: 0 0 6px; }
    .detail-date  { font-size: 13px; color: #52796f; margin-bottom: 20px; }

    hr.divider { border: none; border-top: 1px solid #dceee3; margin: 18px 0; }

    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px; }
    @media(max-width:560px) { .info-grid { grid-template-columns: 1fr; } }
    .info-item { background: #f7fcf9; border-radius: 10px; padding: 12px 14px; }
    .info-item-label { font-size: 10px; font-weight: 600; color: #2D6A4F; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 4px; }
    .info-item-value { font-size: 13px; color: #1B4332; font-weight: 500; }

    .section-sub { font-size: 11px; font-weight: 600; color: #2D6A4F; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 8px; }
    .deskripsi { font-size: 13px; color: #52796f; line-height: 1.75; white-space: pre-wrap; }

    .thumb-wrap { margin-top: 20px; }
    .thumb-img { max-width: 180px; border-radius: 10px; border: 1px solid #dceee3; }

    /* Foto tambahan */
    .foto-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 10px; margin-top: 10px; }
    .foto-grid img { width: 100%; height: 120px; object-fit: cover; border-radius: 10px; border: 1px solid #dceee3; }

    .detail-footer {
        display: flex; justify-content: space-between; align-items: center;
        padding: 16px 32px; background: #f7fcf9;
        border-top: 1px solid #dceee3; flex-wrap: wrap; gap: 10px;
    }
    .meta-text { font-size: 11px; color: #aaa; }
    .actions { display: flex; gap: 8px; align-items: center; }

    .btn-hijau {
        padding: 9px 18px; background: #1B4332; color: #fff;
        border: none; border-radius: 9px; font-size: 13px;
        font-weight: 600; font-family: inherit; cursor: pointer;
        text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
        transition: background .2s;
    }
    .btn-hijau:hover { background: #2D6A4F; color: #fff; }
    .btn-outline {
        padding: 9px 16px; background: transparent;
        border: 1.5px solid #dceee3; border-radius: 9px;
        font-size: 13px; font-weight: 500; color: #2D6A4F;
        text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
        cursor: pointer; transition: background .15s;
    }
    .btn-outline:hover { background: #f0f7f0; }
    .btn-red {
        padding: 9px 16px; background: transparent;
        border: 1.5px solid #fca5a5; border-radius: 9px;
        font-size: 13px; font-weight: 500; color: #dc2626;
        cursor: pointer; font-family: inherit;
        display: inline-flex; align-items: center; gap: 6px;
        transition: background .15s;
    }
    .btn-red:hover { background: #fee2e2; }
</style>

<div class="page-wrap">

    {{-- Header row --}}
    <div class="header-row" style="margin-bottom:18px">
        <div class="header-with-back">
            <a href="{{ route('admin.galeri.index') }}" class="back-btn">
                <i class="ti ti-arrow-left"></i>
            </a>
            <div>
                <div class="page-title">Detail Galeri</div>
                <div class="page-subtitle">{{ $galeri->nama_album }}</div>
            </div>
        </div>
        <div class="actions">
            <a href="{{ route('admin.galeri.edit', $galeri) }}" class="btn-hijau">
                <i class="ti ti-edit"></i> Edit
            </a>
            <form method="POST" action="{{ route('admin.galeri.destroy', $galeri) }}"
                  onsubmit="return confirm('Yakin ingin menghapus galeri ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-red">
                    <i class="ti ti-trash"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="detail-card">

        {{-- Foto utama --}}
        @if($galeri->foto)
            <img src="{{ Storage::url($galeri->foto) }}"
                 alt="{{ $galeri->nama_album }}" class="detail-hero">
        @else
            <div class="detail-hero-placeholder">
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21,15 16,10 5,21"/></svg>
            </div>
        @endif

        <div class="detail-body">

            {{-- Badge --}}
            <div class="badge-row">
                <span class="badge badge-kategori">{{ ucfirst($galeri->kategori) }}</span>
                @if($galeri->is_cover)
                    <span class="badge badge-cover">★ Cover Utama</span>
                @endif
                @if(isset($galeri->status))
                    <span class="badge {{ $galeri->status === 'published' ? 'badge-status-pub' : 'badge-status-draft' }}">
                        {{ $galeri->status === 'published' ? '● Published' : '○ Draft' }}
                    </span>
                @endif
            </div>

            <h1 class="detail-title">{{ $galeri->nama_album }}</h1>
            <p class="detail-date">📅 {{ $galeri->tanggal_kegiatan->translatedFormat('d F Y') }}</p>

            <hr class="divider">

            {{-- Info grid --}}
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-item-label">Kategori</div>
                    <div class="info-item-value">{{ ucfirst($galeri->kategori) }}</div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Tanggal Kegiatan</div>
                    <div class="info-item-value">{{ $galeri->tanggal_kegiatan->format('d M Y') }}</div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Status Publikasi</div>
                    <div class="info-item-value">
                        @if(isset($galeri->status))
                            {{ $galeri->status === 'published' ? '✅ Published' : '📝 Draft' }}
                        @else
                            —
                        @endif
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Status Cover</div>
                    <div class="info-item-value">{{ $galeri->is_cover ? '✅ Ya' : '—' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Ditambahkan oleh</div>
                    <div class="info-item-value">{{ $galeri->user?->name ?? '—' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-item-label">Jumlah Foto</div>
                    <div class="info-item-value">{{ $galeri->fotos->count() + 1 }} foto</div>
                </div>
            </div>

            {{-- Deskripsi --}}
            @if($galeri->deskripsi)
                <hr class="divider">
                <p class="section-sub">Deskripsi</p>
                <p class="deskripsi">{{ $galeri->deskripsi }}</p>
            @endif

            {{-- Foto tambahan --}}
            @if($galeri->fotos->count())
                <hr class="divider">
                <p class="section-sub">Foto Tambahan ({{ $galeri->fotos->count() }})</p>
                <div class="foto-grid">
                    @foreach($galeri->fotos->sortBy('urutan') as $foto)
                        <img src="{{ Storage::url($foto->foto) }}" alt="Foto {{ $loop->iteration }}">
                    @endforeach
                </div>
            @endif

            {{-- Thumbnail --}}
            @if($galeri->thumbnail)
                <hr class="divider">
                <p class="section-sub">Thumbnail</p>
                <img src="{{ Storage::url($galeri->thumbnail) }}"
                     alt="Thumbnail {{ $galeri->nama_album }}" class="thumb-img">
            @endif

        </div>

        {{-- Footer --}}
        <div class="detail-footer">
            <div class="meta-text">
                Ditambahkan {{ $galeri->created_at->diffForHumans() }} ·
                Diperbarui {{ $galeri->updated_at->diffForHumans() }}
            </div>
            <a href="{{ route('admin.galeri.index') }}" class="btn-outline">
                <i class="ti ti-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>

    </div>
</div>
@endsection
