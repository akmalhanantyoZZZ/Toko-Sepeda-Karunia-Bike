@extends('layouts.app')

@section('title', 'Beli Aksesori — Karunia Bike Purwokerto')

@section('content')
<div class="max-w-7xl w-full mx-auto px-10 py-10">
    <div class="mb-4">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border-orange-subtle bg-surface-card hover:bg-soft-orange-bg hover:border-primary-orange text-charcoal font-label text-label-md transition-colors shadow-sm">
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
                    <label class="flex items-center gap-2.5 cursor-pointer"><input type="checkbox" checked class="rounded border-border-orange-subtle text-primary-orange focus:ring-primary-orange"><span class="font-body text-body-md text-charcoal">Helm</span></label>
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
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrCbMJp-W7G2yT36XELYMGsk7DJA-o7VC5LXERp4uKS47UxDcZiPMGZkgKMQGoct21rv8eEyAMMDrs8xOCpG1ybkSDHElFJOIcrZMOgWEgWFVk89gKC2eaUpBIFmylHQEs6Kofnxn7xgpkqdzjJ9JBjiktrnlqYbAXTV4BCfNj43zr0c0OIElQW4qETCB8eIeYdT-y4U4LEaA4tmleLAxrkS-CqJ1FZkxqqcd323KPpdyWnRMcCOb6lggWc8zg" alt="Helm Pacific Aero Pro" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
                    <span class="font-label text-label-sm text-text-secondary">Helm • Ready Stock</span>
                    <h3 class="font-title text-title-lg text-charcoal mt-1">Helm Pacific Aero Pro</h3>
                    <p class="font-body text-body-md text-text-secondary mt-1 mb-4">In-mold polycarbonate shell, 22 ventilasi udara, berat 230g.</p>
                    <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp 385.000</p>
                    <a href="{{ url('/detail-aksesori') }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-base">shopping_bag</span>
                        <span>Beli Sekarang</span>
                    </a>
                </article>

                <article class="bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 transition-all shadow-sm flex flex-col">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrAWdi2cIFJFaQHmEzHYMnXG8_do3FI-C3_HgIONIfQWGs5aIWjbObXSBPiEfKM2oFo4Eq6MIu-CDJU6sYewDi-u1j9tzl4RSDVoOc6uTnNtBo7YUNOKa1SLTNUVjzC4VuFUFvqVw9JeRD8RwpxK9L9d-CC6LNXBGTzJo_bgSHcY1Wie_OC0HxtG8Zeu32hFoERx_hDAysakXEd8TkV57shkRW5LQmW9bfpD8ZDig-uVFT3CgG84oAc_" alt="Lampu LED USB" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
                    <span class="font-label text-label-sm text-text-secondary">Lampu • Ready Stock</span>
                    <h3 class="font-title text-title-lg text-charcoal mt-1">Set Lampu LED USB 400lm</h3>
                    <p class="font-body text-body-md text-text-secondary mt-1 mb-4">Tahan air IPX5, baterai isi ulang USB-C tahan hingga 8 jam.</p>
                    <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp 145.000</p>
                    <a href="{{ url('/detail-aksesori') }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-base">shopping_bag</span>
                        <span>Beli Sekarang</span>
                    </a>
                </article>

                <article class="bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 transition-all shadow-sm flex flex-col">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrDP_c6V3GOJTkPOhkOewE-FY43M-tYXReEDQ9El2CNbvEc0t1CB3kH2ACs5cRUkuleCEdV0YaXwG5MSiiI-M_b2CY7lUZfBL_pjBOzBuXcXONDsHIh33BEj-fN0b3-JbQXIt8vbj6QbBL6xvkZ4y7u9o25U0RP8XKUD89CsnFGmHqcL24PtviAGVnbTfLAsKPyuPZ3IUEHzJ_isdrQ6SdbNnKjoftQRPqm4nipWvZaeQQ-25d2g7WKwHA" alt="Gembok U-Lock" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
                    <span class="font-label text-label-sm text-text-secondary">Gembok • Ready Stock</span>
                    <h3 class="font-title text-title-lg text-charcoal mt-1">Gembok U-Lock Heavy Duty</h3>
                    <p class="font-body text-body-md text-text-secondary mt-1 mb-4">Baja keras 14mm anti-potong dengan pelapis silikon anti-gores.</p>
                    <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp 210.000</p>
                    <a href="{{ url('/detail-aksesori') }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-base">shopping_bag</span>
                        <span>Beli Sekarang</span>
                    </a>
                </article>

                <article class="bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 transition-all shadow-sm flex flex-col">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrDpSgoX-A6LpzKfffK6sRIem69DgcGkIk7qwlhmH0oRZ7nrl0A25lXc162lVJkOgFtNp1SqwGyzrtr26MTZNBGAt_cxlmURtGz-EbgDBAHFUd6C4RcuZ60_bKqp2jru_DWOqdsdYmG4ymf7rAcx5mwHIs0W9Zz9bgekElltuHFQv1pTFg92b4rzpfEJ5kvEIvsaspH2P0H13ZnIciFiqJ_BF5tJQfv7vCmduuvpWmzx_C0UVqVOeedQJQ" alt="Pompa Lantai" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
                    <span class="font-label text-label-sm text-text-secondary">Pompa • Ready Stock</span>
                    <h3 class="font-title text-title-lg text-charcoal mt-1">Pompa Lantai Alloy 160 PSI</h3>
                    <p class="font-body text-body-md text-text-secondary mt-1 mb-4">Dual valve Presta &amp; Schrader lengkap dengan pengukur tekanan.</p>
                    <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp 245.000</p>
                    <a href="{{ url('/detail-aksesori') }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-base">shopping_bag</span>
                        <span>Beli Sekarang</span>
                    </a>
                </article>

                <article class="bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 transition-all shadow-sm flex flex-col">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrDBJT7zdq32k0np80qJAP2QZWVday_edUskRTbxxk_urjig4Ho59bxOHJwmYRxY8RUgoo9pMTo64-4w-T_Z8zLDOlQAUkrodJeu7vEVUTMnZPX1HM6PxOvt621HBVe-ka7mX5Xr7zl6WiXL2TZ0KtbnoBXuel7pNPKGeInktj14xFi3FAcRDdIB_D-I5xb34TVFdNZFsIx05OkKaTdnQvQPue3J7ekczAXqmlozBpd6B21cjJIFFR5kUZQ" alt="Sarung Tangan" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
                    <span class="font-label text-label-sm text-text-secondary">Sarung Tangan • Ready Stock</span>
                    <h3 class="font-title text-title-lg text-charcoal mt-1">Sarung Tangan Gel Half-Finger</h3>
                    <p class="font-body text-body-md text-text-secondary mt-1 mb-4">Bantalan gel anti-getar dengan bahan mesh sejuk dan anti-selip.</p>
                    <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp 115.000</p>
                    <a href="{{ url('/detail-aksesori') }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-base">shopping_bag</span>
                        <span>Beli Sekarang</span>
                    </a>
                </article>

                <article class="bg-surface-card rounded-xl border border-border-orange-subtle hover:border-primary-orange p-5 transition-all shadow-sm flex flex-col">
                    <img src="https://lh3.googleusercontent.com/aida/ALJJyrAPa024s3AwUisLHST75_xmnuNsDIMdiFPL7pvKDV_N_UaCWk-zI3Hfs-a6-GtNvpdaV1pjisc-8TStNEp5fvvsXFk8UtfAB4WYauJNHm9T7mv1qYOizw_FxA_oU0uLKAtAsMEF3aFzVq-sA8nQR50VzTrBX21rXP2ZrI3D_SFwy-y9BdHFQkyud3OPC05fNj10ZQ3_uWgx3BVAcLV-tIdhHXF8yD4yxyuBnCL1FKr9zwuA5cTI_Bbiacw" alt="Botol Minum" class="w-full h-48 object-cover rounded-lg bg-surface-warm mb-4">
                    <span class="font-label text-label-sm text-text-secondary">Botol Minum • Ready Stock</span>
                    <h3 class="font-title text-title-lg text-charcoal mt-1">Botol Minum 750ml + Cage</h3>
                    <p class="font-body text-body-md text-text-secondary mt-1 mb-4">BPA-free food grade lengkap dengan bracket dudukan frame alloy.</p>
                    <p class="font-title text-title-lg text-primary-orange tabular-nums mt-auto mb-4">Rp 95.000</p>
                    <a href="{{ url('/detail-aksesori') }}" class="w-full py-3 px-4 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-md inline-flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-base">shopping_bag</span>
                        <span>Beli Sekarang</span>
                    </a>
                </article>
            </div>

            <nav class="mt-10 flex items-center justify-center gap-2" aria-label="Navigasi halaman">
                <a href="{{ url('/aksesori') }}" aria-current="page" class="w-10 h-10 rounded-full bg-primary-orange text-surface-card font-label text-label-md inline-flex items-center justify-center">1</a>
                <a href="{{ url('/aksesori-hal2') }}" class="w-10 h-10 rounded-full border border-border-orange-subtle bg-surface-card text-charcoal hover:border-primary-orange font-label text-label-md inline-flex items-center justify-center transition-colors">2</a>
            </nav>
        </section>
    </div>
</div>
@endsection