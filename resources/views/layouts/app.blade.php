<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('baslik', 'Poliklinik Randevu Sistemi')</title>
    <style>
        :root {
            --ana: #0d9488;
            --ana-koyu: #0f766e;
            --ana-acik: #ccfbf1;
            --lacivert: #0f2942;
            --arka: #f0fdfa;
            --kenar: #d5e8e6;
            --yazi: #1e293b;
            --soluk: #64748b;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", system-ui, Roboto, Arial, sans-serif;
            color: var(--yazi);
            line-height: 1.55;
            min-height: 100vh;
            background:
                radial-gradient(circle at 10% 0%, #ccfbf1 0, transparent 40%),
                radial-gradient(circle at 100% 20%, #dbeafe 0, transparent 35%),
                var(--arka);
        }

        /* ---- Üst menü ---- */
        header.ust {
            background: rgba(255,255,255,.9);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--kenar);
            position: sticky; top: 0; z-index: 10;
        }
        .ust-ic {
            max-width: 1120px; margin: 0 auto; padding: 0 22px; height: 70px;
            display: flex; align-items: center; justify-content: space-between; gap: 18px;
        }
        .marka { display: flex; align-items: center; gap: 12px; text-decoration: none; color: var(--lacivert); }
        .marka .logo {
            width: 42px; height: 42px; border-radius: 14px;
            background: linear-gradient(135deg, #14b8a6, #0d9488);
            display: grid; place-items: center;
            box-shadow: 0 6px 14px rgba(13,148,136,.35);
        }
        .marka .logo svg { width: 24px; height: 24px; stroke: #fff; fill: none; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }
        .marka b { display: block; font-size: 16px; line-height: 1.1; }
        .marka small { color: var(--soluk); font-size: 12px; }

        nav.menu { display: flex; gap: 6px; flex-wrap: wrap; }
        nav.menu a {
            color: var(--soluk); text-decoration: none; font-size: 14px; font-weight: 600;
            padding: 9px 15px; border-radius: 999px; transition: .15s;
        }
        nav.menu a:hover { background: var(--ana-acik); color: var(--ana-koyu); }
        nav.menu a.aktif { background: var(--ana); color: #fff; box-shadow: 0 4px 10px rgba(13,148,136,.3); }

        .kullanici { display: flex; align-items: center; gap: 10px; }
        .avatar {
            width: 38px; height: 38px; border-radius: 50%;
            background: linear-gradient(135deg, #14b8a6, #0ea5e9); color: #fff;
            display: grid; place-items: center; font-weight: 700;
        }
        .kullanici .isim { font-size: 14px; font-weight: 600; line-height: 1.15; }
        .kullanici .rol { display: block; font-size: 11px; color: var(--ana-koyu); font-weight: 700; text-transform: uppercase; letter-spacing: .6px; }
        button.cikis {
            margin: 0 0 0 4px; padding: 8px 14px; font-size: 13px; background: #fff; color: var(--soluk);
            border: 1px solid var(--kenar); box-shadow: none;
        }
        button.cikis:hover { background: #fef2f2; color: #b91c1c; border-color: #fecaca; transform: none; box-shadow: none; }

        /* ---- İçerik ---- */
        main {
            max-width: 520px; margin: 44px auto; padding: 34px;
            background: #fff; border-radius: 22px; border: 1px solid var(--kenar);
            box-shadow: 0 20px 45px rgba(15, 41, 66, .08);
        }
        main.genis { max-width: 1120px; }
        h2 { margin: 0 0 8px; font-size: 26px; color: var(--lacivert); }
        h3 { margin: 28px 0 10px; font-size: 18px; color: var(--lacivert); }
        h4 { margin: 22px 0 8px; font-size: 15px; color: var(--lacivert); }
        a { color: var(--ana-koyu); }
        p { margin: 10px 0; }

        /* ---- Formlar ---- */
        label { display: block; margin: 16px 0 6px; font-weight: 600; font-size: 14px; color: var(--lacivert); }
        input, select, textarea {
            width: 100%; padding: 12px 14px; font-size: 15px; font-family: inherit;
            border: 1.5px solid #cbd5e1; border-radius: 12px; background: #fff; color: var(--yazi);
            transition: .15s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none; border-color: var(--ana); box-shadow: 0 0 0 4px rgba(13,148,136,.15);
        }
        button {
            margin-top: 20px; padding: 12px 24px; font-size: 15px; font-weight: 700; font-family: inherit;
            background: linear-gradient(135deg, #14b8a6, #0d9488); color: #fff; border: 0; border-radius: 12px;
            cursor: pointer; transition: .15s; box-shadow: 0 6px 14px rgba(13,148,136,.3);
        }
        button:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(13,148,136,.35); }

        /* ---- Tablolar ---- */
        table { width: 100%; border-collapse: separate; border-spacing: 0; margin: 14px 0; font-size: 14px;
                border: 1px solid var(--kenar); border-radius: 14px; overflow: hidden; }
        th { background: var(--lacivert); color: #fff; text-align: left; padding: 13px 14px; font-size: 13px; letter-spacing: .3px; }
        td { padding: 12px 14px; border-top: 1px solid var(--kenar); vertical-align: middle; }
        tbody tr:nth-child(even) { background: #f8fffe; }
        tbody tr:hover { background: var(--ana-acik); }

        /* ---- Mesajlar ---- */
        .hata, .basari { padding: 13px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 14px; font-weight: 500; }
        .hata { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .basari { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }

        /* ---- Panel kartları ---- */
        .karsilama {
            background: linear-gradient(135deg, #0d9488, #0ea5e9); color: #fff;
            border-radius: 18px; padding: 26px 28px; margin-bottom: 24px;
            display: flex; align-items: center; justify-content: space-between; gap: 16px;
        }
        .karsilama h2 { color: #fff; margin: 0 0 4px; }
        .karsilama p { margin: 0; opacity: .92; }
        .karsilama .buyuk { font-size: 54px; }
        .kartlar { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 18px; }
        a.kart {
            display: block; text-decoration: none; color: var(--yazi);
            background: #fff; border: 1px solid var(--kenar); border-radius: 18px; padding: 24px;
            transition: .2s;
        }
        a.kart:hover { transform: translateY(-4px); box-shadow: 0 14px 28px rgba(13,148,136,.18); border-color: var(--ana); }
        a.kart .ikon {
            width: 54px; height: 54px; border-radius: 16px; background: var(--ana-acik);
            display: grid; place-items: center; font-size: 28px; margin-bottom: 14px;
        }
        a.kart b { display: block; font-size: 17px; color: var(--lacivert); margin-bottom: 4px; }
        a.kart span { color: var(--soluk); font-size: 13px; }

        footer.alt { text-align: center; color: var(--soluk); font-size: 12px; padding: 6px 0 30px; }

        @media (max-width: 800px) {
            .ust-ic { flex-direction: column; height: auto; padding: 12px 16px; }
            main { margin: 20px 12px; padding: 22px; }
            table { display: block; overflow-x: auto; }
            .karsilama .buyuk { display: none; }
        }
 /* ---- Animasyonlar ---- */
        @keyframes yukari { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: none; } }
        @keyframes nabiz { 0%,100% { transform: scale(1); } 50% { transform: scale(1.08); } }
        main { animation: yukari .5s ease both; }
        .kart { animation: yukari .6s ease both; }
        .kart:nth-child(2) { animation-delay: .1s; }
        .kart:nth-child(3) { animation-delay: .2s; }
        .karsilama .buyuk { animation: nabiz 2.4s ease-in-out infinite; }
        .marka .logo { animation: nabiz 3s ease-in-out infinite; }

        /* ---- Geri butonu ---- */
        a.geri {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 9px 18px; margin-bottom: 18px; border-radius: 999px;
            background: var(--ana-acik); color: var(--ana-koyu); font-weight: 700; font-size: 14px;
            text-decoration: none; transition: .2s;
        }
        a.geri:hover { background: var(--ana); color: #fff; transform: translateX(-4px); box-shadow: 0 6px 14px rgba(13,148,136,.3); }

        /* ---- Butonlar ---- */
        button, a.dugme { position: relative; overflow: hidden; }
        a.dugme {
            display: inline-block; padding: 12px 24px; border-radius: 12px; font-weight: 700; text-decoration: none;
            background: linear-gradient(135deg, #14b8a6, #0d9488); color: #fff; box-shadow: 0 6px 14px rgba(13,148,136,.3); transition: .2s;
        }
        a.dugme:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(13,148,136,.35); color: #fff; }
        button:active, a.dugme:active { transform: scale(.97); }
        button.tehlike { background: linear-gradient(135deg, #f87171, #dc2626); box-shadow: 0 6px 14px rgba(220,38,38,.3); }
        button.kucuk { margin: 2px; padding: 7px 13px; font-size: 13px; border-radius: 10px; }

        /* ---- Durum etiketleri ---- */
        .etiket { display: inline-block; padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; }
        .etiket.beklemede { background: #fef3c7; color: #92400e; }
        .etiket.onaylandi { background: #dbeafe; color: #1e40af; }
        .etiket.tamamlandi { background: #dcfce7; color: #166534; }
        .etiket.iptal { background: #fee2e2; color: #991b1b; }

        /* ---- Doktor kartları ---- */
        .dr-foto { width: 68px; height: 68px; border-radius: 50%; object-fit: cover; flex: none; border: 3px solid #fff; box-shadow: 0 4px 12px rgba(13,148,136,.3); }
        .dr-foto.svg { display: block; }
        .dr-liste { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 14px; margin: 12px 0; }
        .dr-kart input { position: absolute; opacity: 0; pointer-events: none; }
        .dr-kart .icerik {
            display: flex; align-items: center; gap: 14px; padding: 16px; cursor: pointer;
            border: 2px solid var(--kenar); border-radius: 18px; background: #fff; transition: .2s;
        }
        .dr-kart .icerik:hover { transform: translateY(-3px); box-shadow: 0 10px 22px rgba(13,148,136,.15); }
        .dr-kart input:checked + .icerik { border-color: var(--ana); background: var(--ana-acik); box-shadow: 0 8px 20px rgba(13,148,136,.25); }
        .dr-kart b { display: block; color: var(--lacivert); }
        .dr-kart small { color: var(--soluk); }
        .dr-kart { margin: 0; font-weight: normal; position: relative; }       
    </style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/tr.js"></script>
</head>

<body>
    <header class="ust">
        <div class="ust-ic">
            <a class="marka" href="{{ route('panel') }}">
                <span class="logo">
                    <svg viewBox="0 0 24 24"><path d="M3 12h4l2-5 4 10 2-5h6"/></svg>
                </span>
                <span><b>Poliklinik</b><small>Randevu ve Takip Sistemi</small></span>
            </a>

            @auth
                <nav class="menu">
                    <a class="{{ request()->routeIs('panel') ? 'aktif' : '' }}" href="{{ route('panel') }}">🏠 Ana Sayfa</a>
                    @if (auth()->user()->rol === 'hasta')
                        <a class="{{ request()->routeIs('hasta.randevu-al', 'hasta.saatler') ? 'aktif' : '' }}" href="{{ route('hasta.randevu-al') }}">📅 Randevu Al</a>
                        <a class="{{ request()->routeIs('hasta.randevular') ? 'aktif' : '' }}" href="{{ route('hasta.randevular') }}">📋 Randevularım</a>
                    @elseif (auth()->user()->rol === 'doktor')
                        <a class="{{ request()->routeIs('doktor.randevular') ? 'aktif' : '' }}" href="{{ route('doktor.randevular') }}">🩺 Randevular</a>
                        <a class="{{ request()->routeIs('doktor.takvim') ? 'aktif' : '' }}" href="{{ route('doktor.takvim') }}">🗓️ Takvim</a>
                    @else
                        <a class="{{ request()->routeIs('admin.uzmanliklar.*') ? 'aktif' : '' }}" href="{{ route('admin.uzmanliklar.index') }}">🏥 Uzmanlıklar</a>
                        <a class="{{ request()->routeIs('admin.doktorlar.*') ? 'aktif' : '' }}" href="{{ route('admin.doktorlar.index') }}">👨‍⚕️ Doktorlar</a>
                    @endif
                </nav>

                <div class="kullanici">
                    <span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->ad_soyad, 0, 1)) }}</span>
                    <span class="isim">{{ auth()->user()->ad_soyad }}
                        <span class="rol">{{ ['hasta' => 'Hasta', 'doktor' => 'Doktor', 'admin' => 'Yönetici'][auth()->user()->rol] }}</span>
                    </span>
                    <form method="POST" action="{{ route('cikis') }}" style="display:inline">
                        @csrf
                        <button type="submit" class="cikis">Çıkış</button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <main class="@yield('sinif')">
        @if ($errors->any())
            <div class="hata">
                @foreach ($errors->all() as $hata)
                    <div>⚠️ {{ $hata }}</div>
                @endforeach
            </div>
        @endif
        @if (session('basari'))
            <div class="basari">✅ {{ session('basari') }}</div>
        @endif
        @yield('icerik')
    </main>

    <footer class="alt">Veritabanı Yönetim Sistemleri Projesi · Tüm veriler sentetiktir</footer>
<script>
        document.querySelectorAll('input.tarih').forEach(function (el) {
            flatpickr(el, {
                locale: 'tr',
                altInput: true,
                altFormat: 'd.m.Y',
                dateFormat: 'Y-m-d',
                minDate: el.dataset.gecmis ? null : 'today',
                disableMobile: true
            });
        });
    </script>
</body>
</html>