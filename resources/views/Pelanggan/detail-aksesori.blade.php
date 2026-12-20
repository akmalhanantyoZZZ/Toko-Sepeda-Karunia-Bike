@extends('layouts.app')

@section('title', 'Helm Pacific Aero Pro — Karunia Bike Purwokerto')

@section('content')
<div class="max-w-7xl w-full mx-auto px-10 py-10">
    <div class="mb-4">
        <a href="{{ url('/aksesori') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-border-orange-subtle bg-surface-card hover:bg-soft-orange-bg hover:border-primary-orange text-charcoal font-label text-label-md transition-colors shadow-sm">
            <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
            <span>Kembali</span>
        </a>
    </div>

    <nav class="flex items-center gap-2 font-body text-body-md text-text-secondary mb-6">
        <a href="{{ url('/') }}" class="hover:text-light-primary">Beranda</a>
        <span class="material-symbols-outlined text-sm">chevron_right</span>
        <a href="{{ url('/aksesori') }}" class="hover:text-light-primary">Beli Aksesori</a>
        <span class="material-symbols-outlined text-sm">chevron_right</span>
        <span class="text-charcoal font-semibold">Helm Pacific Aero Pro</span>
    </nav>

    <div class="grid grid-cols-12 gap-10 items-start">
        <div class="col-span-6 space-y-4">
            <div class="bg-surface-card rounded-lg border border-outline-subtle overflow-hidden shadow-sm">
                <img src="https://lh3.googleusercontent.com/aida/ALJJyrD3bNKHC4vb25zAzCpyMKzsuI5V3yS6gewEyAaWniCoEEHfowXbdGC0MqwiuA7-sdb2ut-r_fSGzMHQqgD5ITQ0NDFAAD-BkHI3L6QrXKc-XkyEQPKfU_8YJmZ4ptlqX9pyi9PV8wqkPnWaEHpL6YwNDOmscFpkGtQCKh8LepcU6zCmn2CRHjgZ3mwJNrjhN-dgxIjGD2ivEEqsGOUpt0jTEQMsOnBzYhNp8O8AhzRupHjTr-xcN6bO7Vrxtw" alt="Helm Pacific Aero Pro" class="w-full h-[400px] object-cover">
            </div>
        </div>

        <div class="col-span-6 bg-surface-card rounded-lg border border-outline-subtle p-8 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="px-3 py-1 rounded-full bg-light-orange-tint text-primary-30 font-label text-label-sm">Helm • Pacific</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-status-selesai/15 text-charcoal font-label text-label-sm">
                    <span class="w-2 h-2 rounded-full bg-status-selesai"></span>
                    Tersedia (12 pcs)
                </span>
            </div>

            <h1 class="font-headline text-headline-lg text-charcoal mb-2">Helm Pacific Aero Pro</h1>
            <p class="font-headline text-headline-md text-light-primary tabular-nums mb-5">Rp 385.000</p>
            <p class="font-body text-body-lg text-text-secondary mb-6">
                Helm sepeda ringan berventilasi 22 lubang dengan teknologi In-Mold Polycarbonate. Dilengkapi dial adjuster di belakang kepala untuk ukuran M/L (56–61 cm).
            </p>

            <div class="flex items-center gap-4 mb-6">
                <span class="font-label text-label-md text-charcoal">Jumlah:</span>
                <div class="inline-flex items-center rounded-md border border-outline-subtle bg-light-surface">
                    <button type="button" onclick="updateQty(-1)" aria-label="Kurangi jumlah" class="w-10 h-10 flex items-center justify-center text-charcoal hover:text-primary-orange transition-colors"><span class="material-symbols-outlined text-base">remove</span></button>
                    <span id="product-qty" class="w-12 text-center font-label text-label-lg tabular-nums">1</span>
                    <button type="button" onclick="updateQty(1)" aria-label="Tambah jumlah" class="w-10 h-10 flex items-center justify-center text-charcoal hover:text-primary-orange transition-colors"><span class="material-symbols-outlined text-base">add</span></button>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-5">
                <a href="{{ url('/checkout') }}" onclick="saveBuyNow()" class="py-3.5 px-6 rounded-md bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-lg text-center transition-colors">Beli Sekarang</a>
                <button type="button" onclick="addToCart()" class="py-3.5 px-6 rounded-md border border-primary-orange text-light-primary hover:bg-light-orange-tint font-label text-label-lg text-center transition-colors">Tambah ke Keranjang</button>
            </div>

            <a href="https://wa.me/{{ $toko->nomorWaLink() }}" class="inline-flex items-center gap-2 text-charcoal hover:text-primary-orange font-label text-label-md mb-8">
                <span class="material-symbols-outlined text-primary-orange">chat</span>
                <span>Tanya via WhatsApp mengenai ukuran &amp; warna</span>
            </a>

            <div class="border-t border-outline-subtle pt-6">
                <h2 class="font-title text-title-md text-charcoal mb-3">Spesifikasi Aksesori</h2>
                <table class="w-full text-left border-collapse font-body text-body-md">
                    <tbody class="divide-y divide-outline-subtle">
                        <tr><th class="py-2.5 text-text-secondary font-medium w-40">Material</th><td class="py-2.5 text-charcoal">In-Mold PC Shell + EPS Foam</td></tr>
                        <tr><th class="py-2.5 text-text-secondary font-medium">Ukuran</th><td class="py-2.5 text-charcoal">M/L (56 – 61 cm)</td></tr>
                        <tr><th class="py-2.5 text-text-secondary font-medium">Berat</th><td class="py-2.5 text-charcoal">245 gram</td></tr>
                        <tr><th class="py-2.5 text-text-secondary font-medium">Sertifikasi</th><td class="py-2.5 text-charcoal">CE EN 1078</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="cart-toast" class="hidden fixed bottom-6 right-6 z-50 bg-surface-card border border-border-orange-subtle rounded-xl shadow-lg px-5 py-4 flex items-center gap-4">
    <div class="w-10 h-10 rounded-full bg-status-selesai/15 text-status-selesai flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-xl">check_circle</span>
    </div>
    <div>
        <p id="cart-toast-text" class="font-title text-title-md text-charcoal">Helm Pacific Aero Pro ditambahkan ke keranjang</p>
        <p class="font-body text-body-md text-text-secondary">Lanjutkan belanja atau buka keranjang Anda.</p>
    </div>
    <a href="{{ url('/keranjang') }}" class="px-4 py-2 rounded-full bg-primary-orange hover:bg-dark-orange text-surface-card font-label text-label-sm shrink-0 transition-colors">
        Lihat Keranjang
    </a>
