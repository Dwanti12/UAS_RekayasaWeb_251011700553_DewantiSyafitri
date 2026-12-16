<x-app-layout>
    <x-slot name="header">
        <h2 class="flex items-center gap-3 text-xl font-semibold tracking-tight text-slate-800">
            <span class="h-6 w-1.5 rounded-full bg-pink-400"></span>
            Dashboard Event 🌸
        </h2>
    </x-slot>

    <div class="bg-gradient-to-b from-pink-50/60 to-white py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl border border-pink-100 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 bg-gradient-to-r from-pink-50 to-rose-100 px-6 py-4">
                    <div>
                        <h3 class="font-semibold text-slate-800">Event Terbaru</h3>
                        <p class="text-sm text-slate-500">Data diambil langsung dari REST API <code class="text-pink-700">/api/v1/events</code></p>
                    </div>
                    <select id="filter-status" class="rounded-xl border-pink-200 text-sm text-slate-700 focus:border-pink-400 focus:ring-pink-300">
                        <option value="open">Status: Open</option>
                        <option value="closed">Status: Closed</option>
                        <option value="draft">Status: Draft</option>
                        <option value="">Semua status</option>
                    </select>
                </div>
                <div class="p-6">
                    <div id="state-loading" class="flex items-center justify-center gap-3 py-12 text-slate-500">
                        <svg class="h-5 w-5 animate-spin text-pink-500" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                        <span>Memuat event...</span>
                    </div>
                    <div id="state-error" class="hidden rounded-xl border border-rose-200 bg-rose-50 p-6 text-center">
                        <p class="font-medium text-rose-700">Gagal memuat event</p>
                        <p id="error-message" class="mt-1 text-sm text-rose-600"></p>
                        <button id="btn-retry" type="button" class="mt-4 rounded-full border border-pink-200 bg-white px-5 py-2 text-sm font-medium text-pink-700 transition hover:bg-pink-50">Coba Lagi</button>
                    </div>
                    <div id="state-empty" class="hidden py-12 text-center text-slate-400">Belum ada event untuk filter ini 🌷</div>
                    <div id="event-list" class="hidden grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const API = '/api/v1/events';
            const el = (id) => document.getElementById(id);
            const BADGE = { open: ['Open','bg-emerald-100 text-emerald-700'], draft: ['Draft','bg-amber-100 text-amber-700'], closed: ['Closed','bg-rose-100 text-rose-700'], selesai: ['Selesai','bg-slate-100 text-slate-700'] };
            const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
            const rupiah = (n) => Number(n) > 0 ? 'Rp ' + Number(n).toLocaleString('id-ID') : 'Gratis';
            const tanggal = (s) => new Date(String(s).replace(' ', 'T')).toLocaleString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
            function tampil(nama) {
                el('state-loading').classList.toggle('hidden', nama !== 'loading');
                el('state-error').classList.toggle('hidden', nama !== 'error');
                el('state-empty').classList.toggle('hidden', nama !== 'empty');
                el('event-list').classList.toggle('hidden', nama !== 'list');
            }
            function kartu(e) {
                const [label, warna] = BADGE[e.status] || [e.status, 'bg-slate-100 text-slate-700'];
                const kuotaWarna = e.sisa_kuota > 0 ? 'text-slate-500' : 'font-medium text-rose-600';
                return `<div class="flex flex-col overflow-hidden rounded-2xl border border-pink-100 bg-white shadow-sm"><div class="bg-gradient-to-r from-pink-50 to-rose-100 px-5 py-4"><div class="flex items-center justify-between gap-2"><span class="rounded-full bg-violet-100 px-3 py-1 text-xs font-medium text-violet-700">${esc(e.kategori ? e.kategori.nama_kategori : '-')}</span><span class="rounded-full px-3 py-1 text-xs font-medium ${warna}">${esc(label)}</span></div><h4 class="mt-2 font-semibold tracking-tight text-slate-800">${esc(e.nama_event)}</h4></div><div class="flex flex-1 flex-col p-5 text-sm text-slate-600"><p>📅 ${esc(tanggal(e.tanggal_mulai))}</p><p class="mt-1">📍 ${esc(e.lokasi)}</p><div class="mt-4 flex items-center justify-between"><p class="text-lg font-semibold text-pink-700">${esc(rupiah(e.harga_tiket))}</p><span class="text-xs ${kuotaWarna}">Sisa kuota: ${esc(e.sisa_kuota)}</span></div></div></div>`;
            }
            async function muatEvent() {
                tampil('loading');
                const params = new URLSearchParams({ per_page: 6 });
                const status = el('filter-status').value;
                if (status) params.set('status', status);
                try {
                    const res = await fetch(API + '?' + params.toString(), { headers: { 'Accept': 'application/json' } });
                    const json = await res.json();
                    if (!res.ok || !json.success) throw new Error(json.message || 'Server membalas dengan status ' + res.status);
                    if (json.data.length === 0) { tampil('empty'); return; }
                    el('event-list').innerHTML = json.data.map(kartu).join('');
                    tampil('list');
                } catch (err) {
                    let pesan = err.message;
                    if (err instanceof TypeError) pesan = 'Tidak dapat terhubung ke server. Periksa koneksi Anda.';
                    el('error-message').textContent = pesan;
                    tampil('error');
                }
            }
            el('btn-retry').addEventListener('click', muatEvent);
            el('filter-status').addEventListener('change', muatEvent);
            muatEvent();
        })();
    </script>
</x-app-layout>