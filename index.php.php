<?php
/*
 * İnegöl Mobilya Atölyesi - Levha ve fiyat hesabı
 * Malzeme seçilince m² fiyatı o malzemeye göre belirlenir.
 */

// ---------- Sabitler ----------
const FIRE_ORANI    = 0.10;   // %10 fire payı
const INDIRIM_ORANI = 0.05;   // %5 indirim
const INDIRIM_ESIGI = 10000;  // ara toplam bu tutarı geçerse indirim uygulanır

// ---------- Yardımcı fonksiyonlar ----------
function temiz($metin)
{
    return htmlspecialchars((string) $metin, ENT_QUOTES, 'UTF-8');
}

function tl($sayi)
{
    return number_format($sayi, 2, ',', '.') . ' TL';
}

function metrekare($sayi)
{
    return number_format($sayi, 2, ',', '.') . ' m²';
}

// ---------- Malzemeler ve m² fiyatları (TL) ----------
// Fiyatları kendi fiyat listene göre değiştirebilirsin.
$malzemeler = [
    'mese'  => ['ad' => 'Meşe (masif kereste)',  'm2_fiyat' => 2200],
    'ceviz' => ['ad' => 'Ceviz (masif kereste)', 'm2_fiyat' => 2800],
    'cam'   => ['ad' => 'Çam (masif kereste)',   'm2_fiyat' => 1400],
    'lake'  => ['ad' => 'Lake MDF (parlak)',     'm2_fiyat' => 1100],
    'mdf'   => ['ad' => 'MDF (laminant)',        'm2_fiyat' => 650],
    'sunta' => ['ad' => 'Sunta (laminant)',      'm2_fiyat' => 450],
];

// Sayfa ilk açıldığında ve "Temizle" tıklandığında kullanılacak değerler
$varsayilan = [
    'malzeme'  => 'mese',
    'en'       => '120',
    'boy'      => '200',
    'derinlik' => '60',
    'iscilik'  => '3000',
];

// ---------- Form verisini al ----------
$girdi = $varsayilan;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($varsayilan as $alan => $ilk_deger) {
        if (isset($_POST[$alan])) {
            $girdi[$alan] = trim($_POST[$alan]);
        }
    }
}

if (!array_key_exists($girdi['malzeme'], $malzemeler)) {
    $girdi['malzeme'] = 'mese';
}

// ---------- Hesaplama ----------
// m² fiyatı seçilen malzemeden gelir
$m2_fiyat = (float) $malzemeler[$girdi['malzeme']]['m2_fiyat'];

$en       = (float) $girdi['en'];
$boy      = (float) $girdi['boy'];
$derinlik = (float) $girdi['derinlik'];
$iscilik  = (float) $girdi['iscilik'];

$hata  = '';
$hesap = null;

