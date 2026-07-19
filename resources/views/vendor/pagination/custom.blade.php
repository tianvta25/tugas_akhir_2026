@if ($paginator->hasPages())
<div style="display:flex; align-items:center; justify-content:space-between; padding:14px 16px; flex-wrap:wrap; gap:10px;">

    <div style="font-size:12.5px; color:#8AA098;">
        Showing <strong style="color:#15231C;">{{ $paginator->firstItem() }}</strong>
        to <strong style="color:#15231C;">{{ $paginator->lastItem() }}</strong>
        of <strong style="color:#15231C;">{{ $paginator->total() }}</strong> results
    </div>

    <div style="display:flex; align-items:center; gap:6px;">

        {{-- Tombol Sebelumnya --}}
        @if ($paginator->onFirstPage())
            <span style="width:30px; height:30px; display:flex; align-items:center; justify-content:center; border-radius:8px; border:1px solid #E3EBE6; color:#c5d0cb;">
                <i class="ti ti-chevron-left" style="font-size:14px;"></i>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               style="width:30px; height:30px; display:flex; align-items:center; justify-content:center; border-radius:8px; border:1px solid #E3EBE6; color:#5B6B63; text-decoration:none;">
                <i class="ti ti-chevron-left" style="font-size:14px;"></i>
            </a>
        @endif

        {{-- Nomor Halaman --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span style="padding:0 6px; color:#8AA098; font-size:12.5px;">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span style="min-width:30px; height:30px; padding:0 8px; display:flex; align-items:center; justify-content:center; border-radius:8px; background:#1F7A53; color:#fff; font-weight:700; font-size:12.5px;">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                           style="min-width:30px; height:30px; padding:0 8px; display:flex; align-items:center; justify-content:center; border-radius:8px; border:1px solid #E3EBE6; color:#5B6B63; text-decoration:none; font-weight:600; font-size:12.5px;">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Tombol Selanjutnya --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               style="width:30px; height:30px; display:flex; align-items:center; justify-content:center; border-radius:8px; border:1px solid #E3EBE6; color:#5B6B63; text-decoration:none;">
                <i class="ti ti-chevron-right" style="font-size:14px;"></i>
            </a>
        @else
            <span style="width:30px; height:30px; display:flex; align-items:center; justify-content:center; border-radius:8px; border:1px solid #E3EBE6; color:#c5d0cb;">
                <i class="ti ti-chevron-right" style="font-size:14px;"></i>
            </span>
        @endif

    </div>
</div>
@endif
