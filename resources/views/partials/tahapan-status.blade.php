{{-- Kotak tahapan di Cek Status. $indeksAktif = urutan tahap yang sedang berjalan, mulai dari 0. --}}
<div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
  @foreach ($tahapan as $index => $tahap)
    @php
      $tahapSelesai = $indeksAktif !== false && $index < $indeksAktif;
      $tahapAktif = $index === $indeksAktif;
      $tahapClass = $tahapAktif
          ? 'border-2 border-primary-orange bg-amber-highlight'
          : ($tahapSelesai
              ? 'border border-border-orange-subtle bg-light-orange-tint'
              : 'border border-outline-subtle bg-surface-warm opacity-70');
      $keteranganClass = $tahapAktif ? 'text-primary-orange' : ($tahapSelesai ? 'text-primary-30' : 'text-text-secondary');
    @endphp
    <div class="flex min-h-20 flex-col gap-1 rounded-lg p-3 {{ $tahapClass }}" @if ($tahapAktif) aria-current="step" @endif>
      <p class="font-label text-label-md text-charcoal">{{ $tahap['title'] }}</p>
      <p class="font-body text-label-sm {{ $keteranganClass }}">{{ $tahap['description'] }}</p>
    </div>
  @endforeach
</div>
