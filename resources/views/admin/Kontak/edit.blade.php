@extends('layouts.admin')

@section('title', 'Edit Kontak')

@section('content')
<div style="max-width:780px; margin:0 auto;">

  <div class="header-row" style="margin-bottom:20px;">
    <div class="header-with-back">
      <a href="{{ route('admin.kontak.index') }}" class="back-btn">
        <i class="ti ti-arrow-left"></i>
      </a>
      <div>
        <div class="page-title">Edit Kontak</div>
        <div class="page-subtitle">Perbarui informasi kontak dan media sosial</div>
      </div>
    </div>
  </div>

  @if($errors->any())
  <div style="background:#faece7;border:1px solid #f5c6cb;border-radius:8px;padding:12px 16px;margin-bottom:16px;font-size:12px;color:#993c1d;">
    <div style="font-weight:600;margin-bottom:6px;"><i class="ti ti-alert-circle"></i> Terdapat kesalahan input:</div>
    <ul style="padding-left:16px;">
      @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
      @endforeach
    </ul>
  </div>
  @endif

  <form action="{{ route('admin.kontak.update') }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card" style="margin-bottom:14px;">
      <div class="card-title"><i class="ti ti-building"></i> Informasi Kontak</div>

      <div class="form-group">
        <label class="form-label">Alamat</label>
        <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $kontak->alamat) }}">
        @error('alamat')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Telepon</label>
          <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $kontak->telepon) }}">
          @error('telepon')<div class="form-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">WhatsApp</label>
          <input type="text" name="whatsapp" class="form-control" value="{{ old('whatsapp', $kontak->whatsapp) }}">
          @error('whatsapp')<div class="form-error">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="{{ old('email', $kontak->email) }}">
          @error('email')<div class="form-error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">Website</label>
          <input type="url" name="website" class="form-control" value="{{ old('website', $kontak->website) }}">
          @error('website')<div class="form-error">{{ $message }}</div>@enderror
        </div>
      </div>
    </div>

    <div class="card" style="margin-bottom:14px;">
      <div class="card-title"><i class="ti ti-share"></i> Media Sosial</div>

      <div class="form-group">
        <label class="form-label">Instagram</label>
        <input type="text" name="instagram" class="form-control" value="{{ old('instagram', $kontak->instagram) }}" placeholder="username tanpa @">
        @error('instagram')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label class="form-label">Facebook</label>
        <input type="text" name="facebook" class="form-control" value="{{ old('facebook', $kontak->facebook) }}">
        @error('facebook')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group">
        <label class="form-label">YouTube</label>
        <input type="text" name="youtube" class="form-control" value="{{ old('youtube', $kontak->youtube) }}">
        @error('youtube')<div class="form-error">{{ $message }}</div>@enderror
      </div>

      <div class="form-group" style="margin-bottom:0;">
        <label class="form-label">Twitter / X</label>
        <input type="text" name="twitter" class="form-control" value="{{ old('twitter', $kontak->twitter) }}" placeholder="username tanpa @">
        @error('twitter')<div class="form-error">{{ $message }}</div>@enderror
      </div>
    </div>

    <div style="display:flex;gap:10px;justify-content:flex-end;">
      <a href="{{ route('admin.kontak.index') }}" class="btn btn-outline">
        <i class="ti ti-x"></i> Batal
      </a>
      <button type="submit" class="btn btn-green">
        <i class="ti ti-device-floppy"></i> Simpan
      </button>
    </div>

  </form>
</div>
@endsection
