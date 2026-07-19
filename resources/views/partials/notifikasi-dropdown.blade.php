<div x-data="notifikasiDropdown()" x-init="init()" style="position:relative;" @click.outside="open=false">
  <div class="topbar-badge" @click="toggle()">
    <i class="ti ti-bell"></i>
    <span class="notif-dot" x-show="count > 0" x-cloak></span>
  </div>

  <div x-show="open" x-cloak
       style="position:absolute; right:0; top:44px; width:320px; background:#fff; border:1px solid var(--border); border-radius:12px; box-shadow:0 10px 30px rgba(15,42,30,.14); z-index:1100; overflow:hidden;">

    <div style="padding:14px 16px; border-bottom:1px solid var(--bg); font-weight:800; font-size:13px; color:var(--ink);">
      Pendaftaran Terbaru
    </div>

    <div style="max-height:340px; overflow-y:auto;">
      <template x-if="terbaru.length === 0">
        <div style="padding:24px; text-align:center; color:var(--text-soft); font-size:12px;">
          Belum ada pendaftaran masuk
        </div>
      </template>

      <template x-for="item in terbaru" :key="item.id">
        <a href="{{ route('admin.pendaftaran.index') }}"
           style="display:block; padding:12px 16px; border-bottom:1px solid var(--bg); text-decoration:none;">
          <div style="font-size:12.5px; font-weight:700; color:var(--ink);" x-text="item.nama"></div>
          <div style="font-size:11.5px; color:var(--text-mid); margin-top:2px;">
            Mendaftar di <strong x-text="item.event"></strong>
          </div>
          <div style="font-size:10.5px; color:var(--text-soft); margin-top:3px;" x-text="item.waktu"></div>
        </a>
      </template>
    </div>

    <a href="{{ route('admin.pendaftaran.index') }}"
       style="display:block; text-align:center; padding:11px; font-size:12px; font-weight:700; color:#1F7A53; text-decoration:none; border-top:1px solid var(--bg);">
      Lihat semua pendaftaran &rarr;
    </a>
  </div>
</div>

<script>
function notifikasiDropdown() {
  return {
    open: false,
    count: 0,
    terbaru: [],
    init() {
      this.fetchData();
    },
    fetchData() {
      fetch('{{ route('admin.notifikasi.cek') }}')
        .then(res => res.json())
        .then(data => {
          this.count = data.count;
          this.terbaru = data.terbaru;
        });
    },
    toggle() {
      this.open = !this.open;
      if (this.open && this.count > 0) {
        fetch('{{ route('admin.notifikasi.tandai') }}', {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
          }
        }).then(() => { this.count = 0; });
      }
    }
  }
}
</script>