if ($en <= 0 || $boy <= 0 || $derinlik <= 0) {
    $hata = "En, boy ve derinlik 0'dan büyük olmalı.";
} else {
    // cm'yi metreye çevir
    $en_m       = $en / 100;
    $boy_m      = $boy / 100;
    $derinlik_m = $derinlik / 100;

    // Kutunun tüm yüzeylerinin toplam alanı (m²)
    $levha_alani = 2 * ($en_m * $boy_m + $en_m * $derinlik_m + $boy_m * $derinlik_m);

    $fire_dahil_alan = $levha_alani + $levha_alani * FIRE_ORANI;
    $malzeme_tutari  = $fire_dahil_alan * $m2_fiyat;
    $ara_toplam      = $malzeme_tutari + $iscilik;

    $indirim  = ($ara_toplam > INDIRIM_ESIGI) ? $ara_toplam * INDIRIM_ORANI : 0;
    $odenecek = $ara_toplam - $indirim;

    $hesap = [
        'levha_alani'     => $levha_alani,
        'fire_dahil_alan' => $fire_dahil_alan,
        'malzeme_tutari'  => $malzeme_tutari,
        'iscilik'         => $iscilik,
        'ara_toplam'      => $ara_toplam,
        'indirim'         => $indirim,
        'odenecek'        => $odenecek,
    ];
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İnegöl Mobilya Atölyesi | Levha ve Fiyat Hesabı</title>
    <style>
        :root {
            --lacivert: #0f2440;
            --turuncu: #f5a623;
            --mavi: #1d5bbf;
            --mavi-koyu: #174ea3;
            --metin: #14213d;
            --soluk: #5a6577;
            --zemin: #f0f4fa;
            --cerceve: #c3d5ec;
            --noktali: #a9c2e2;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            color: var(--metin);
            background: var(--zemin);
        }

        /* Üst bant */
        .ust {
            position: relative;
            padding: 16px 24px 14px;
            background: var(--lacivert);
            color: #fff;
        }
        .ust::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -4px;
            width: 168px;
            height: 4px;
            background: var(--turuncu);
        }
        .ust h1 {
            margin: 0;
            font-size: 20px;
        }
        .ust p {
            margin: 4px 0 0;
            font-size: 14px;
            color: #c9d6ea;
        }

        .icerik {
            padding: 8px 16px 32px;
        }
        .slogan {
            margin: 28px 0 18px;
            font-size: 26px;
            font-weight: 700;
        }

        /* İki kart */
        .izgara {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .kart {
            padding: 16px 18px 20px;
            background: #fff;
            border: 2px solid var(--cerceve);
            border-radius: 6px;
        }
        .kart-baslik {
            margin: 0 0 16px;
            font-size: 18px;
        }
        .adim {
            margin-right: 10px;
            color: var(--mavi);
        }

        /* Form */
        .alan {
            margin-bottom: 14px;
        }
        .alan label {
            display: block;
            margin-bottom: 5px;
            font-size: 13px;
            color: var(--soluk);
        }
        .alan input,
        .alan select {
            display: block;
            width: 100%;
            height: 36px;
            padding: 0 10px;
            font: inherit;
            font-size: 15px;
            color: var(--metin);
            background: #fff;
            border: 1px solid var(--cerceve);
            border-radius: 3px;
        }
        .alan input[readonly] {
            background: #f3f6fb;
            color: var(--soluk);
        }
        .alan input:focus-visible,
        .alan select:focus-visible,
        .btn:focus-visible {
            outline: 2px solid var(--mavi);
            outline-offset: 2px;
        }
        .satir {
            display: grid;
            gap: 12px;
        }
        .satir.uc  { grid-template-columns: repeat(3, 1fr); }
        .satir.iki { grid-template-columns: 1fr 1fr; }

        .butonlar {
            display: flex;
            gap: 10px;
            margin-top: 6px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 38px;
            padding: 0 22px;
            font: inherit;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            color: var(--mavi);
            background: #fff;
            border: 2px solid var(--mavi);
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-ana {
            color: #fff;
            background: var(--mavi);
        }
        .btn-ana:hover {
            background: var(--mavi-koyu);
            border-color: var(--mavi-koyu);
        }
        .btn-ikincil:hover {
            background: #eef4fc;
        }

        /* Hesap dökümü */
        .satir-sonuc {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 12px;
            padding: 10px 0;
            font-size: 15px;
            color: var(--soluk);
            border-bottom: 1px dotted var(--noktali);
        }
        .satir-sonuc strong {
            color: var(--metin);
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }
        .ayirici {
            margin: 18px 0 14px;
            border-top: 2px solid var(--metin);
        }
        .toplam {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .toplam span {
            font-size: 16px;
            font-weight: 700;
        }
        .toplam strong {
            font-size: 26px;
            color: var(--mavi);
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .uyari {
            margin: 14px 0 0;
            padding: 10px 12px;
            font-size: 14px;
            color: #8a1c1c;
            background: #fdeeee;
            border: 1px solid #f0b8b4;
            border-radius: 4px;
        }
        .bos {
            font-size: 15px;
            color: var(--soluk);
        }

        /* Küçük ekranlar */
        @media (max-width: 760px) {
            .izgara { grid-template-columns: 1fr; }
            .slogan { font-size: 22px; }
        }
        @media (max-width: 420px) {
            .ust { padding-left: 16px; padding-right: 16px; }
            .satir.uc  { grid-template-columns: 1fr 1fr; }
            .satir.iki { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<header class="ust">
    <h1>İnegöl Mobilya Atölyesi</h1>
    <p>Levha ve fiyat hesabı</p>
</header>

<main class="icerik">
    <h2 class="slogan">Ölçüyü gir, malzemeyi seç, fiyatı gör.</h2>

    <div class="izgara">

        <!-- Sol: sipariş bilgileri -->
        <section class="kart">
            <h3 class="kart-baslik"><span class="adim">1</span>Sipariş bilgileri</h3>

            <form method="POST" action="">
                <div class="alan">
                    <label for="malzeme">Malzeme</label>
                    <select id="malzeme" name="malzeme" onchange="this.form.submit()">
                        <?php foreach ($malzemeler as $kod => $bilgi): ?>
                            <option value="<?= temiz($kod) ?>"<?= $girdi['malzeme'] === $kod ? ' selected' : '' ?>><?= temiz($bilgi['ad']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="satir uc">
                    <div class="alan">
                        <label for="en">En (cm)</label>
                        <input type="number" id="en" name="en" step="any" min="1" value="<?= temiz($girdi['en']) ?>" required>
                    </div>
                    <div class="alan">
                        <label for="boy">Boy (cm)</label>
                        <input type="number" id="boy" name="boy" step="any" min="1" value="<?= temiz($girdi['boy']) ?>" required>
                    </div>
                    <div class="alan">
                        <label for="derinlik">Derinlik (cm)</label>
                        <input type="number" id="derinlik" name="derinlik" step="any" min="1" value="<?= temiz($girdi['derinlik']) ?>" required>
                    </div>
                </div>

                <div class="satir iki">
                    <div class="alan">
                        <label for="m2_fiyat">m² fiyatı (TL)</label>
                        <input type="text" id="m2_fiyat" value="<?= temiz(number_format($m2_fiyat, 0, ',', '.')) ?>" readonly>
                    </div>
                    <div class="alan">
                        <label for="iscilik">İşçilik (TL)</label>
                        <input type="number" id="iscilik" name="iscilik" step="any" min="0" value="<?= temiz($girdi['iscilik']) ?>" required>
                    </div>
                </div>

                <div class="butonlar">
                    <button type="submit" class="btn btn-ana">Hesapla</button>
                    <a href="<?= temiz($_SERVER['PHP_SELF']) ?>" class="btn btn-ikincil">Temizle</a>
                </div>
            </form>

            <?php if ($hata !== ''): ?>
                <p class="uyari"><?= temiz($hata) ?></p>
            <?php endif; ?>
        </section>

        <!-- Sağ: hesap dökümü -->
        <section class="kart">
            <h3 class="kart-baslik"><span class="adim">2</span>Hesap dökümü</h3>

            <?php if ($hesap !== null): ?>
                <div class="satir-sonuc">
                    <span>Levha alanı</span>
                    <strong><?= metrekare($hesap['levha_alani']) ?></strong>
                </div>
                <div class="satir-sonuc">
                    <span>Fire payı dahil alan</span>
                    <strong><?= metrekare($hesap['fire_dahil_alan']) ?></strong>
                </div>
                <div class="satir-sonuc">
                    <span>Malzeme</span>
                    <strong><?= tl($hesap['malzeme_tutari']) ?></strong>
                </div>
                <div class="satir-sonuc">
                    <span>İşçilik</span>
                    <strong><?= tl($hesap['iscilik']) ?></strong>
                </div>
                <div class="satir-sonuc">
                    <span>Ara toplam</span>
                    <strong><?= tl($hesap['ara_toplam']) ?></strong>
                </div>
                <div class="satir-sonuc">
                    <span>İndirim (%<?= (int) round(INDIRIM_ORANI * 100) ?>)</span>
                    <strong><?= $hesap['indirim'] > 0 ? '-' : '' ?><?= tl($hesap['indirim']) ?></strong>
                </div>

                <div class="ayirici"></div>

                <div class="toplam">
                    <span>Ödenecek tutar</span>
                    <strong><?= tl($hesap['odenecek']) ?></strong>
                </div>
            <?php else: ?>
                <p class="bos">Geçerli ölçülerle hesap burada görünecek.</p>
            <?php endif; ?>
        </section>

    </div>
</main>

</body>
</html>
