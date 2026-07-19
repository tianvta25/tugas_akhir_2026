@extends('layouts.frontend')

@section('title', 'Evaluasi Kegiatan - ' . $event->judul)

@section('content')

<style>
    * { box-sizing: border-box; }

    .eval-page {
        width: 100%;
        background: #ffffff;
    }

    .eval-container {
        width: calc(100% - 80px);
        max-width: 780px;
        margin: 0 auto;
    }

    .eval-hero {
    padding: 80px 0 34px;
    background: linear-gradient(135deg, #ffffff 0%, #ffffff 62%, #f2faf5 100%);
    }

    .eval-eyebrow {
        display: flex;
        align-items: center;
        gap: 14px;
        margin: 0 0 16px;
        color: #187a47;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 2.2px;
        text-transform: uppercase;
    }

    .eval-eyebrow::before {
        content: "";
        width: 30px;
        height: 2px;
        border-radius: 999px;
        background: #27a65f;
        flex-shrink: 0;
    }

    .eval-title {
        margin: 0;
        color: #082f21;
        font-family: 'Manrope', 'DM Sans', sans-serif;
        font-size: clamp(28px, 3.6vw, 40px);
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: -1px;
    }

    .eval-description {
        max-width: 620px;
        margin: 14px 0 0;
        color: #50685d;
        font-size: 15px;
        line-height: 1.7;
    }

    .eval-description strong {
        color: #187a47;
    }

    /* CONTENT */
    .eval-content {
        padding: 12px 0 80px;
    }

    .eval-alert {
        margin-bottom: 24px;
        padding: 14px 18px;
        border-radius: 14px;
        background: #fdecec;
        border: 1px solid #f3c6c6;
        color: #a02020;
        font-size: 13px;
    }

    .eval-alert ul {
        margin: 0;
        padding-left: 18px;
    }

    /* CARD FORM */
    .eval-form {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .eval-field {
        padding: 22px 24px;
        background: #ffffff;
        border: 1px solid #dbece2;
        border-radius: 20px;
        box-shadow: 0 8px 22px rgba(16, 71, 45, 0.05);
    }

    .eval-label {
        display: block;
        margin: 0 0 14px;
        color: #092f21;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.5;
    }

    .eval-required {
        color: #d64545;
        margin-left: 2px;
    }

    .eval-input,
    .eval-textarea {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #d5e9dc;
        border-radius: 12px;
        background: #f8fcf9;
        color: #092f21;
        font-family: 'DM Sans', sans-serif;
        font-size: 14px;
        outline: none;
        transition: border-color 0.2s ease, background 0.2s ease;
    }

    .eval-input:focus,
    .eval-textarea:focus {
        border-color: #23864d;
        background: #ffffff;
    }

    .eval-textarea {
        resize: vertical;
        min-height: 90px;
        line-height: 1.6;
    }

    /* PILL CHOICES (radio) */
    .eval-choices {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .eval-choice {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 16px;
        border: 1px solid #d5e9dc;
        border-radius: 12px;
        background: #f8fcf9;
        cursor: pointer;
        transition: border-color 0.2s ease, background 0.2s ease;
        font-size: 14px;
        color: #315b49;
    }

    .eval-choice:hover {
        border-color: #23864d;
    }

    .eval-choice input[type="radio"] {
        accent-color: #23864d;
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .eval-choice input[type="radio"]:checked ~ span {
        color: #177443;
        font-weight: 700;
    }

    /* SCALE (1-5) */
    .eval-scale {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        margin-top: 4px;
    }

    .eval-scale-label {
        font-size: 11px;
        color: #7e9187;
        font-weight: 700;
        flex-shrink: 0;
        max-width: 74px;
        line-height: 1.35;
    }

    .eval-scale-label.right {
        text-align: right;
    }

    .eval-scale-options {
        display: flex;
        gap: 8px;
    }

    .eval-scale-opt {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
        cursor: pointer;
    }

    .eval-scale-opt input[type="radio"] {
        accent-color: #23864d;
        width: 18px;
        height: 18px;
    }

    .eval-scale-opt span {
        font-size: 11px;
        color: #7e9187;
        font-weight: 700;
    }

    /* SUBMIT */
    .eval-submit {
        appearance: none;
        border: none;
        cursor: pointer;
        margin-top: 4px;
        padding: 15px 20px;
        border-radius: 14px;
        background: #23864d;
        color: #ffffff;
        font-size: 15px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: transform 0.2s ease, background 0.2s ease;
    }

    .eval-submit:hover {
        background: #176b3b;
        transform: translateY(-2px);
    }

    /* RESPONSIVE */
    @media (max-width: 700px) {
        .eval-container { width: calc(100% - 32px); }

        .eval-scale {
            flex-wrap: wrap;
        }

        .eval-scale-label {
            max-width: 100%;
        }

        .eval-scale-options {
            width: 100%;
            justify-content: space-between;
        }
    }
</style>

<div class="eval-page">

    {{-- HERO --}}
    <section class="eval-hero">
        <div class="eval-container">
            <div class="eval-eyebrow">Evaluasi Kegiatan</div>
            <h1 class="eval-title">Pendapat Kamu Mengenai Kegiatan Ini</h1>
            <p class="eval-description">
                Ayo berikan penilaian atas kegiatan <strong>"{{ $event->judul }}"</strong>
                yang diadakan oleh Zwageri Generation.
            </p>
        </div>
    </section>

    {{-- FORM --}}
    <section class="eval-content">
        <div class="eval-container">

            @if($errors->any())
                <div class="eval-alert">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('evaluasi.store', $event->slug) }}" class="eval-form">
                @csrf

                <div class="eval-field">
                    <label class="eval-label">Nama Lengkap<span class="eval-required">*</span></label>
                    <input type="text" name="nama_lengkap" class="eval-input" value="{{ old('nama_lengkap') }}" required>
                </div>

                <div class="eval-field">
                    <label class="eval-label">Bagaimana penilaian Anda terhadap kegiatan secara keseluruhan?<span class="eval-required">*</span></label>
                    <div class="eval-choices">
                        @foreach(['Sangat Baik', 'Baik', 'Cukup', 'Kurang', 'Sangat Kurang'] as $opsi)
                            <label class="eval-choice">
                                <input type="radio" name="penilaian_keseluruhan" value="{{ $opsi }}" required
                                    {{ old('penilaian_keseluruhan') == $opsi ? 'checked' : '' }}>
                                <span>{{ $opsi }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                @foreach([
                    'rating_materi_mudah_dipahami' => 'Materi yang disampaikan mudah dipahami.',
                    'rating_narasumber_menguasai'  => 'Narasumber menguasai materi dengan baik.',
                    'rating_panitia_pelayanan'     => 'Panitia memberikan pelayanan yang baik.',
                    'rating_manfaat_kegiatan'      => 'Kegiatan ini memberikan manfaat bagi saya.',
                ] as $field => $label)
                    <div class="eval-field">
                        <label class="eval-label">{{ $label }}<span class="eval-required">*</span></label>
                        <div class="eval-scale">
                            <span class="eval-scale-label">Sangat Tidak Setuju</span>
                            <div class="eval-scale-options">
                                @for($i = 1; $i <= 5; $i++)
                                    <label class="eval-scale-opt">
                                        <input type="radio" name="{{ $field }}" value="{{ $i }}" required
                                            {{ old($field) == $i ? 'checked' : '' }}>
                                        <span>{{ $i }}</span>
                                    </label>
                                @endfor
                            </div>
                            <span class="eval-scale-label right">Sangat Setuju</span>
                        </div>
                    </div>
                @endforeach

                <div class="eval-field">
                    <label class="eval-label">Apakah kamu akan mengikuti kegiatan serupa di masa mendatang?<span class="eval-required">*</span></label>
                    <div class="eval-choices">
                        @foreach(['YA', 'Mungkin', 'Tidak'] as $opsi)
                            <label class="eval-choice">
                                <input type="radio" name="ikut_kegiatan_selanjutnya" value="{{ $opsi }}" required
                                    {{ old('ikut_kegiatan_selanjutnya') == $opsi ? 'checked' : '' }}>
                                <span>{{ $opsi }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="eval-field">
                    <label class="eval-label">Apa manfaat yang Anda peroleh dari kegiatan ini?<span class="eval-required">*</span></label>
                    <textarea name="manfaat_diperoleh" class="eval-textarea" required>{{ old('manfaat_diperoleh') }}</textarea>
                </div>

                <div class="eval-field">
                    <label class="eval-label">Saran atau masukan untuk kegiatan selanjutnya<span class="eval-required">*</span></label>
                    <textarea name="saran" class="eval-textarea" required>{{ old('saran') }}</textarea>
                </div>

                <button type="submit" class="eval-submit">
                    <i class="bi bi-send-fill"></i> Kirim Evaluasi
                </button>

            </form>

        </div>
    </section>

</div>

@endsection