</div>

<script>
    const PRODUCT = {
        id: 'helm-pacific-aero',
        category: 'Aksesori • Helm',
        name: 'Helm Pacific Aero Pro',
        price: 385000,
        image: 'https://lh3.googleusercontent.com/aida/ALJJyrD3bNKHC4vb25zAzCpyMKzsuI5V3yS6gewEyAaWniCoEEHfowXbdGC0MqwiuA7-sdb2ut-r_fSGzMHQqgD5ITQ0NDFAAD-BkHI3L6QrXKc-XkyEQPKfU_8YJmZ4ptlqX9pyi9PV8wqkPnWaEHpL6YwNDOmscFpkGtQCKh8LepcU6zCmn2CRHjgZ3mwJNrjhN-dgxIjGD2ivEEqsGOUpt0jTEQMsOnBzYhNp8O8AhzRupHjTr-xcN6bO7Vrxtw'
    };

    const DEFAULT_CART = [
        { id: 'polygon-xtrada-6', category: 'Sepeda MTB • Polygon', name: 'Polygon Xtrada 6 2026', price: 6850000, qty: 1, image: 'https://lh3.googleusercontent.com/aida/ALJJyrCw0Z39wWyWC-mPrgMCbLcNhIDgR2t_JqWWDdyNBtheIcEXUib0wUzsrgJIZf28kbiojnM1o8_R8_8vJZPz54XHlC0N5RDSifR6xTYMHz9tDg_NSZqjwm62H4Uh0lBVjxJ4C_elcshrxe83GAhnIEnDTw_jUD6dzITHXnaTrH6DpITrTgk_tdFi_Vpkxq36jTkLDBwizihM2IydKiivbw-azB1VqCaOcJ8EFvd2n5yuFOZXdzDaJ7B2XQ0' },
        { id: 'helm-pacific-aero', category: 'Aksesori • Helm', name: 'Helm Pacific Aero Pro', price: 385000, qty: 1, image: 'https://lh3.googleusercontent.com/aida/ALJJyrD3bNKHC4vb25zAzCpyMKzsuI5V3yS6gewEyAaWniCoEEHfowXbdGC0MqwiuA7-sdb2ut-r_fSGzMHQqgD5ITQ0NDFAAD-BkHI3L6QrXKc-XkyEQPKfU_8YJmZ4ptlqX9pyi9PV8wqkPnWaEHpL6YwNDOmscFpkGtQCKh8LepcU6zCmn2CRHjgZ3mwJNrjhN-dgxIjGD2ivEEqsGOUpt0jTEQMsOnBzYhNp8O8AhzRupHjTr-xcN6bO7Vrxtw' }
    ];

    let currentQty = 1;
    let toastTimer = null;

    function getCart() {
        try {
            const raw = localStorage.getItem('kb_cart');
            return raw ? JSON.parse(raw) : JSON.parse(JSON.stringify(DEFAULT_CART));
        } catch (e) {
            return JSON.parse(JSON.stringify(DEFAULT_CART));
        }
    }

    function saveCart(cart) {
        localStorage.setItem('kb_cart', JSON.stringify(cart));
        syncCartBadge();
    }

    function syncCartBadge() {
        const badge = document.getElementById('cart-badge');
        if (!badge) return;
        const total = getCart().reduce((sum, item) => sum + item.qty, 0);
        badge.textContent = total;
    }

    function updateQty(delta) {
        currentQty = Math.min(12, Math.max(1, currentQty + delta));
        document.getElementById('product-qty').textContent = currentQty;
    }

    function addToCart() {
        const cart = getCart();
        const existing = cart.find(item => item.id === PRODUCT.id);
        if (existing) {
            existing.qty += currentQty;
        } else {
            cart.push({ ...PRODUCT, qty: currentQty });
        }
        saveCart(cart);

        document.getElementById('cart-toast-text').textContent = currentQty + '× ' + PRODUCT.name + ' ditambahkan ke keranjang';
        const toast = document.getElementById('cart-toast');
        toast.classList.remove('hidden');

        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            toast.classList.add('hidden');
        }, 4500);
    }

    function saveBuyNow() {
        localStorage.setItem('kb_buy_now', JSON.stringify([{ ...PRODUCT, qty: currentQty }]));
    }

    syncCartBadge();
</script>
@endsection