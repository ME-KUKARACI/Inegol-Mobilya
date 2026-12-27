# İnegöl Mobilya Atölyesi: Levha ve Fiyat Hesabı

Ölçüleri girip malzemeyi seçerek dolap veya benzeri kutu biçimli bir mobilyanın levha alanını ve fiyatını hesaplayan, tek dosyalık bir PHP uygulaması.

## Özellikler

- Altı farklı malzeme; m² fiyatı seçime göre otomatik gelir
- %10 fire payı
- Ara toplam 10.000 TL’yi geçerse %5 indirim
- Adım adım hesap dökümü
- Mobil uyumlu tasarım

## Gereksinimler

- PHP 7 veya üzeri
- Veritabanı ya da ek kütüphane gerekmez

## Çalıştırma

1. Dosyayı `index.php` adıyla bir klasöre koyun.
2. O klasörde terminal açıp şu komutu çalıştırın:

   ```bash
   php -S localhost:8000
   ```

3. Tarayıcıda `http://localhost:8000` adresini açın.

XAMPP kullanıyorsanız klasörü `htdocs` içine kopyalayıp Apache’yi başlatmanız yeterlidir.

## Kullanım

1. Malzemeyi seçin (form kendiliğinden güncellenir).
2. En, boy ve derinliği santimetre olarak girin.
3. İşçilik ücretini yazın.
4. **Hesapla** düğmesine basın. **Temizle** varsayılan değerlere döndürür.

## Malzeme fiyatları

| Malzeme | m² fiyatı |
|---|---|
| Meşe (masif kereste) | 2.200 TL |
| Ceviz (masif kereste) | 2.800 TL |
| Çam (masif kereste) | 1.400 TL |
| Lake MDF (parlak) | 1.100 TL |
| MDF (laminant) | 650 TL |
| Sunta (laminant) | 450 TL |

Fiyatlar koddaki `$malzemeler` dizisinden, fire ve indirim değerleri ise dosyanın başındaki sabitlerden değiştirilebilir.

## Hesaplama

Ölçüler önce metreye çevrilir.

```
Levha alanı      = 2 × (en × boy + en × derinlik + boy × derinlik)
Fire dahil alan  = Levha alanı × 1,10
Malzeme tutarı   = Fire dahil alan × m² fiyatı
Ara toplam       = Malzeme tutarı + işçilik
İndirim          = Ara toplam > 10.000 ise Ara toplam × 0,05, değilse 0
Ödenecek tutar   = Ara toplam − İndirim
```

## Örnek

Meşe, 120 × 200 × 60 cm, işçilik 3.000 TL:

| Kalem | Değer |
|---|---|
| Levha alanı | 8,64 m² |
| Fire dahil alan | 9,50 m² |
| Malzeme tutarı | 20.908,80 TL |
| Ara toplam | 23.908,80 TL |
| İndirim (%5) | 1.195,44 TL |
| **Ödenecek tutar** | **22.713,36 TL** |
