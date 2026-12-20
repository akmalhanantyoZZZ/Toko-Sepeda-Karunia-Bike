{{-- Nomor halaman katalog. $kartu: selector kartu produk di halaman ini. --}}
<nav id="halaman-katalog" class="mt-10 flex items-center justify-center gap-2" aria-label="Halaman katalog"></nav>

<script>
  const PRODUK_PER_HALAMAN = 6;

  // Kartu yang tidak lolos filter ditandai data-tersaring, sisanya dibagi per halaman.
  function tampilkanHalaman(halaman) {
    const kartu = Array.from(document.querySelectorAll(@json($kartu)));
    const cocok = kartu.filter(item => !item.hasAttribute('data-tersaring'));
    const jumlahHalaman = Math.ceil(cocok.length / PRODUK_PER_HALAMAN);
    const awal = (halaman - 1) * PRODUK_PER_HALAMAN;
    const tampil = cocok.slice(awal, awal + PRODUK_PER_HALAMAN);
    kartu.forEach(item => item.classList.toggle('hidden', !tampil.includes(item)));

    const nav = document.getElementById('halaman-katalog');
    nav.replaceChildren();
    nav.classList.toggle('hidden', jumlahHalaman < 2);
    if (jumlahHalaman < 2) return;

    const tambahTombol = (isi, label, tujuan, aktif = false) => {
      const tombol = document.createElement('button');
      tombol.type = 'button';
      tombol.setAttribute('aria-label', label);
      tombol.className = 'w-10 h-10 rounded-full border font-label text-label-md flex items-center justify-center transition-colors '
        + (aktif
          ? 'border-primary-orange bg-primary-orange text-surface-card'
          : 'border-border-orange-subtle bg-surface-card text-charcoal hover:border-primary-orange disabled:opacity-50 disabled:pointer-events-none');
      if (aktif) tombol.setAttribute('aria-current', 'page');
      tombol.disabled = tujuan < 1 || tujuan > jumlahHalaman;
      if (typeof isi === 'number') {
        tombol.textContent = isi;
      } else {
        const ikon = document.createElement('span');
        ikon.className = 'material-symbols-outlined text-xl';
        ikon.setAttribute('aria-hidden', 'true');
        ikon.textContent = isi;
        tombol.append(ikon);
      }
      tombol.addEventListener('click', () => {
        tampilkanHalaman(tujuan);
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
      nav.append(tombol);
    };

    tambahTombol('chevron_left', 'Halaman sebelumnya', halaman - 1);
    for (let nomor = 1; nomor <= jumlahHalaman; nomor++) {
      tambahTombol(nomor, 'Halaman ' + nomor, nomor, nomor === halaman);
    }
    tambahTombol('chevron_right', 'Halaman berikutnya', halaman + 1);
  }

  tampilkanHalaman(1);
</script>
