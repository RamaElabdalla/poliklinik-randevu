@if (file_exists(public_path('doktorlar/' . $d->id . '.jpg')))
    <img class="dr-foto" src="{{ asset('doktorlar/' . $d->id . '.jpg') }}" alt="{{ $d->kullanici->ad_soyad }}">
@else
    <svg class="dr-foto svg" viewBox="0 0 80 80" xmlns="http://www.w3.org/2000/svg">
        <circle cx="40" cy="40" r="40" fill="#ccfbf1"/>
        <path d="M12 80c2-18 14-26 28-26s26 8 28 26z" fill="#fff"/>
        <path d="M30 56l10 14 10-14" fill="none" stroke="#0d9488" stroke-width="3"/>
        <circle cx="40" cy="32" r="13" fill="#fcd5b5"/>
        <path d="M27 30c0-12 26-12 26 0-5-5-21-5-26 0z" fill="#475569"/>
        <rect x="46" y="60" width="10" height="3" rx="1.5" fill="#ef4444"/>
        <rect x="49.5" y="56.5" width="3" height="10" rx="1.5" fill="#ef4444"/>
    </svg>
@endif