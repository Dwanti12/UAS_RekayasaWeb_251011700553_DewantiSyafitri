@props(['status'])
@php
    $map = [
        'open' => ['Open', 'bg-emerald-100 text-emerald-700'],
        'draft' => ['Draft', 'bg-amber-100 text-amber-700'],
        'closed' => ['Closed', 'bg-rose-100 text-rose-700'],
        'selesai' => ['Selesai', 'bg-slate-100 text-slate-700'],
        'pending' => ['Menunggu', 'bg-amber-100 text-amber-700'],
        'lunas' => ['Lunas', 'bg-emerald-100 text-emerald-700'],
        'batal' => ['Batal', 'bg-rose-100 text-rose-700'],
    ];
    [$label, $warna] = $map[$status] ?? [ucfirst($status), 'bg-slate-100 text-slate-700'];
@endphp
<span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $warna }}">{{ $label }}</span>