<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('baslik', 'Poliklinik Randevu Sistemi')</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f6fb; margin: 0; color: #0b1f33; }
        header { background: #0b1f33; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; }
        header a { color: #5eead4; text-decoration: none; margin-left: 14px; }
        main { max-width: 560px; margin: 32px auto; background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 1px 6px rgba(0,0,0,.08); }
        main.genis { max-width: 900px; }
        label { display: block; margin: 12px 0 4px; font-weight: bold; }
        input, select { width: 100%; padding: 9px; border: 1px solid #c5ccd6; border-radius: 6px; box-sizing: border-box; }
        button { margin-top: 18px; padding: 10px 18px; background: #0f766e; color: #fff; border: 0; border-radius: 6px; cursor: pointer; }
        .hata { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 12px; }
        .basari { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #dde3ea; padding: 8px; text-align: left; }
        th { background: #0b1f33; color: #fff; }
    </style>
</head>
<body>
    <header>
        <strong>Poliklinik Randevu ve Takip Sistemi</strong>
        <nav>
            @auth
                {{ auth()->user()->ad_soyad }} ({{ auth()->user()->rol }})
                <form method="POST" action="{{ route('cikis') }}" style="display:inline">
                    @csrf
                    <button type="submit" style="margin:0 0 0 14px;padding:5px 12px">Cikis</button>
                </form>
            @endauth
        </nav>
    </header>
    <main class="@yield('sinif')">
        @if ($errors->any())
            <div class="hata">
                @foreach ($errors->all() as $hata)
                    <div>{{ $hata }}</div>
                @endforeach
            </div>
        @endif
        @if (session('basari'))
            <div class="basari">{{ session('basari') }}</div>
        @endif
        @yield('icerik')
    </main>
</body>
</html>