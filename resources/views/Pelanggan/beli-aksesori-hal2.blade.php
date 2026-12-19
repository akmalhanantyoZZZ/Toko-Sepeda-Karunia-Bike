@extends('layouts.app')

@section('title', 'Beli Aksesori (Halaman 2) — Karunia Bike Purwokerto')

@section('content')
<div class="max-w-7xl w-full mx-auto px-10 py-10">
    <div class="mb-4">
        <a href="{{ url('/aksesori') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border-orange-subtle bg-surface-card hover:bg-soft-orange-bg hover:border-primary-orange text-charcoal font-label text-label-md transition-colors shadow-sm">
            <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
            <span>Kembali</span>
        </a>
    </div>

    <div class="flex items-end justify-between mb-8">
        <div>
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-light-orange-tint text-primary-orange font-label text-label-sm mb-2">
                Perlengkapan Resmi &amp; Bergaransi
            </span>
            <h1 class="font-headline text-headline-lg text-charcoal">Katalog Aksesori Sepeda</h1>
            <p class="font-body text-body-lg text-text-secondary mt-1">Perlengkapan berkendara aman dan nyaman untuk pesepeda Purwokerto</p>
        </div>
        <div class="flex items-center gap-3">
            <label for="sort-acc" class="font-label text-label-md text-text-secondary">Urutkan:</label>
            <select id="sort-acc" class="rounded-md border border-border-orange-subtle bg-surface-card px-4 py-2 font-body text-body-md text-charcoal focus:border-primary-orange focus:ring-primary-orange">
                <option>Terlaris</option>
                <option>Harga Terendah</option>
                <option>Harga Tertinggi</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-12 gap-8 items-start">
        <aside class="col-span-3 bg-surface-card rounded-xl border border-border-orange-subtle p-6 shadow-sm space-y-6">
            <div>
                <h2 class="font-title text-title-md text-charcoal mb-3">Kategori Aksesori</h2>
                <div class="space-y-2.5">
                    <label class="flex items-center gap-2.5 cursor-pointer"><input type="checkbox" class="rounded border-border-orange-subtle text-primary-orange focus:ring-primary-orange"><span class="font-body text-body-md text-charcoal">Helm</span></label>
                    <label class="flex items-center gap-2.5 cursor-pointer"><input type="checkbox" class="rounded border-border-orange-subtle text-primary-orange focus:ring-primary-orange"><span class="font-body text-body-md text-charcoal">Lampu</span></label>
                    <label class="flex items-center gap-2.5 cursor-pointer"><input type="checkbox" class="rounded border-border-orange-subtle text-primary-orange focus:ring-primary-orange"><span class="font-body text-body-md text-charcoal">Gembok</span></label>
                    <label class="flex items-center gap-2.5 cursor-pointer"><input type="checkbox" class="rounded border-border-orange-subtle text-primary-orange focus:ring-primary-orange"><span class="font-body text-body-md text-charcoal">Pompa</span></label>
                    <label class="flex items-center gap-2.5 cursor-pointer"><input type="checkbox" class="rounded border-border-orange-subtle text-primary-orange focus:ring-primary-orange"><span class="font-body text-body-md text-charcoal">Sarung Tangan</span></label>
                    <label class="flex items-center gap-2.5 cursor-pointer"><input type="checkbox" class="rounded border-border-orange-subtle text-primary-orange focus:ring-primary-orange"><span class="font-body text-body-md text-charcoal">Botol Minum</span></label>
                </div>
            </div>

            <div class="pt-5 border-t border-border-orange-subtle">
                <h2 class="font-title text-title-md text-charcoal mb-3">Rentang Harga</h2>
                <div class="grid grid-cols-2 gap-2">
                    <input type="text" placeholder="Min (Rp)" class="w-full rounded-md border border-border-orange-subtle bg-surface-warm px-3 py-2 text-body-md focus:border-primary-orange focus:ring-primary-orange">
                    <input type="text" placeholder="Maks (Rp)" class="w-full rounded-md border border-border-orange-subtle bg-surface-warm px-3 py-2 text-body-md focus:border-primary-orange focus:ring-primary-orange">
                </div>
            </div>

            <button type="button" class="w-full py-2.5 rounded-md bg-light-orange-tint text-primary-orange hover:bg-primary-orange hover:text-surface-card font-label text-label-md transition-colors">Terapkan Filter</button>
        </aside>

        <section class="col-span-9">
            <div class="grid grid-cols-3 gap-6 items-stretch">
                <article class="bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 transition-all shadow-sm flex flex-col">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrBphL7IChF6BDgkHJVLXVkmpHQL-BrEy5lTxZWEntC3UuUxQFetVjVsuPzTYEeqbDY0kStbUSTWne6OZp58DOc4-HxlKSo2fphM1EOJ5NLqVCu8a5HCausv2VXM9HYXaoVJ3Gb9KSuQ29UCfluPr3dZSvpCkHaar7te6JwlSyyt1DrCSMu8q6yXwy5T_BNsmbUaxouxgwC9lELvM-gE4QriI0umePkr8h8rUhz0ocCb4B23vfWAw5D9kQ" alt="Tas Sadel Anti Air 1.5L" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
                    <span class="font-label text-label-sm text-text-secondary">Tas &amp; Rak • Ready Stock</span>
                    <h3 class="font-title text-title-lg text-charcoal mt-1">Tas Sadel Anti Air 1.5L</h3>
                    <p class="font-body text-body-md text-text-secondary mt-1 mb-4">Kapasitas 1.5L dengan ritsleting tahan hujan dan reflektor belakang.</p>
                    <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp 135.000</p>
                    <a href="{{ url('/detail-aksesori') }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-base">shopping_bag</span>
                        <span>Beli Sekarang</span>
                    </a>
                </article>

                <article class="bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 transition-all shadow-sm flex flex-col">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrBVy7JuqqvW_6Nezwaahhn8xiJQg0BhL7-RXM2_We7ZLgV85rFppJlFrEVjTipW2gGvvOEhJwsAZVT9UdfARUzNxGsm6pzD_0T8wNxApwTXJ_-Tf5bTCPVEhUfLBuaHcrebAm470CgAS5AV2D3Qae3LN9wDxpwjW1i1sgqjEPKOT4CKNARQgYKEu0Oo1_gcrWfaRYIeRMZ88Pv9vyeqtbbwcygmvaH1lWJxftj00Y9c0H6qa8vshIE" alt="Bel Sepeda Alloy Klasik" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
                    <span class="font-label text-label-sm text-text-secondary">Aksesori • Ready Stock</span>
                    <h3 class="font-title text-title-lg text-charcoal mt-1">Bel Sepeda Alloy Klasik</h3>
                    <p class="font-body text-body-md text-text-secondary mt-1 mb-4">Suara nyaring 90dB dengan klem stang universal 22.2–31.8mm.</p>
                    <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp 45.000</p>
                    <a href="{{ url('/detail-aksesori') }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-base">shopping_bag</span>
                        <span>Beli Sekarang</span>
                    </a>
                </article>

                <article class="bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 transition-all shadow-sm flex flex-col">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrDCms5Qcte_6VqLwgZF_41ae49cdKAp9auTRxkVG25GlMXfKU0Vys9cmufZM6MMc2p8h-zYFfuquqppczqXpBxjOBwtKanOE31K-RBJrh65BbmQ_RlqwtmwxFgNdwdNyYbfwy0QLAsrhJSoWmgefaHyyB49gAPKnydfOiBV8-anO_cC8tetSJ5OsqNBnCmHAsArzqbAJ7WVupQk_my5ZdcOjf0Voqy_7Y2qyU6b0Xb07MQm9r6AEoz4rQ" alt="Kacamata Sepeda Polarized UV400" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
                    <span class="font-label text-label-sm text-text-secondary">Pelindung • Ready Stock</span>
                    <h3 class="font-title text-title-lg text-charcoal mt-1">Kacamata Sepeda UV400</h3>
                    <p class="font-body text-body-md text-text-secondary mt-1 mb-4">Lensa polarized anti-silau ringan dengan nosepad silikon anti-selip.</p>
                    <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp 195.000</p>
                    <a href="{{ url('/detail-aksesori') }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-base">shopping_bag</span>
                        <span>Beli Sekarang</span>
                    </a>
                </article>

                <article class="bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 transition-all shadow-sm flex flex-col">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrDlmOdKlByhnMDxrz0j4U1TbYPpTKQewDOUgG8J4WJ_KHuoluh5pQ31kmUo8EwuUjrv79t5y-w8A1rlTlJXYCH-lyRDgG12LvJ-X-BZt2lEkmhGHKVwtW12Xtn8xIbPZQb_xyFDLKMUddY6-SriC3M0tx96CIyiKVFRpBZvhK-xzswGI5zszm2iD5INMDmhOnaw5fhsKHntFrx0QEbGyiEn5A00oHSC8MyJa7Cj-4D3cykX-MwFVgGRqEI" alt="Holder HP Stang Aluminium 360" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
                    <span class="font-label text-label-sm text-text-secondary">Aksesori • Ready Stock</span>
                    <h3 class="font-title text-title-lg text-charcoal mt-1">Holder HP Stang Aluminium</h3>
                    <p class="font-body text-body-md text-text-secondary mt-1 mb-4">Kuncian presisi anti-guncang untuk ponsel ukuran 4.7 hingga 6.8 inci.</p>
                    <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp 125.000</p>
                    <a href="{{ url('/detail-aksesori') }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-base">shopping_bag</span>
                        <span>Beli Sekarang</span>
                    </a>
                </article>

                <article class="bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 transition-all shadow-sm flex flex-col">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrDOvThQe5TAjVzJAiTHvdB4ROLbByFNTZAXnFoTpXWeEiU35L503v6Z6lX1eDz-0GDhPaFFdDDPrD0y-FkEt4ghCK2Vo2-q4tg589iBVqjdWNJeld1lClbwItTI_L8W_fEltpHi_lKEReGboYBAzCb7ZWpzmZuDgqyHd0zelVDCEXTXB1lfuGc9PSx-e2bwGkXelXVIQrwPg3z_V_655sjulwIJnBt5W1kmq8bifd51LOF3TUO7ug" alt="Spakbor Sepeda MTB Set" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
                    <span class="font-label text-label-sm text-text-secondary">Pelindung • Ready Stock</span>
                    <h3 class="font-title text-title-lg text-charcoal mt-1">Spakbor Sepeda MTB Set</h3>
                    <p class="font-body text-body-md text-text-secondary mt-1 mb-4">Pelindung lumpur depan dan belakang lentur cocok untuk ban 26–29 inci.</p>
                    <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp 85.000</p>
                    <a href="{{ url('/detail-aksesori') }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-base">shopping_bag</span>
                        <span>Beli Sekarang</span>
                    </a>
                </article>

                <article class="bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 transition-all shadow-sm flex flex-col">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrDfVOLnZLbIh4XUSleWyuVvNT9YQoYNGFg9f9HQvswe2oVE0TAtG2KKPxQykAC0j-LiF5VBqHna0P_oLmEfm-xfI-PvooBJFDSowMPAPDTfmc6G0i-rNR4yhh-bX76ewxV8xNa5sb9DXniga1btTxU0qN-nHvcVe_Hh_cAutpOojri6YG-UZ5RBbLjzOy5r-vCUuDFSoCJMkB1OYbdxn0C0s6WZFqTgJkZ0uOmtWVQOtpPhtfQTmGnzdg" alt="Sadel Gel Empuk Touring" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
                    <span class="font-label text-label-sm text-text-secondary">Komponen • Ready Stock</span>
                    <h3 class="font-title text-title-lg text-charcoal mt-1">Sadel Gel Empuk Touring</h3>
                    <p class="font-body text-body-md text-text-secondary mt-1 mb-4">Bantalan high-density gel dengan saluran ventilasi tengah anti-panas.</p>
                    <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp 175.000</p>
                    <a href="{{ url('/detail-aksesori') }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-base">shopping_bag</span>
                        <span>Beli Sekarang</span>
                    </a>
                </article>
            </div>

            <nav class="mt-10 flex items-center justify-center gap-2" aria-label="Navigasi halaman">
                <a href="{{ url('/aksesori') }}" class="w-10 h-10 rounded-full border border-border-orange-subtle bg-surface-card text-charcoal hover:border-primary-orange font-label text-label-md inline-flex items-center justify-center transition-colors">1</a>
                <a href="{{ url('/aksesori-hal2') }}" aria-current="page" class="w-10 h-10 rounded-full bg-primary-orange text-surface-card font-label text-label-md inline-flex items-center justify-center">2</a>
            </nav>
        </section>
    </div>
</div>
@endsection