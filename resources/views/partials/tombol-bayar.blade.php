{{-- Hanya pemilik transaksi yang bisa membayar, walaupun orang lain tahu kodenya. --}}
@if (auth()->id() === $transaksi->user_id && $transaksi->bisaDibayarOnline())
  <a href="{{ route('pembayaran.show', $transaksi->kode_order ?? $transaksi->kode_sewa) }}" class="{{ $kelas ?? '' }} inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-primary-orange px-6 py-3 font-label text-label-md text-surface-card transition-colors hover:bg-dark-orange">
    <span class="material-symbols-outlined text-base" aria-hidden="true">payments</span>
    Bayar Sekarang
  </a>
@endif
