<div align="center">
<img src="https://www.ucanbayi.com.tr/ucanbayi.png" alt="Uçanbayi Logo" width="100" style="margin-bottom: 20px;">

# Uçanbayi Discord Portal & Panel

Veritabanı (MySQL) gerektirmeyen, tamamen panel üzerinden yönetilebilen modern Discord web portal scripti. <br> **Uçanbayi Bilişim** tarafından açık kaynak olarak geliştirilmiştir.

[![Discord](https://img.shields.io/discord/1330502381032702074?color=5865F2&label=Discord&logo=discord&logoColor=white)](https://discord.gg/J8eGqqty)
</div>

---

## 📌 Özellikler

- **Veritabanı Gerektirmez:** Tüm ayarlar ve veriler `config.json` üzerinden okunur. Yedeklemesi ve taşıması kolaydır.
- **Gelişmiş Yönetim Paneli:** Kod bilgisine ihtiyaç duymadan site başlığını, açıklamasını, logoları, temayı ve butonları `/panel` üzerinden düzenleyebilirsiniz.
- **Dosya Yükleme Sistemi:** Resimleri (Logo, banner, arkaplan) URL ile eklemek yerine doğrudan kendi sunucunuza yükleyebilirsiniz.
- **Hazır Temalar:** Sistem içerisinde tek tuşla geçiş yapabileceğiniz 8 adet profesyonel renk/arka plan konsepti bulunur.
- **Canlı Discord İstatistiği:** Sitenizde, Discord sunucunuzdaki aktif (online) üye sayısı canlı olarak gösterilir.
- **SEO Uyumlu:** Girdiğiniz verilere göre otomatik şekillenen Meta, Open Graph (Mükemmel Discord link yansıması) ve Twitter Card etiketleri.
- **Kaynak Kodu Koruması:** `index.php` sayfası tarayıcıdan incelendiğinde HTML kodları sıkıştırılmış (minify) olarak görünür ve en üstte Uçanbayi imzası yer alır.

## 🛠️ Kurulum

Sistemi sunucunuza kurmak oldukça basittir:

1. İndirdiğiniz klasördeki tüm dosyaları sitenizin ana dizinine (`public_html` veya `htdocs`) yükleyin.
2. Dosya yüklemelerinin ve canlı üye sayısının çalışabilmesi için şu iki klasöre yazma izni (**CHMOD 777** veya **755**) verin:
   - `cache/`
   - `assets/uploads/`
3. Discord sunucu ayarlarınızdan **Sunucu Widget'ını (Server Widget)** aktifleştirmeyi unutmayın (Aktif üye sayısının çekilebilmesi için gereklidir).
4. Sitenize girip test edebilirsiniz.

## ⚙️ Yönetim Paneli

Site içeriklerini düzenlemek için kontrol paneline giriş yapmalısınız:

- **Panel Adresi:** `siteniz.com/panel/`
- **Varsayılan Şifre:** `admin`

*(Panele girdikten sonra Temel Ayarlar bölmesinden şifrenizi değiştirmeniz tavsiye edilir. Şifrenizi unutursanız, FTP üzerinden `panel/admin.json` dosyasını silmeniz yeterlidir.)*

---

### 💬 Destek ve İletişim

Eğer kuruluma dair bir sorun yaşarsanız veya geliştirici ekibimizle sohbet etmek isterseniz Discord sunucumuza davetlisiniz.

**[Uçanbayi Resmi Discord Sunucusuna Katıl](https://discord.gg/J8eGqqty)**
