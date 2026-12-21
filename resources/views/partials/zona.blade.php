@php
    $zona = config('zona.nombre');
    $pais = request()->header(config('zona.cabecera_pais'));
    $icono = match (true) {
        str_contains(strtolower($zona), 'europa') => '🇪🇺',
        str_contains(strtolower($zona), 'vpn') => '🔐',
        str_contains(strtolower($zona), 'estados') || str_contains(strtolower($zona), 'méx') || str_contains(strtolower($zona), 'mex') => '🇺🇸🇲🇽',
        default => '🌐',
    };
@endphp
<div class="zona" style="display:inline-flex;align-items:center;gap:8px;padding:8px 16px;border-radius:999px;background:rgba(34,211,238,.12);border:1px solid rgba(34,211,238,.5);color:#e0f2fe;font-size:14px;margin-bottom:18px">
    <span>{{ $icono }}</span>
    <span>Zona: <b>{{ $zona }}</b></span>
    @if ($pais)
        <span style="color:#94a3b8">· entrando desde {{ $pais }}</span>
    @endif
</div>
