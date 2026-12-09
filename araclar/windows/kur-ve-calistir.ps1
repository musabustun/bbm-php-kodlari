<#
.SYNOPSIS
    PHP Kodları projesini okuldaki Windows bilgisayarlarda tek tıkla kurar ve çalıştırır.
    Hazırlayan: Musab Üstün — Bulut Bilişim Mimarileri Ödevi

.DESCRIPTION
    BASLAT.bat tarafından çağrılır ve her adımı canlı bir ekranda (TUI) gösterir. Sırayla dener:
      1. XAMPP kuruluysa: projeyi htdocs'a kopyalar, Apache'yi başlatır (ya da çalışanı kullanır).
      2. Apache kullanılamıyorsa: bilgisayardaki uygun bir PHP ile (XAMPP, Laragon, WAMP, PATH,
         daha önce indirilen) PHP'nin dahili web sunucusunu başlatır.
      3. Uygun PHP yoksa: resmi taşınabilir PHP'yi yönetici izni gerektirmeden indirir (SHA256 doğrulamalı).
         İnternet yoksa araclar\windows klasörüne konmuş php-*-Win32-*.zip dosyasını kullanır.
      Gerekirse Microsoft Visual C++ çalışma zamanını kurar (yalnızca bu adım yönetici izni ister).

.PARAMETER Mod
    Otomatik (varsayılan): önce XAMPP, olmazsa dahili sunucu.
    Xampp: yalnızca XAMPP/Apache. Dahili: XAMPP'yi atla, PHP dahili sunucusunu kullan.

.PARAMETER Port
    Dahili sunucu için ilk denenecek port (varsayılan 8000; doluysa sonrakiler denenir).

.PARAMETER TarayiciAcma
    Tarayıcıyı otomatik açma.

.PARAMETER Demo
    Hiçbir şey kurmadan ve değiştirmeden yalnızca ekranın görünümünü gösterir.

.PARAMETER AnimasyonYok
    Açılıştaki M / MUSAB animasyonunu atlar.

.PARAMETER Uygulamalar
    (Kısa adı: -Uygulama) Menüyü atlayıp tek bir uygulama kurar: 3  ya da  k (PDF kataloğu).

.PARAMETER Katalog
    Menüyü atlayıp PDF örnek kataloğunu (87 örnek) kurar.
#>
[CmdletBinding()]
param(
    [ValidateSet('Otomatik', 'Xampp', 'Dahili')]
    [string]$Mod = 'Otomatik',

    [ValidateRange(1024, 65000)]
    [int]$Port = 8000,

    [switch]$TarayiciAcma,

    [switch]$Demo,

    [switch]$AnimasyonYok,

    [Alias('Uygulama')]
    [string]$Uygulamalar = '',

    [switch]$Katalog
)

Set-StrictMode -Version 2.0
$ErrorActionPreference = 'Stop'
$ProgressPreference = 'SilentlyContinue'   # Invoke-WebRequest'in kendi ilerleme çubuğu kapalı; bizimki gösterilir

# ---------------------------------------------------------------- Ayarlar
$HAZIRLAYAN        = 'Musab Üstün'
$PROJE_ADI         = 'bbm-php-kodlari'       # XAMPP htdocs altındaki klasör adı
$ISARET_DOSYASI    = '.bbm-php-kodlari'      # Kopyalanan klasörün bize ait olduğunu gösterir
$SAYFA_ISARETI     = 'content="bbm-php-kodlari"'   # inc/duzen.php içindeki <meta name="generator">
$MIN_PHP_ID        = 70400                   # Proje PHP 7.4+ ile çalışır
$TERCIH_PHP        = @('8.5', '8.4', '8.3', '8.2')  # 8.5 ile test edildi; 8.6 (vs18) yeni VC++ ister
$PHP_LISTE_URL     = 'https://downloads.php.net/~windows/releases/releases.json'
$PHP_URL           = 'https://downloads.php.net/~windows/releases/'
$PHP_ARSIV_URL     = 'https://downloads.php.net/~windows/releases/archives/'
$VC_URL            = 'https://aka.ms/vs/17/release/vc_redist.{0}.exe'
$SUNUCU_BEKLEME_SN = 25
$MIN_BOS_ALAN      = 300MB
$KAYIT_SATIRI      = 8                       # Ekranda gösterilen son ayrıntı satırı sayısı
$VC_MIN_SURUM      = @{ 'vc15' = '14.10'; 'vs16' = '14.20'; 'vs17' = '14.30'; 'vs18' = '14.50' }

$script:ProjeKok = $null
$script:Calisma  = $null
$script:LogYolu  = $null
$script:SunucuSureci = $null

# ================================================================ EKRAN (TUI)
$script:Adimlar    = [ordered]@{}
$script:AktifAdim  = $null
$script:Kayitlar   = @()
$script:SuAnMetni  = ''
$script:Ilerleme   = $null     # @{ Oran = 0..1 (ya da -1: belirsiz); Metin = '...' }
$script:Sonuc      = $null     # @{ Renk; Baslik; Satirlar = @(@('etiket','değer'), ...) }
$script:Istekler   = $null     # Sunucu çalışırken canlı istek satırları
$script:Donen      = 0
$script:OncekiYukseklik = 0
$DONEN_KAREler     = @('|', '/', '-', '\')

$DURUM_GORUNUM = @{
    bekliyor = @('[    ]', 'DarkGray')
    suruyor  = @('[ >> ]', 'Cyan')
    tamam    = @('[ OK ]', 'Green')
    uyari    = @('[ !! ]', 'Yellow')
    atlandi  = @('[ -- ]', 'DarkGray')
    hata     = @('[HATA]', 'Red')
}

function Get-Genislik {
    $w = 80
    try { $w = [Console]::WindowWidth } catch { }
    if ($w -lt 64) { $w = 64 }
    return [Math]::Min($w - 1, 96)
}

function Initialize-Ekran {
    try { [Console]::OutputEncoding = [Text.Encoding]::UTF8 } catch { }
    try { [Console]::CursorVisible = $false } catch { }
    try { $Host.UI.RawUI.WindowTitle = "PHP Kodları — Kurulum · $HAZIRLAYAN" } catch { }
    Clear-Host
}

function Restore-Ekran {
    try { [Console]::CursorVisible = $true } catch { }
}

function Add-Adim([string]$Anahtar, [string]$Ad) {
    $script:Adimlar[$Anahtar] = [pscustomobject]@{ Ad = $Ad; Durum = 'bekliyor'; Not = '' }
}

# Not verilmezse eski not korunur; '' verilirse silinir.
function Set-Adim([string]$Anahtar, [string]$Durum, $Not = $null) {
    $adim = $script:Adimlar[$Anahtar]
    $adim.Durum = $Durum
    if ($null -ne $Not) { $adim.Not = [string]$Not }
    if ($Durum -eq 'suruyor') { $script:AktifAdim = $Anahtar }
    Ciz
}

function Kaydet([string]$Metin, [string]$Renk = 'Gray') {
    $zaman = (Get-Date).ToString('HH:mm:ss')
    foreach ($parca in ($Metin -split "`r?`n")) {
        if (-not $parca.Trim()) { continue }
        $script:Kayitlar = @(@($script:Kayitlar) + [pscustomobject]@{ Zaman = $zaman; Metin = $parca.TrimEnd(); Renk = $Renk } | Select-Object -Last $KAYIT_SATIRI)
        if ($script:LogYolu) { try { Add-Content -LiteralPath $script:LogYolu -Value "$zaman  $parca" -Encoding UTF8 } catch { } }
    }
    Ciz
}

function Adim([string]$Metin)  { $script:SuAnMetni = $Metin; $script:Ilerleme = $null; Kaydet $Metin 'Cyan' }
function Tamam([string]$Metin) { Kaydet $Metin 'Green' }
function Uyari([string]$Metin) { Kaydet $Metin 'Yellow' }
function Bilgi([string]$Metin) { Kaydet $Metin 'Gray' }

function Set-LogYolu([string]$Yol) {
    $script:LogYolu = $Yol
    try {
        Set-Content -LiteralPath $Yol -Encoding UTF8 -Value ("PHP Kodları kurulum kaydı — {0} — {1}" -f (Get-Date), $HAZIRLAYAN)
        foreach ($k in $script:Kayitlar) { Add-Content -LiteralPath $Yol -Value "$($k.Zaman)  $($k.Metin)" -Encoding UTF8 }
    } catch { $script:LogYolu = $null }
}

# ---- Çizim yardımcıları: bir satır = (metin, renk, metin, renk, ...) dizisi
function Satir([object[]]$Parcalar) { $script:Cerceve += , @($Parcalar) }
function Kes([string]$Metin, [int]$Uzunluk) {
    if ($Uzunluk -le 0) { return '' }
    if ($Metin.Length -le $Uzunluk) { return $Metin }
    if ($Uzunluk -le 1) { return $Metin.Substring(0, $Uzunluk) }
    return $Metin.Substring(0, $Uzunluk - 1) + '…'
}

function Satir-Kutu([string]$Metin, [string]$Renk, [int]$Ic) {
    Satir @('  ║ ', 'Cyan', (Kes $Metin ($Ic - 2)).PadRight($Ic - 2), $Renk, ' ║', 'Cyan')
}

function Ciz-Sonuc([int]$W) {
    $s = $script:Sonuc
    $ic = $W - 6
    $baslik = " $($s.Baslik) "
    Satir @('')
    Satir @('  ┌─', $s.Renk, $baslik, 'White', ('─' * [Math]::Max(0, $ic - $baslik.Length - 2)) + '┐', $s.Renk)
    foreach ($sat in $s.Satirlar) {
        $etiket = [string]$sat[0]
        $deger = Kes ([string]$sat[1]) ($ic - 13)
        $renk = 'Gray'
        if ($sat.Count -gt 2) { $renk = $sat[2] }
        Satir @('  │ ', $s.Renk, $etiket.PadRight(10), 'White', $deger.PadRight($ic - 13), $renk, ' │', $s.Renk)
    }
    Satir @('  └' + ('─' * ($ic - 1)) + '┘', $s.Renk)
}

function Ciz {
    $W = Get-Genislik
    $ic = $W - 4
    $script:Cerceve = @()

    Satir @('  ╔' + ('═' * $ic) + '╗', 'Cyan')
    Satir-Kutu 'PHP UYGULAMALARI  ·  Kurulum ve Çalıştırma' 'White' $ic
    Satir-Kutu "Bulut Bilişim Mimarileri Ödevi  ·  Hazırlayan: $HAZIRLAYAN" 'Gray' $ic
    Satir @('  ╚' + ('═' * $ic) + '╝', 'Cyan')
    if ($Demo) { Satir @('  DEMO — hiçbir şey kurulmaz ya da değiştirilmez, yalnızca görünüm gösterilir', 'Magenta') }

    Satir @('')
    Satir @('  ADIMLAR', 'White')
    $no = 1
    foreach ($a in $script:Adimlar.Values) {
        $g = $DURUM_GORUNUM[$a.Durum]
        $adRenk = 'White'
        if ($a.Durum -eq 'bekliyor' -or $a.Durum -eq 'atlandi') { $adRenk = 'DarkGray' }
        $notRenk = 'Gray'
        if ($a.Durum -eq 'uyari') { $notRenk = 'Yellow' } elseif ($a.Durum -eq 'hata') { $notRenk = 'Red' }
        Satir @('  ', 'Gray', $g[0], $g[1], ('  {0}. {1}' -f $no, $a.Ad).PadRight(31), $adRenk, $a.Not, $notRenk)
        $no++
    }

    if ($script:SuAnMetni) {
        $kare = $DONEN_KAREler[$script:Donen % $DONEN_KAREler.Count]
        Satir @('')
        Satir @('  ŞU AN  ', 'White', "$kare ", 'Cyan', $script:SuAnMetni, 'Cyan')
        if ($script:Ilerleme) {
            $uzunluk = 30
            $oran = [double]$script:Ilerleme.Oran
            if ($oran -ge 0) {
                $dolu = [int][Math]::Round($uzunluk * $oran)
                $cubuk = @('█' * $dolu, 'Green', '░' * ($uzunluk - $dolu), 'DarkGray')
            } else {
                $konum = $script:Donen % ($uzunluk - 5)
                $cubuk = @('░' * $konum, 'DarkGray', '█████', 'Green', '░' * ($uzunluk - 5 - $konum), 'DarkGray')
            }
            Satir (@('         ', 'Gray', '[', 'DarkGray') + $cubuk + @('] ', 'DarkGray', $script:Ilerleme.Metin, 'Gray'))
        }
    }

    if ($script:Sonuc) {
        Ciz-Sonuc $W
        if ($script:Sonuc.Renk -eq 'Green') {
            Satir @('')
            Satir @('  ♥  ', 'Magenta', 'Bu kurulumu ', 'Gray', $HAZIRLAYAN, 'Magenta', ' hazırladı. Musab''a teşekkür etmeyi unutma!', 'Gray')
        }
    }

    Satir @('')
    if ($null -ne $script:Istekler) {
        $baslik = '── Canlı istekler '
        Satir @('  ' + $baslik + ('─' * [Math]::Max(0, $W - 2 - $baslik.Length)), 'DarkGray')
        if (@($script:Istekler).Count -eq 0) { Satir @('  Henüz istek yok. Tarayıcıda sayfa açıldıkça burada görünecek.', 'DarkGray') }
        foreach ($i in $script:Istekler) { Satir @('  ' + $i.Zaman + '  ', 'DarkGray', $i.Kod + '  ', $i.Renk, $i.Yol, 'Gray') }
    } else {
        $baslik = '── Ayrıntılar '
        Satir @('  ' + $baslik + ('─' * [Math]::Max(0, $W - 2 - $baslik.Length)), 'DarkGray')
        foreach ($k in $script:Kayitlar) { Satir @('  ' + $k.Zaman + '  ', 'DarkGray', $k.Metin, $k.Renk) }
    }
    if ($script:LogYolu) { Satir @('  Kayıt dosyası: ' + $script:LogYolu, 'DarkGray') }

    Write-Cerceve $W
}

function Write-Cerceve([int]$W) {
    try { [Console]::SetCursorPosition(0, 0) } catch { Clear-Host }
    foreach ($satir in $script:Cerceve) {
        $uzunluk = 0
        for ($i = 0; $i -lt $satir.Count; $i += 2) {
            $metin = Kes ([string]$satir[$i]) ($W - $uzunluk)
            $renk = 'Gray'
            if ($i + 1 -lt $satir.Count -and $satir[$i + 1]) { $renk = $satir[$i + 1] }
            if ($metin) { Write-Host $metin -ForegroundColor $renk -NoNewline }
            $uzunluk += $metin.Length
        }
        Write-Host (' ' * [Math]::Max(0, $W - $uzunluk))
    }
    for ($j = $script:Cerceve.Count; $j -lt $script:OncekiYukseklik; $j++) { Write-Host (' ' * $W) }
    $script:OncekiYukseklik = $script:Cerceve.Count
}

# Dönen göstergeyi canlı tutarak bekler.
function Bekle([double]$Saniye) {
    $bitis = (Get-Date).AddSeconds($Saniye)
    while ((Get-Date) -lt $bitis) { $script:Donen++; Ciz; Start-Sleep -Milliseconds 120 }
}

function Show-Basari([object[]]$Satirlar) {
    $script:SuAnMetni = ''
    $script:Ilerleme = $null
    $script:Sonuc = @{ Renk = 'Green'; Baslik = 'SİTE HAZIR'; Satirlar = $Satirlar }
    Ciz
}

function Show-Hata([string]$Mesaj) {
    if ($script:AktifAdim -and $script:Adimlar[$script:AktifAdim].Durum -eq 'suruyor') {
        $script:Adimlar[$script:AktifAdim].Durum = 'hata'
    }
    $satirlar = @()
    $ilk = $true
    foreach ($parca in ($Mesaj -split "`r?`n")) {
        if (-not $parca.Trim()) { continue }
        $etiket = ''
        if ($ilk) { $etiket = 'Sorun' }
        $satirlar += , @($etiket, $parca.Trim(), 'Red')
        $ilk = $false
    }
    if ($script:LogYolu) { $satirlar += , @('Kayıt', $script:LogYolu) }
    $script:SuAnMetni = ''
    $script:Ilerleme = $null
    $script:Istekler = $null
    $script:Sonuc = @{ Renk = 'Red'; Baslik = 'KURULUM TAMAMLANAMADI'; Satirlar = $satirlar }
    Ciz
}

# ================================================================ AÇILIŞ ANİMASYONU
# 7 satır x 9 sütunluk blok harfler
$HARF_SEKILLERI = @{
    'M' = @('██     ██', '███   ███', '████ ████', '██ ███ ██', '██  █  ██', '██     ██', '██     ██')
    'U' = @('██     ██', '██     ██', '██     ██', '██     ██', '██     ██', ' ██   ██ ', '  █████  ')
    'S' = @(' ███████ ', '██     ██', '██       ', ' ███████ ', '       ██', '██     ██', ' ███████ ')
    'A' = @('   ███   ', '  ██ ██  ', ' ██   ██ ', '██     ██', '█████████', '██     ██', '██     ██')
    'B' = @('████████ ', '██     ██', '██     ██', '████████ ', '██     ██', '██     ██', '████████ ')
}

# Bir harfi (X, Y) konumuna sütun sütun çizer; Gecikme > 0 ise her sütundan sonra bekler.
function Ciz-Harf([string]$Harf, [int]$X, [int]$Y, [string]$Renk, [int]$Gecikme = 0, [switch]$Sil) {
    $sekil = $HARF_SEKILLERI[$Harf]
    for ($c = 0; $c -lt 9; $c++) {
        for ($r = 0; $r -lt 7; $r++) {
            $karakter = [string]$sekil[$r][$c]
            if ($Sil) { $karakter = ' ' } elseif ($karakter -eq ' ') { continue }
            [Console]::SetCursorPosition($X + $c, $Y + $r)
            Write-Host $karakter -ForegroundColor $Renk -NoNewline
        }
        if ($Gecikme -gt 0) { Start-Sleep -Milliseconds $Gecikme }
    }
}

function Show-Acilis {
    if ($AnimasyonYok) { return }
    $w = 0
    try { $w = [Console]::WindowWidth; [Console]::SetCursorPosition(0, 0) } catch { return }   # konsol yoksa atla
    if ($w -lt 60) { return }
    try {
        Clear-Host
        $y = 3
        $kelime = @('M', 'U', 'S', 'A', 'B')
        $toplam = $kelime.Count * 9 + ($kelime.Count - 1) * 2
        $sol = [int](($w - $toplam) / 2)
        $orta = [int](($w - 9) / 2)

        # 1) Ortada büyük M, sütun sütun belirir ve bir kez parlar
        Ciz-Harf 'M' $orta $y 'Magenta' 45
        Start-Sleep -Milliseconds 180
        foreach ($renk in 'White', 'Magenta', 'White', 'Magenta') { Ciz-Harf 'M' $orta $y $renk; Start-Sleep -Milliseconds 90 }
        Start-Sleep -Milliseconds 250

        # 2) M sola, kelimedeki yerine kayar
        $x = $orta
        while ($x -gt $sol) {
            Ciz-Harf 'M' $x $y 'Magenta' -Sil
            $x = [Math]::Max($sol, $x - 2)
            Ciz-Harf 'M' $x $y 'Magenta'
            Start-Sleep -Milliseconds 18
        }

        # 3) U S A B tek tek yazılır
        for ($i = 1; $i -lt $kelime.Count; $i++) {
            Ciz-Harf $kelime[$i] ($sol + $i * 11) $y 'Cyan' 22
            Start-Sleep -Milliseconds 70
        }

        # 4) Alt yazı daktilo gibi
        $alt = "Musab Üstün  ·  PHP Kodları Kurulumu"
        [Console]::SetCursorPosition([int](($w - $alt.Length) / 2), $y + 9)
        foreach ($ch in $alt.ToCharArray()) {
            $renk = 'Gray'
            if ($ch -eq '·') { $renk = 'DarkGray' }
            Write-Host $ch -ForegroundColor $renk -NoNewline
            Start-Sleep -Milliseconds 22
        }

        # 5) Kısa bir yükleme çizgisi
        $cizgi = 30
        $cx = [int](($w - $cizgi) / 2)
        for ($i = 1; $i -le $cizgi; $i++) {
            [Console]::SetCursorPosition($cx, $y + 11)
            Write-Host ('━' * $i) -ForegroundColor 'Magenta' -NoNewline
            Write-Host ('─' * ($cizgi - $i)) -ForegroundColor 'DarkGray' -NoNewline
            Start-Sleep -Milliseconds 25
        }
        Start-Sleep -Milliseconds 450
    } catch {
        # Animasyon hiçbir koşulda kurulumu engellemesin
    }
    Clear-Host
}

# ================================================================ GENEL YARDIMCILAR
function Test-64BitOs {
    return ($env:PROCESSOR_ARCHITECTURE -match '64') -or [bool]$env:PROCESSOR_ARCHITEW6432
}

function Get-Mimari {
    $a = $env:PROCESSOR_ARCHITEW6432
    if (-not $a) { $a = $env:PROCESSOR_ARCHITECTURE }
    switch ($a) {
        'AMD64' { return 'x64' }
        'ARM64' {
            Uyari 'ARM64 işlemci: PHP x64 sürümü emülasyonla çalışacak (Windows 11 gerekir).'
            return 'x64'
        }
        default { return 'x86' }
    }
}

function Test-AsciiYol([string]$Yol) { return -not ($Yol -match '[^\x00-\x7F]') }

function Test-Yazilabilir([string]$Klasor) {
    try {
        if (-not (Test-Path -LiteralPath $Klasor)) { New-Item -ItemType Directory -Path $Klasor -Force | Out-Null }
        $dosya = Join-Path $Klasor ('.yazma-testi-' + (Get-Random))
        Set-Content -LiteralPath $dosya -Value 'x'
        Remove-Item -LiteralPath $dosya -Force
        return $true
    } catch {
        return $false
    }
}

# Yerel bir programı çalıştırır; hata akışı PowerShell 5.1'de istisnaya dönüşmesin diye ayrı yönetilir.
function Invoke-Yerel([string]$Exe, [string[]]$Argumanlar) {
    $onceki = $ErrorActionPreference
    $ErrorActionPreference = 'Continue'
    try {
        $cikti = & $Exe @Argumanlar 2>$null
        return [pscustomobject]@{ Kod = $LASTEXITCODE; Cikti = (@($cikti) -join "`n") }
    } catch {
        return [pscustomobject]@{ Kod = -1; Cikti = $_.Exception.Message }
    } finally {
        $ErrorActionPreference = $onceki
    }
}

# Eksik DLL gibi durumlarda Windows'un "Sistem Hatası" penceresi açıp betiği kilitlemesini önler.
# Alt süreçler bu ayarı devralır. Kısıtlı dil modunda çalışmazsa sessizce geçilir.
function Disable-HataPencereleri {
    try {
        Add-Type -Namespace BbmPhp -Name Hata -MemberDefinition '[DllImport("kernel32.dll")] public static extern uint SetErrorMode(uint uMode);' -ErrorAction Stop
        [void][BbmPhp.Hata]::SetErrorMode(0x0001 -bor 0x0002)
    } catch { }
}

function Enable-Tls12 {
    try {
        [Net.ServicePointManager]::SecurityProtocol = [Net.ServicePointManager]::SecurityProtocol -bor [Net.SecurityProtocolType]::Tls12
    } catch { }
    # Okul proxy'si varsa Windows'un proxy ayarını oturum kimliğiyle kullan.
    # (-ProxyUseDefaultCredentials, -Proxy verilmeden PowerShell 5.1'de hata veriyor.)
    try { $vp = [Net.WebRequest]::DefaultWebProxy; if ($vp) { $vp.Credentials = [Net.CredentialCache]::DefaultNetworkCredentials } } catch { }
}

# ---------------------------------------------------------------- İndirme (ilerleme çubuklu)
function Get-IndirmeBoyutu([string]$Url) {
    try {
        $yanit = Invoke-WebRequest -Uri $Url -Method Head -UseBasicParsing -TimeoutSec 20
        return [long]($yanit.Headers['Content-Length'])
    } catch {
        return [long]0
    }
}

function Set-Ilerleme([long]$Inen, [long]$Toplam, [datetime]$Baslangic) {
    $mb = $Inen / 1MB
    $gecen = ((Get-Date) - $Baslangic).TotalSeconds
    $hiz = 0
    if ($gecen -gt 0) { $hiz = $mb / $gecen }
    if ($Toplam -gt 0) {
        $oran = [Math]::Min(1, $Inen / $Toplam)
        $metin = '{0,3:N0}%   {1:N1} / {2:N1} MB   {3:N1} MB/sn' -f ($oran * 100), $mb, ($Toplam / 1MB), $hiz
    } else {
        $oran = -1
        $metin = '{0:N1} MB   {1:N1} MB/sn' -f $mb, $hiz
    }
    $script:Ilerleme = @{ Oran = $oran; Metin = $metin }
    $script:Donen++
    Ciz
}

function Invoke-IndirmeIlerlemeli([string]$Url, [string]$Dosya, [long]$Toplam) {
    if (Test-Path -LiteralPath $Dosya) { Remove-Item -LiteralPath $Dosya -Force }
    $baslangic = Get-Date
    $is = $null
    try {
        $is = Start-Job -ScriptBlock {
            param($u, $d)
            $ProgressPreference = 'SilentlyContinue'
            try { [Net.ServicePointManager]::SecurityProtocol = [Net.ServicePointManager]::SecurityProtocol -bor 3072 } catch { }
            try { $vp = [Net.WebRequest]::DefaultWebProxy; if ($vp) { $vp.Credentials = [Net.CredentialCache]::DefaultNetworkCredentials } } catch { }
            Invoke-WebRequest -Uri $u -OutFile $d -UseBasicParsing -TimeoutSec 600 -ErrorAction Stop
        } -ArgumentList $Url, $Dosya
    } catch {
        # Arka plan işi başlatılamazsa (kısıtlı ortam) ilerleme yüzdesi olmadan indir
        $script:Ilerleme = @{ Oran = -1; Metin = 'indiriliyor...' }
        Ciz
        Invoke-WebRequest -Uri $Url -OutFile $Dosya -UseBasicParsing -TimeoutSec 600
        return
    }
    try {
        while ($is.State -eq 'Running' -or $is.State -eq 'NotStarted') {
            $inen = 0
            if (Test-Path -LiteralPath $Dosya) { try { $inen = (Get-Item -LiteralPath $Dosya).Length } catch { } }
            Set-Ilerleme $inen $Toplam $baslangic
            Start-Sleep -Milliseconds 250
        }
        if ($is.State -ne 'Completed') {
            $neden = 'bilinmeyen hata'
            try { $neden = $is.ChildJobs[0].JobStateInfo.Reason.Message } catch { }
            throw $neden
        }
        $son = (Get-Item -LiteralPath $Dosya).Length
        if ($Toplam -le 0) { $Toplam = $son }
        Set-Ilerleme $son $Toplam $baslangic
    } finally {
        Remove-Job -Job $is -Force -ErrorAction SilentlyContinue
    }
}

function Indir([string]$Url, [string]$Hedef) {
    Bilgi "İndiriliyor: $Url"
    $gecici = "$Hedef.indiriliyor"
    $toplam = Get-IndirmeBoyutu $Url
    for ($deneme = 1; $deneme -le 3; $deneme++) {
        try {
            Invoke-IndirmeIlerlemeli $Url $gecici $toplam
            Move-Item -LiteralPath $gecici -Destination $Hedef -Force
            $script:Ilerleme = $null
            return
        } catch {
            Uyari "Deneme $deneme/3 başarısız: $($_.Exception.Message)"
            Start-Sleep -Seconds (3 * $deneme)
        }
    }
    $script:Ilerleme = $null
    # Son çare: Windows 10/11 ile gelen curl.exe (farklı ağ yığını, proxy'yi kendisi bulur)
    if (Get-Command curl.exe -ErrorAction SilentlyContinue) {
        Uyari 'curl ile deneniyor...'
        if (Test-Path -LiteralPath $gecici) { Remove-Item -LiteralPath $gecici -Force -ErrorAction SilentlyContinue }
        & curl.exe -fsSL --retry 2 --connect-timeout 30 -o $gecici $Url
        if ($LASTEXITCODE -eq 0 -and (Test-Path -LiteralPath $gecici)) {
            Move-Item -LiteralPath $gecici -Destination $Hedef -Force
            return
        }
    }
    if (Test-Path -LiteralPath $gecici) { Remove-Item -LiteralPath $gecici -Force -ErrorAction SilentlyContinue }
    throw "İndirilemedi: $Url`nİnternet bağlantısını ya da okul proxy/güvenlik duvarını kontrol edin.`nİnternet yoksa README'deki 'İnternetsiz kurulum' adımlarına bakın."
}

function Test-BosAlan([string]$Klasor) {
    $surucu = $null
    try { $surucu = Get-PSDrive -Name $Klasor.Substring(0, 1) -ErrorAction Stop } catch { return }
    if ($surucu.Free -and $surucu.Free -lt $MIN_BOS_ALAN) {
        throw ("{0}: sürücüsünde yeterli boş alan yok ({1:N0} MB var, en az {2:N0} MB gerekli)." -f $surucu.Name, ($surucu.Free / 1MB), ($MIN_BOS_ALAN / 1MB))
    }
}

# ---------------------------------------------------------------- Klasörler
function Get-ProjeKoku {
    $kok = (Resolve-Path -LiteralPath (Join-Path $PSScriptRoot '..\..')).ProviderPath.TrimEnd('\')
    foreach ($g in @('index.php', 'assets\stil.css', 'uygulamalar\ortak\ust.php')) {
        if (-not (Test-Path -LiteralPath (Join-Path $kok $g))) {
            if ($kok -match '\\Temp\\|\\Rar\$|\\7z') {
                throw "Proje dosyaları eksik: zip dosyasının İÇİNDEN çalıştırıyorsunuz.`nÖnce zip'e sağ tıklayın -> 'Tümünü ayıkla', sonra çıkan klasördeki BASLAT.bat'a çift tıklayın."
            }
            throw "Proje dosyası bulunamadı: $g`nBASLAT.bat, index.php'nin bulunduğu proje klasörünün içinde olmalı."
        }
    }
    return $kok
}

function Get-CalismaKlasoru {
    $adaylar = @()
    if ($env:LOCALAPPDATA) { $adaylar += (Join-Path $env:LOCALAPPDATA 'bbm-php') }
    if ($env:SystemDrive)  { $adaylar += (Join-Path ($env:SystemDrive + '\') 'bbm-php') }
    if ($env:TEMP)         { $adaylar += (Join-Path $env:TEMP 'bbm-php') }

    # Önce Türkçe karakter içermeyen yolları dene (bazı araçlar ASCII dışı yollarda sorun çıkarır)
    foreach ($k in $adaylar) { if ((Test-AsciiYol $k) -and (Test-Yazilabilir $k)) { return $k } }
    foreach ($k in $adaylar) { if (Test-Yazilabilir $k) { return $k } }
    throw 'Yazılabilir bir çalışma klasörü bulunamadı (LOCALAPPDATA, C:\bbm-php ve TEMP denendi).'
}

# ================================================================ UYGULAMA SEÇİMİ (tek seçim)
$script:SiteKok = $null
$script:Secim = @()
$script:BaslangicYolu = ''   # Tarayıcının açacağı yol (seçilen uygulamanın sayfası)

# uygulamalar\*\bilgi.json dosyalarından menü listesini kurar (+ PDF kataloğu seçeneği)
function Get-UygulamaListesi {
    $liste = @()
    foreach ($dosya in @(Get-ChildItem -Path (Join-Path $script:ProjeKok 'uygulamalar\*\bilgi.json') -ErrorAction SilentlyContinue)) {
        $klasorAdi = Split-Path -Leaf (Split-Path -Parent $dosya.FullName)
        if ($klasorAdi -eq 'ortak') { continue }
        try { $b = Get-Content -LiteralPath $dosya.FullName -Raw -Encoding UTF8 | ConvertFrom-Json } catch { continue }
        $liste += [pscustomobject]@{ No = [int]$b.no; Ad = [string]$b.ad; Aciklama = [string]$b.aciklama; Klasor = $klasorAdi; Katalog = $false }
    }
    $liste = @($liste | Sort-Object No)
    if (Test-Path -LiteralPath (Join-Path $script:ProjeKok 'katalog.php')) {
        $liste += [pscustomobject]@{ No = 0; Ad = 'PDF Örnek Kataloğu'; Aciklama = "php_kodlar.pdf'teki 87 örnek, kod + canlı çıktı"; Klasor = ''; Katalog = $true }
    }
    return $liste
}

function Get-SecimOzeti {
    $u = @($script:Secim)[0]
    if (-not $u) { return '' }
    if ($u.Katalog) { return $u.Ad }
    return ('{0:D2} {1}' -f $u.No, $u.Ad)
}

function Get-BaslangicYolu($Uygulama) {
    if ($Uygulama.Katalog) { return 'katalog.php' }
    return "uygulamalar/$($Uygulama.Klasor)/"
}

# -Uygulama 3 | -Uygulama k | -Katalog
function Find-ParametreSecimi($Liste) {
    $deger = $Uygulamalar.Trim().ToLower()
    if (-not $deger -and $Katalog) { $deger = 'k' }
    if ($deger -match '[,; ]') { throw "Yalnızca bir uygulama seçilebilir.`nÖrnek: BASLAT.bat -Uygulama 3" }
    $secilen = $null
    if (@('k', 'katalog') -contains $deger) {
        $secilen = $Liste | Where-Object { $_.Katalog } | Select-Object -First 1
    } elseif ($deger -match '^\d+$') {
        $secilen = $Liste | Where-Object { -not $_.Katalog -and $_.No -eq [int]$deger } | Select-Object -First 1
    }
    if (-not $secilen) {
        $enBuyuk = ($Liste | Where-Object { -not $_.Katalog } | Measure-Object -Property No -Maximum).Maximum
        throw "Geçersiz seçim: '$Uygulamalar'.`n1-$enBuyuk arasında bir numara ya da k (PDF kataloğu) yazın."
    }
    return $secilen
}

function Test-EtkilesimliKonsol {
    try { return [Environment]::UserInteractive -and -not [Console]::IsInputRedirected } catch { return $false }
}

function Ciz-Menu($Liste, [int]$Imlec, [string]$Mesaj) {
    $W = Get-Genislik
    $ic = $W - 4
    $script:Cerceve = @()
    Satir @('  ╔' + ('═' * $ic) + '╗', 'Cyan')
    Satir-Kutu 'PHP UYGULAMALARI  ·  Kurulum ve Çalıştırma' 'White' $ic
    Satir-Kutu "Bulut Bilişim Mimarileri Ödevi  ·  Hazırlayan: $HAZIRLAYAN" 'Gray' $ic
    Satir @('  ╚' + ('═' * $ic) + '╝', 'Cyan')
    if ($Demo) { Satir @('  DEMO — hiçbir şey kurulmaz ya da değiştirilmez, yalnızca görünüm gösterilir', 'Magenta') }
    Satir @('')
    Satir @('  KURULACAK UYGULAMAYI SEÇİN', 'White')
    Satir @('  ↑ ↓ ', 'Cyan', 'gez   ', 'DarkGray', '1-9, 0 ', 'Cyan', 'numaraya git   ', 'DarkGray', 'K ', 'Cyan', 'katalog   ', 'DarkGray', 'Enter ', 'Cyan', 'kur ve çalıştır', 'DarkGray')
    Satir @('')
    for ($i = 0; $i -lt $Liste.Count; $i++) {
        $u = $Liste[$i]
        if ($u.Katalog) { Satir @('') }
        $secili = $i -eq $Imlec
        $isaret = '   '
        $daire = '( )'
        $daireRenk = 'DarkGray'
        $adRenk = 'Gray'
        if ($secili) { $isaret = ' ► '; $daire = '(•)'; $daireRenk = 'Green'; $adRenk = 'Cyan' }
        $no = '{0:D2}' -f $u.No
        if ($u.Katalog) { $no = ' K' }
        Satir @(' ', 'Gray', $isaret, 'Cyan', $daire, $daireRenk, "  $no  ", 'DarkGray', (Kes $u.Ad 24).PadRight(25), $adRenk, $u.Aciklama, 'DarkGray')
    }
    Satir @('')
    Satir @('  Seçilen: ', 'Gray', $Liste[$Imlec].Ad, 'Green', '   (Enter ile kurulur)', 'DarkGray')
    if ($Mesaj) { Satir @('  ' + $Mesaj, 'Red') }
    Write-Cerceve $W
}

# Ok ya da numarayla gezilir, Enter seçili olanı döndürür
function Read-MenuSecimi($Liste) {
    $imlec = 0
    while ($true) {
        Ciz-Menu $Liste $imlec ''
        $tus = [Console]::ReadKey($true)
        $karakter = [string]$tus.KeyChar
        if ($tus.Key -eq 'UpArrow') {
            $imlec = ($imlec - 1 + $Liste.Count) % $Liste.Count
        } elseif ($tus.Key -eq 'DownArrow') {
            $imlec = ($imlec + 1) % $Liste.Count
        } elseif ($tus.Key -eq 'Home') {
            $imlec = 0
        } elseif ($tus.Key -eq 'End') {
            $imlec = $Liste.Count - 1
        } elseif ($tus.Key -eq 'Enter' -or $tus.Key -eq 'Spacebar') {
            return $Liste[$imlec]
        } elseif ($karakter -match '^[kK]$') {
            for ($i = 0; $i -lt $Liste.Count; $i++) { if ($Liste[$i].Katalog) { $imlec = $i } }
        } elseif ($karakter -match '^\d$') {
            $no = [int]$karakter
            if ($no -eq 0) { $no = 10 }
            for ($i = 0; $i -lt $Liste.Count; $i++) { if (-not $Liste[$i].Katalog -and $Liste[$i].No -eq $no) { $imlec = $i } }
        }
    }
}

function Select-Uygulamalar {
    $liste = @(Get-UygulamaListesi)
    if ($liste.Count -eq 0) { throw 'uygulamalar klasöründe hiç uygulama bulunamadı.' }
    if ($Uygulamalar -or $Katalog) {
        $secilen = Find-ParametreSecimi $liste
    } elseif (Test-EtkilesimliKonsol) {
        $secilen = Read-MenuSecimi $liste
    } else {
        $secilen = $liste[0]
        Bilgi "Etkileşimsiz pencere: $($secilen.Ad) kuruluyor (seçmek için -Uygulama <numara>)."
    }
    $script:BaslangicYolu = Get-BaslangicYolu $secilen
    return $secilen
}
function Copy-Klasor([string]$Kaynak, [string]$Hedef, [switch]$Ayna) {
    if (-not (Test-Path -LiteralPath $Hedef)) { New-Item -ItemType Directory -Path $Hedef -Force | Out-Null }
    $kip = '/E'
    if ($Ayna) { $kip = '/MIR' }   # hedefte kaynakta olmayan dosyaları da siler (yalnızca bize ait klasörlerde)
    $sonuc = Invoke-Yerel 'robocopy.exe' @($Kaynak, $Hedef, $kip, '/R:1', '/W:1', '/NFL', '/NDL', '/NJH', '/NJS', '/NP')
    if ($sonuc.Kod -ge 8 -or $sonuc.Kod -lt 0) {
        # robocopy yoksa ya da başarısızsa PowerShell ile kopyala; ayna kipinde önce eski içeriği temizle
        if ($Ayna) { Get-ChildItem -LiteralPath $Hedef -Force | Remove-Item -Recurse -Force }
        Copy-Item -Path (Join-Path $Kaynak '*') -Destination $Hedef -Recurse -Force
    }
}

# Yalnızca seçilen uygulamalardan oluşan siteyi çalışma klasöründe hazırlar
function Build-Site($Secim) {
    $kok = $script:ProjeKok
    $site = Join-Path $script:Calisma 'site'
    if (Test-Path -LiteralPath $site) {
        try { Remove-Item -LiteralPath $site -Recurse -Force } catch { $site = Join-Path $script:Calisma ('site-' + (Get-Random)) }
    }
    New-Item -ItemType Directory -Path (Join-Path $site 'uygulamalar') -Force | Out-Null
    Copy-Item -LiteralPath (Join-Path $kok 'index.php') -Destination $site
    Copy-Klasor (Join-Path $kok 'assets') (Join-Path $site 'assets')
    Copy-Klasor (Join-Path $kok 'uygulamalar\ortak') (Join-Path $site 'uygulamalar\ortak')
    foreach ($u in $Secim) {
        if ($u.Katalog) {
            foreach ($d in 'katalog.php', 'goster.php') { Copy-Item -LiteralPath (Join-Path $kok $d) -Destination $site }
            Copy-Klasor (Join-Path $kok 'inc') (Join-Path $site 'inc')
            Copy-Klasor (Join-Path $kok 'ornekler') (Join-Path $site 'ornekler')
            Bilgi '+ PDF Örnek Kataloğu'
        } else {
            Copy-Klasor (Join-Path $kok "uygulamalar\$($u.Klasor)") (Join-Path $site "uygulamalar\$($u.Klasor)")
            Bilgi ('+ {0:D2} {1}' -f $u.No, $u.Ad)
        }
    }
    Set-Content -LiteralPath (Join-Path $site $ISARET_DOSYASI) -Value 'Bu klasor BASLAT.bat tarafindan olusturuldu.'
    return $site
}

# ---------------------------------------------------------------- Ağ ve sunucu kontrolleri
function Test-PortDolu([int]$P) {
    if (Get-Command 'Get-NetTCPConnection' -ErrorAction SilentlyContinue) {
        $baglanti = @(Get-NetTCPConnection -State Listen -LocalPort $P -ErrorAction SilentlyContinue)
        return ($baglanti.Count -gt 0)
    }
    # Eski Windows: netstat (durum adları dile göre değiştiği için uzak adrese bakılır)
    $satirlar = (Invoke-Yerel 'netstat.exe' @('-ano', '-p', 'TCP')).Cikti -split "`n"
    foreach ($s in $satirlar) {
        if ($s -match "^\s*TCP\s+\S+:$P\s+(0\.0\.0\.0|\[::\]):0\s") { return $true }
    }
    return $false
}

function Find-BosPort([int]$Baslangic) {
    for ($p = $Baslangic; $p -lt ($Baslangic + 100); $p++) {
        if (-not (Test-PortDolu $p)) { return $p }
        Bilgi "Port $p dolu, sonraki deneniyor"
    }
    throw "$Baslangic-$($Baslangic + 99) aralığında boş port bulunamadı."
}

function Test-SiteHazir([string]$Url) {
    try {
        $yanit = Invoke-WebRequest -Uri $Url -UseBasicParsing -TimeoutSec 5
        return ($yanit.StatusCode -eq 200) -and ($yanit.Content -match [regex]::Escape($SAYFA_ISARETI))
    } catch {
        return $false
    }
}

function Wait-Site([string]$Url, [int]$Saniye, $Surec) {
    $baslangic = Get-Date
    $taban = $script:SuAnMetni
    while (((Get-Date) - $baslangic).TotalSeconds -lt $Saniye) {
        if ($Surec -and $Surec.HasExited) { return $false }
        if (Test-SiteHazir $Url) { $script:SuAnMetni = $taban; return $true }
        $script:SuAnMetni = '{0}  ({1:N0} sn)' -f $taban, ((Get-Date) - $baslangic).TotalSeconds
        Bekle 0.5
    }
    $script:SuAnMetni = $taban
    return $false
}

function Open-Tarayici([string]$Url) {
    if ($TarayiciAcma) { Set-Adim 'tarayici' 'atlandi' '-TarayiciAcma'; return }
    Set-Adim 'tarayici' 'suruyor'
    Adim 'Varsayılan tarayıcı açılıyor'
    try {
        Start-Process $Url
        Set-Adim 'tarayici' 'tamam' 'açıldı'
    } catch {
        try {
            Start-Process 'explorer.exe' $Url
            Set-Adim 'tarayici' 'tamam' 'açıldı'
        } catch {
            Uyari "Tarayıcı açılamadı. Adresi elle açın: $Url"
            Set-Adim 'tarayici' 'uyari' 'elle açın'
        }
    }
}

# ---------------------------------------------------------------- Visual C++ çalışma zamanı
function Get-DllSurumu([string]$Yol) {
    if (-not (Test-Path -LiteralPath $Yol)) { return $null }
    try {
        $v = (Get-Item -LiteralPath $Yol).VersionInfo
        return [version]('{0}.{1}.{2}' -f $v.FileMajorPart, $v.FileMinorPart, $v.FileBuildPart)
    } catch {
        return [version]'0.0'
    }
}

function Get-SistemDllKlasoru([string]$Mimari) {
    if ($Mimari -eq 'x86' -and (Test-64BitOs)) { return Join-Path $env:SystemRoot 'SysWOW64' }
    $sysnative = Join-Path $env:SystemRoot 'Sysnative'   # 32 bit PowerShell'den 64 bit System32'ye erişim
    if (Test-Path -LiteralPath $sysnative) { return $sysnative }
    return Join-Path $env:SystemRoot 'System32'
}

# Yeterliyse bulunan sürümü (metin), değilse $null döndürür.
function Get-VcDurumu([string]$ExeKlasoru, [string]$Mimari, [version]$Min) {
    $gerekli = @('vcruntime140.dll')
    if ($Mimari -eq 'x64') { $gerekli += 'vcruntime140_1.dll' }
    $bulunan = $null
    foreach ($dll in $gerekli) {
        $v = Get-DllSurumu (Join-Path $ExeKlasoru $dll)
        if (-not $v) { $v = Get-DllSurumu (Join-Path (Get-SistemDllKlasoru $Mimari) $dll) }
        if (-not $v -or $v -lt $Min) { return $null }
        if (-not $bulunan) { $bulunan = "$($v.Major).$($v.Minor)" }
    }
    return $bulunan
}

function Install-VcRuntime([string]$Mimari) {
    Adim 'Microsoft Visual C++ çalışma zamanı indiriliyor'
    $exe = Join-Path $script:Calisma "vc_redist.$Mimari.exe"
    Indir ($VC_URL -f $Mimari) $exe
    Adim 'Visual C++ kuruluyor — Windows yönetici izni isteyecek (UAC): "Evet" deyin'
    try {
        $surec = Start-Process -FilePath $exe -ArgumentList '/install', '/quiet', '/norestart' -Verb RunAs -PassThru
        while (-not $surec.HasExited) { Bekle 0.5 }
    } catch {
        throw ("Visual C++ çalışma zamanı kurulamadı: yönetici izni verilmedi ya da hesap kısıtlı.`n" +
               "Laboratuvar sorumlusundan 'Microsoft Visual C++ 2015-2022 Redistributable ($Mimari)'`n" +
               "kurmasını isteyin ya da XAMPP kurulu bir bilgisayar kullanın. Kurulum dosyası: $exe")
    }
    # 0: kuruldu, 1638: daha yeni sürüm zaten var, 3010: kuruldu (yeniden başlatma önerilir)
    if (@(0, 1638, 3010) -notcontains $surec.ExitCode) {
        throw "Visual C++ kurulumu başarısız oldu (çıkış kodu $($surec.ExitCode)). Kurulum dosyası: $exe"
    }
    Tamam 'Visual C++ çalışma zamanı kuruldu.'
}

# ---------------------------------------------------------------- PHP bulma ve sınama
function Test-Php([string]$Exe, [string]$Mimari, [version]$VcMin) {
    $sonuc = [pscustomobject]@{ Exe = $Exe; Uygun = $false; Surum = ''; EkArg = @(); Neden = ''; Vc = '' }
    if (-not $Exe -or -not (Test-Path -LiteralPath $Exe)) { $sonuc.Neden = 'bulunamadı'; return $sonuc }

    $vc = Get-VcDurumu (Split-Path -Parent $Exe) $Mimari $VcMin
    if (-not $vc) { $sonuc.Neden = 'Visual C++ çalışma zamanı eksik'; return $sonuc }
    $sonuc.Vc = $vc

    $kontrol = Join-Path $script:Calisma 'php-kontrol.php'
    Set-Content -LiteralPath $kontrol -Encoding ASCII -Value '<?php echo PHP_VERSION_ID, "|", PHP_VERSION, "|", (int) extension_loaded("mbstring");'

    foreach ($ek in @(@(), @('-d', 'extension=mbstring'))) {
        $calisma = Invoke-Yerel $Exe (@($ek) + @($kontrol))
        if ($calisma.Kod -ne 0 -or $calisma.Cikti -notmatch '(\d+)\|([^|]+)\|(\d)') {
            $sonuc.Neden = "çalışmadı (kod $($calisma.Kod))"
            return $sonuc
        }
        $sonuc.Surum = $Matches[2]
        if ([int]$Matches[1] -lt $MIN_PHP_ID) { $sonuc.Neden = "sürüm eski ($($Matches[2]))"; return $sonuc }
        if ($Matches[3] -eq '1') {
            $sonuc.Uygun = $true
            $sonuc.EkArg = @($ek)
            return $sonuc
        }
    }
    $sonuc.Neden = 'mbstring eklentisi yok'
    return $sonuc
}

function Find-Xampp {
    $kokler = @()
    foreach ($anahtar in 'HKLM:\SOFTWARE\xampp', 'HKLM:\SOFTWARE\WOW6432Node\xampp') {
        try {
            $d = (Get-ItemProperty -Path $anahtar -ErrorAction Stop).Install_Dir
            if ($d) { $kokler += $d.TrimEnd('\') }
        } catch { }
    }
    foreach ($s in @(Get-PSDrive -PSProvider FileSystem -ErrorAction SilentlyContinue)) {
        if ($s.Root) { $kokler += (Join-Path $s.Root 'xampp') }
    }
    if ($env:ProgramFiles) { $kokler += (Join-Path $env:ProgramFiles 'xampp') }
    if (${env:ProgramFiles(x86)}) { $kokler += (Join-Path ${env:ProgramFiles(x86)} 'xampp') }

    foreach ($k in ($kokler | Select-Object -Unique)) {
        try {
            if ((Test-Path -LiteralPath (Join-Path $k 'htdocs')) -and (Test-Path -LiteralPath (Join-Path $k 'php\php.exe'))) { return $k }
        } catch { }
    }
    return $null
}

function Find-PhpAdaylari([string]$Xampp) {
    $liste = @()
    if ($Xampp) { $liste += (Join-Path $Xampp 'php\php.exe') }
    $liste += (Join-Path $script:Calisma 'php\php.exe')
    try { $liste += @(Get-Command 'php.exe' -All -ErrorAction Stop | ForEach-Object { $_.Path }) } catch { }
    $desenler = @('C:\laragon\bin\php\*\php.exe', 'C:\wamp64\bin\php\*\php.exe', 'C:\wamp\bin\php\*\php.exe',
                  'C:\php\php.exe', 'C:\php*\php.exe', 'C:\tools\php*\php.exe')
    foreach ($desen in $desenler) {
        $liste += @(Get-ChildItem -Path $desen -ErrorAction SilentlyContinue | Sort-Object FullName -Descending | ForEach-Object { $_.FullName })
    }
    return @($liste | Where-Object { $_ } | Select-Object -Unique)
}

function Find-UygunPhp([string]$Xampp, [string]$Mimari) {
    Adim 'Bilgisayardaki PHP kurulumları aranıyor'
    foreach ($aday in (Find-PhpAdaylari $Xampp)) {
        $php = Test-Php $aday $Mimari ([version]'14.0')
        if ($php.Uygun) { Tamam "Kullanılacak: $aday (PHP $($php.Surum))"; return $php }
        if ($php.Neden -ne 'bulunamadı') { Bilgi "Atlandı: $aday -> $($php.Neden)" }
    }
    Bilgi 'Uygun PHP bulunamadı; taşınabilir PHP kurulacak.'
    return $null
}

# ---------------------------------------------------------------- Taşınabilir PHP
function Get-PhpPaketi([string]$Mimari) {
    Adim 'Resmi PHP sürüm listesi alınıyor'
    $json = Join-Path $script:Calisma 'releases.json'
    Indir $PHP_LISTE_URL $json
    $liste = Get-Content -LiteralPath $json -Raw | ConvertFrom-Json

    $digerleri = @($liste.PSObject.Properties | ForEach-Object { $_.Name } | Sort-Object { [version]$_ } -Descending)
    foreach ($surum in (@($TERCIH_PHP) + $digerleri | Select-Object -Unique)) {
        $kayit = $liste.PSObject.Properties[$surum]
        if (-not $kayit) { continue }
        foreach ($yapi in $kayit.Value.PSObject.Properties) {
            if ($yapi.Name -match "^nts-(vc\d+|vs\d+)-$Mimari$" -and $yapi.Value.PSObject.Properties['zip']) {
                $derleyici = $Matches[1]
                $min = '14.30'
                if ($VC_MIN_SURUM.ContainsKey($derleyici)) { $min = $VC_MIN_SURUM[$derleyici] }
                return [pscustomobject]@{
                    Surum = $kayit.Value.version
                    Dosya = $yapi.Value.zip.path
                    Sha256 = $yapi.Value.zip.sha256.ToUpper()
                    VcMin = [version]$min
                }
            }
        }
    }
    throw "Resmi PHP listesinde $Mimari için uygun sürüm bulunamadı."
}

function Get-CevrimdisiPaket([string]$Mimari) {
    $klasor = Join-Path $script:ProjeKok 'araclar\windows'
    $zip = Get-ChildItem -LiteralPath $klasor -Filter "php-*-nts-Win32-*-$Mimari.zip" -ErrorAction SilentlyContinue |
        Sort-Object Name -Descending | Select-Object -First 1
    if (-not $zip) { return $null }
    $min = '14.30'
    if ($zip.Name -match '-(vc\d+|vs\d+)-' -and $VC_MIN_SURUM.ContainsKey($Matches[1])) { $min = $VC_MIN_SURUM[$Matches[1]] }
    $surum = $zip.Name
    if ($zip.Name -match '^php-([\d.]+)-') { $surum = $Matches[1] }
    return [pscustomobject]@{ Surum = $surum; Yol = $zip.FullName; VcMin = [version]$min }
}

function Install-TasinabilirPhp([string]$Mimari) {
    if ($PSVersionTable.PSVersion.Major -lt 5) {
        throw 'Bu adım için PowerShell 5.1 gerekli (Windows 10/11 ile birlikte gelir). Windows 7/8 için XAMPP kurun.'
    }

    $paket = Get-CevrimdisiPaket $Mimari
    if ($paket) {
        Tamam "İnternetsiz paket kullanılıyor: $(Split-Path -Leaf $paket.Yol)"
        $zip = $paket.Yol
    } else {
        Test-BosAlan $script:Calisma
        $paket = Get-PhpPaketi $Mimari
        Set-Adim 'php' 'suruyor' "PHP $($paket.Surum) ($Mimari) indiriliyor"
        $zip = Join-Path $script:Calisma $paket.Dosya
        $gecerli = (Test-Path -LiteralPath $zip) -and ((Get-FileHash -LiteralPath $zip -Algorithm SHA256).Hash -eq $paket.Sha256)
        if ($gecerli) {
            Tamam 'Daha önce indirilen PHP kullanılıyor (SHA256 doğru).'
        } else {
            Adim "PHP $($paket.Surum) indiriliyor"
            try { Indir ($PHP_URL + $paket.Dosya) $zip }
            catch { Indir ($PHP_ARSIV_URL + $paket.Dosya) $zip }   # sürüm arşive taşınmış olabilir
            Adim 'İndirilen dosya doğrulanıyor (SHA256)'
            if ((Get-FileHash -LiteralPath $zip -Algorithm SHA256).Hash -ne $paket.Sha256) {
                Remove-Item -LiteralPath $zip -Force
                throw 'İndirilen PHP dosyası doğrulanamadı (SHA256 uyuşmadı). Dosya silindi; lütfen tekrar deneyin.'
            }
            Tamam 'İndirme doğrulandı (SHA256).'
        }
    }

    Adim 'PHP arşivi açılıyor'
    $hedef = Join-Path $script:Calisma 'php'
    $gecici = Join-Path $script:Calisma 'php-acilis'
    if (Test-Path -LiteralPath $gecici) { Remove-Item -LiteralPath $gecici -Recurse -Force }
    Expand-Archive -LiteralPath $zip -DestinationPath $gecici -Force
    if (-not (Test-Path -LiteralPath (Join-Path $gecici 'php.exe'))) { throw "Zip içinde php.exe yok: $zip" }
    if (Test-Path -LiteralPath $hedef) { Remove-Item -LiteralPath $hedef -Recurse -Force }
    Move-Item -LiteralPath $gecici -Destination $hedef
    Write-PhpIni $hedef
    Set-Adim 'php' 'tamam' "PHP $($paket.Surum) (taşınabilir)"

    Set-Adim 'vc' 'suruyor'
    Adim 'Visual C++ çalışma zamanı denetleniyor'
    $vc = Get-VcDurumu $hedef $Mimari $paket.VcMin
    if ($vc) {
        Set-Adim 'vc' 'tamam' "yüklü ($vc)"
    } else {
        Install-VcRuntime $Mimari
        Set-Adim 'vc' 'tamam' 'kuruldu'
    }

    Adim 'PHP sınanıyor'
    $php = Test-Php (Join-Path $hedef 'php.exe') $Mimari $paket.VcMin
    if (-not $php.Uygun) {
        $script:AktifAdim = 'php'
        $script:Adimlar['php'].Durum = 'suruyor'
        throw "İndirilen PHP çalıştırılamadı: $($php.Neden).`nAntivirüs programı engelliyor olabilir."
    }
    Tamam "PHP $($php.Surum) hazır: $hedef"
    return $php
}

function Write-PhpIni([string]$PhpKlasoru) {
    $ext = Join-Path $PhpKlasoru 'ext'
    $satirlar = @(
        '; BASLAT.bat tarafindan olusturuldu',
        ('extension_dir = "{0}"' -f $ext),
        'default_charset = "UTF-8"',
        'date.timezone = "Europe/Istanbul"',
        'display_errors = On',
        'error_reporting = E_ALL',
        'short_open_tag = Off',
        'memory_limit = 256M'
    )
    foreach ($ad in 'mbstring', 'gd', 'openssl', 'fileinfo') {
        if (Test-Path -LiteralPath (Join-Path $ext "php_$ad.dll")) { $satirlar += "extension=$ad" }
    }
    $metin = ($satirlar -join "`r`n") + "`r`n"
    $yol = Join-Path $PhpKlasoru 'php.ini'
    try {
        # BOM'suz UTF-8 (PHP ini dosyasında BOM sorun çıkarır)
        Set-Content -LiteralPath $yol -Value ([Text.Encoding]::UTF8.GetBytes($metin)) -Encoding Byte
    } catch {
        Set-Content -LiteralPath $yol -Value $metin -Encoding ASCII -NoNewline
    }
}

# ---------------------------------------------------------------- 1. yol: XAMPP + Apache
function Get-ApachePortu([string]$Xampp) {
    $conf = Join-Path $Xampp 'apache\conf\httpd.conf'
    try {
        $satir = Select-String -LiteralPath $conf -Pattern '^\s*Listen\s+(?:\S+:)?(\d+)' | Select-Object -First 1
        if ($satir) { return [int]$satir.Matches[0].Groups[1].Value }
    } catch { }
    return 80
}

function Get-HtdocsHedefi([string]$Htdocs) {
    for ($i = 1; $i -le 9; $i++) {
        $ad = $PROJE_ADI
        if ($i -gt 1) { $ad = "$PROJE_ADI-$i" }
        $yol = Join-Path $Htdocs $ad
        # Aynı adla başka birinin klasörü varsa üzerine yazma
        if (-not (Test-Path -LiteralPath $yol) -or (Test-Path -LiteralPath (Join-Path $yol $ISARET_DOSYASI))) { return $ad }
    }
    throw "htdocs içinde uygun klasör adı bulunamadı ($PROJE_ADI-2 ... -9 dolu)."
}

function Start-XamppModu([string]$Xampp, $Php) {
    $htdocs = Join-Path $Xampp 'htdocs'
    if (-not (Test-Yazilabilir $htdocs)) {
        Uyari 'htdocs klasörüne yazılamıyor (yetki yok). PHP dahili sunucusu kullanılacak.'
        return $false
    }

    $ad = Get-HtdocsHedefi $htdocs
    $hedef = Join-Path $htdocs $ad
    Adim "Site htdocs'a kopyalanıyor"
    Copy-Klasor $script:SiteKok $hedef -Ayna
    Tamam "Site htdocs'ta: $hedef"
    Set-Adim 'php' 'tamam' "XAMPP PHP $($Php.Surum)"
    Set-Adim 'vc' 'tamam' "yüklü ($($Php.Vc))"

    $port = Get-ApachePortu $Xampp
    $url = "http://localhost/$ad/"
    if ($port -ne 80) { $url = "http://localhost:$port/$ad/" }

    Set-Adim 'sunucu' 'suruyor' "Apache · port $port"
    Adim 'Apache çalışıyor mu bakılıyor'
    if (Test-SiteHazir $url) {
        Tamam 'Apache zaten çalışıyor.'
    } else {
        if (Test-PortDolu $port) {
            Uyari "$port portunu başka bir program kullanıyor (IIS, Skype, başka bir web sunucusu...)."
            Uyari 'Apache yerine PHP dahili sunucusu kullanılacak.'
            Set-Adim 'sunucu' 'bekliyor' ''
            return $false
        }
        $httpd = Join-Path $Xampp 'apache\bin\httpd.exe'
        if (-not (Test-Path -LiteralPath $httpd)) { Uyari 'Apache (httpd.exe) bulunamadı.'; Set-Adim 'sunucu' 'bekliyor' ''; return $false }

        Adim "XAMPP Apache başlatılıyor (port $port)"
        Bilgi 'Windows Güvenlik Duvarı soru sorarsa "İptal" da diyebilirsiniz; bu bilgisayardan erişim yine çalışır.'
        $surec = Start-Process -FilePath $httpd -WorkingDirectory (Join-Path $Xampp 'apache') -WindowStyle Hidden -PassThru
        if (-not (Wait-Site $url $SUNUCU_BEKLEME_SN $surec)) {
            Uyari 'Apache başlatılamadı (XAMPP başka klasöre taşınmış ya da yapılandırma hatalı olabilir).'
            Uyari 'PHP dahili sunucusuna geçiliyor.'
            if (-not $surec.HasExited) { Stop-Process -Id $surec.Id -Force -ErrorAction SilentlyContinue }
            Set-Adim 'sunucu' 'bekliyor' ''
            return $false
        }
        Tamam 'Apache çalışıyor.'
    }

    Set-Adim 'xampp' 'tamam' $Xampp
    Set-Adim 'sunucu' 'tamam' "Apache · port $port"
    Open-Tarayici ($url + $script:BaslangicYolu)
    Show-Basari @(
        @('Adres', ($url + $script:BaslangicYolu), 'Green'),
        @('Uygulama', (Get-SecimOzeti)),
        @('PHP', "$($Php.Surum) (XAMPP)"),
        @('Dosyalar', $hedef),
        @('Sunucu', 'Apache arka planda çalışmaya devam eder'),
        @('Durdurmak', 'XAMPP Control Panel -> Apache -> Stop')
    )
    return $true
}

# ---------------------------------------------------------------- 2. yol: PHP dahili sunucusu
function Get-SonIstekler([string]$Dosya) {
    $liste = @()
    try { $satirlar = @(Get-Content -LiteralPath $Dosya -Tail 60 -ErrorAction Stop) } catch { return $liste }
    foreach ($s in $satirlar) {
        if ($s -match '^\[\w{3} \w{3}\s+\d+ (\d\d:\d\d:\d\d) \d{4}\] \S+ \[(\d{3})\]: (\w+) (\S+)') {
            $kod = $Matches[2]
            $renk = 'Green'
            if ($kod -like '3*') { $renk = 'Cyan' } elseif ($kod -like '4*') { $renk = 'Yellow' } elseif ($kod -like '5*') { $renk = 'Red' }
            $liste += [pscustomobject]@{ Zaman = $Matches[1]; Kod = $kod; Renk = $renk; Yol = "$($Matches[3]) $($Matches[4])" }
        }
    }
    return @($liste | Select-Object -Last $KAYIT_SATIRI)
}

function Start-DahiliSunucu($Php) {
    $kok = $script:SiteKok   # yalnızca seçilen uygulamalardan oluşan site

    Set-Adim 'sunucu' 'suruyor'
    Adim 'Boş port aranıyor'
    $port = Find-BosPort $Port
    $url = "http://127.0.0.1:$port/"
    $argumanlar = @($Php.EkArg | ForEach-Object { '"' + $_ + '"' }) + @('-S', "127.0.0.1:$port", '-t', ('"' + $kok + '"'))
    $cikisLog = Join-Path $script:Calisma 'sunucu-cikti.txt'
    $istekLog = Join-Path $script:Calisma 'sunucu-istekler.txt'

    Set-Adim 'sunucu' 'suruyor' "port $port"
    Adim "PHP dahili sunucusu başlatılıyor (127.0.0.1:$port)"
    $surec = Start-Process -FilePath $Php.Exe -ArgumentList ($argumanlar -join ' ') -WorkingDirectory $kok -NoNewWindow -PassThru `
        -RedirectStandardOutput $cikisLog -RedirectStandardError $istekLog
    $script:SunucuSureci = $surec
    if (-not (Wait-Site $url $SUNUCU_BEKLEME_SN $surec)) {
        if (-not $surec.HasExited) { Stop-Process -Id $surec.Id -Force -ErrorAction SilentlyContinue }
        throw "PHP sunucusu $SUNUCU_BEKLEME_SN saniyede yanıt vermedi.`nAntivirüs ya da güvenlik yazılımı engelliyor olabilir. Sunucu kaydı: $istekLog"
    }
    Set-Adim 'sunucu' 'tamam' "127.0.0.1:$port"
    Open-Tarayici ($url + $script:BaslangicYolu)

    Show-Basari @(
        @('Adres', ($url + $script:BaslangicYolu), 'Green'),
        @('Uygulama', (Get-SecimOzeti)),
        @('PHP', "$($Php.Surum)  ($($Php.Exe))"),
        @('Dosyalar', $kok),
        @('Kapatmak', 'Bu pencereyi kapatın ya da Ctrl+C', 'Yellow')
    )

    # Sunucu açık kaldıkça gelen istekleri canlı göster
    $script:Istekler = @()
    while (-not $surec.HasExited) {
        $script:Istekler = Get-SonIstekler $istekLog
        Ciz
        Start-Sleep -Milliseconds 1000
    }
    $script:Istekler = $null
    throw "PHP sunucusu beklenmedik şekilde kapandı (çıkış kodu $($surec.ExitCode)).`nSunucu kaydı: $istekLog"
}

# ---------------------------------------------------------------- Ortam
function Get-OrtamOzeti([string]$Mimari) {
    $windows = 'bilinmiyor'
    try { $windows = [Environment]::OSVersion.Version.ToString() } catch { }
    $yonetici = 'bilinmiyor'
    try {
        $kimlik = [Security.Principal.WindowsPrincipal][Security.Principal.WindowsIdentity]::GetCurrent()
        $yonetici = 'hayır'
        if ($kimlik.IsInRole([Security.Principal.WindowsBuiltInRole]::Administrator)) { $yonetici = 'evet' }
    } catch { }
    Bilgi "PowerShell $($PSVersionTable.PSVersion) · dil modu: $($ExecutionContext.SessionState.LanguageMode)"
    if ($windows -ne 'bilinmiyor' -and ([version]$windows).Major -lt 10) {
        Uyari 'Windows 10 öncesi sürüm: güncel PHP desteklemeyebilir. Sorun çıkarsa XAMPP kurun.'
    }
    return "Win $windows · $Mimari · yönetici: $yonetici"
}

# ================================================================ DEMO (yalnızca görünüm)
function Start-Demo {
    Set-Adim 'ortam' 'suruyor'
    Adim 'Proje dosyaları denetleniyor'
    Bekle 0.8
    Bilgi 'Proje: C:\Users\ogrenci\Desktop\bbm'
    Adim 'Çalışma klasörü hazırlanıyor'
    Bekle 0.6
    Set-Adim 'ortam' 'tamam' 'Win 10.0.22631 · x64 · yönetici: hayır'

    Set-Adim 'secim' 'suruyor'
    Adim 'Uygulama seçimi bekleniyor'
    $liste = @()
    try { $script:ProjeKok = Get-ProjeKoku; $liste = @(Get-UygulamaListesi) } catch { }
    if ($liste.Count -eq 0) {
        foreach ($ad in 'Not Hesaplama', 'Hesap Makinesi', 'Alışveriş Hesaplayıcı', 'Yaş ve Burç', 'Sayı Analizi') {
            $liste += [pscustomobject]@{ No = $liste.Count + 1; Ad = $ad; Aciklama = ''; Klasor = ''; Katalog = $false }
        }
    }
    $imlec = 0
    foreach ($hamle in 'bekle', 'asagi', 'asagi', 'asagi', 'asagi', 'yukari', 'bekle', 'bekle') {
        Ciz-Menu $liste $imlec ''
        Start-Sleep -Milliseconds 550
        if ($hamle -eq 'asagi' -and $imlec -lt $liste.Count - 1) { $imlec++ }
        if ($hamle -eq 'yukari' -and $imlec -gt 0) { $imlec-- }
    }
    $script:Secim = @($liste[$imlec])
    $script:BaslangicYolu = Get-BaslangicYolu $liste[$imlec]
    Set-Adim 'secim' 'tamam' (Get-SecimOzeti)
    Adim 'Site hazırlanıyor'
    Bekle 0.8

    Set-Adim 'xampp' 'suruyor'
    Adim 'XAMPP aranıyor (tüm sürücüler ve kayıt defteri)'
    Bekle 1.2
    Bilgi 'XAMPP bulunamadı'
    Set-Adim 'xampp' 'atlandi' 'bulunamadı'

    Set-Adim 'php' 'suruyor'
    Adim 'Bilgisayardaki PHP kurulumları aranıyor'
    Bekle 1.0
    Bilgi 'Uygun PHP bulunamadı; taşınabilir PHP kurulacak.'
    Adim 'Resmi PHP sürüm listesi alınıyor'
    Bekle 0.8
    Set-Adim 'php' 'suruyor' 'PHP 8.5.13 (x64) indiriliyor'
    Adim 'PHP 8.5.13 indiriliyor'
    $toplam = [long](31.4 * 1MB)
    $baslangic = (Get-Date).AddSeconds(-0.5)
    for ($i = 0; $i -le 40; $i++) { Set-Ilerleme ([long]($toplam * $i / 40)) $toplam $baslangic; Start-Sleep -Milliseconds 110 }
    Adim 'İndirilen dosya doğrulanıyor (SHA256)'
    Bekle 0.7
    Tamam 'İndirme doğrulandı (SHA256).'
    Adim 'PHP arşivi açılıyor'
    Bekle 1.0
    Set-Adim 'php' 'tamam' 'PHP 8.5.13 (taşınabilir)'

    Set-Adim 'vc' 'suruyor'
    Adim 'Visual C++ çalışma zamanı denetleniyor'
    Bekle 0.7
    Set-Adim 'vc' 'tamam' 'yüklü (14.42)'

    Set-Adim 'sunucu' 'suruyor' 'port 8000'
    Adim 'PHP dahili sunucusu başlatılıyor (127.0.0.1:8000)'
    Bekle 1.5
    Set-Adim 'sunucu' 'tamam' '127.0.0.1:8000'
    Set-Adim 'tarayici' 'tamam' 'açıldı'

    Show-Basari @(
        @('Adres', ('http://127.0.0.1:8000/' + $script:BaslangicYolu), 'Green'),
        @('Uygulama', (Get-SecimOzeti)),
        @('PHP', '8.5.13  (C:\Users\ogrenci\AppData\Local\bbm-php\php\php.exe)'),
        @('Dosyalar', 'C:\Users\ogrenci\AppData\Local\bbm-php\site'),
        @('Kapatmak', 'Bu pencereyi kapatın ya da Ctrl+C', 'Yellow')
    )
    $ornek = @('GET /', 'GET /assets/stil.css', ('GET /' + $script:BaslangicYolu), ('POST /' + $script:BaslangicYolu),
               ('POST /' + $script:BaslangicYolu), ('GET /' + $script:BaslangicYolu), 'GET /favicon.ico')
    $script:Istekler = @()
    foreach ($yol in $ornek) {
        Start-Sleep -Milliseconds 700
        $kod = '200'; $renk = 'Green'
        if ($yol -like '*favicon*') { $kod = '404'; $renk = 'Yellow' }
        $script:Istekler = @(@($script:Istekler) + [pscustomobject]@{ Zaman = (Get-Date).ToString('HH:mm:ss'); Kod = $kod; Renk = $renk; Yol = $yol } | Select-Object -Last $KAYIT_SATIRI)
        Ciz
    }
}

# ================================================================ ANA AKIŞ
function Main {
    Initialize-Ekran
    Show-Acilis
    Add-Adim 'ortam'    'Ortam kontrolü'
    Add-Adim 'secim'    'Uygulama seçimi'
    Add-Adim 'xampp'    'XAMPP / Apache'
    Add-Adim 'php'      'PHP'
    Add-Adim 'vc'       'Visual C++ çalışma zamanı'
    Add-Adim 'sunucu'   'Web sunucusu'
    Add-Adim 'tarayici' 'Tarayıcı'
    Ciz

    if ($Demo) { Start-Demo; return 'demo' }

    Set-Adim 'ortam' 'suruyor'
    Disable-HataPencereleri
    Enable-Tls12
    Adim 'Proje dosyaları denetleniyor'
    $script:ProjeKok = Get-ProjeKoku
    Bilgi "Proje: $script:ProjeKok"
    Adim 'Çalışma klasörü hazırlanıyor'
    $script:Calisma = Get-CalismaKlasoru
    Set-LogYolu (Join-Path $script:Calisma 'kurulum-log.txt')
    Bilgi "Çalışma klasörü: $script:Calisma"
    $mimari = Get-Mimari
    Set-Adim 'ortam' 'tamam' (Get-OrtamOzeti $mimari)

    Set-Adim 'secim' 'suruyor'
    Adim 'Kurulacak uygulama seçiliyor'
    $script:Secim = Select-Uygulamalar
    Set-Adim 'secim' 'suruyor' (Get-SecimOzeti)
    Adim 'Site hazırlanıyor'
    $script:SiteKok = Build-Site $script:Secim
    Tamam "Site hazır: $script:SiteKok"
    Set-Adim 'secim' 'tamam' (Get-SecimOzeti)

    $xampp = $null
    if ($Mod -eq 'Dahili') {
        Set-Adim 'xampp' 'atlandi' '-Mod Dahili'
    } else {
        Set-Adim 'xampp' 'suruyor'
        Adim 'XAMPP aranıyor (tüm sürücüler ve kayıt defteri)'
        $xampp = Find-Xampp
        if (-not $xampp) {
            Bilgi 'XAMPP bulunamadı'
            Set-Adim 'xampp' 'atlandi' 'bulunamadı'
        } else {
            Bilgi "XAMPP bulundu: $xampp"
            Adim "XAMPP'nin PHP'si sınanıyor"
            $xamppPhp = Test-Php (Join-Path $xampp 'php\php.exe') $mimari ([version]'14.0')
            if ($xamppPhp.Uygun) {
                if (Start-XamppModu $xampp $xamppPhp) { return 'xampp' }
                Set-Adim 'xampp' 'uyari' 'Apache kullanılamadı -> dahili sunucu'
                Set-Adim 'php' 'bekliyor' ''
                Set-Adim 'vc' 'bekliyor' ''
            } else {
                Uyari "XAMPP'nin PHP'si kullanılamıyor: $($xamppPhp.Neden)"
                Set-Adim 'xampp' 'uyari' "PHP kullanılamıyor: $($xamppPhp.Neden)"
            }
        }
    }
    if ($Mod -eq 'Xampp') { throw "XAMPP ile çalıştırılamadı (ayrıntılara bakın).`n-Mod Otomatik ile tekrar deneyin." }

    Set-Adim 'php' 'suruyor'
    $php = Find-UygunPhp $xampp $mimari
    if ($php) {
        Set-Adim 'php' 'tamam' "PHP $($php.Surum) (bilgisayarda kurulu)"
        Set-Adim 'vc' 'tamam' "yüklü ($($php.Vc))"
    } else {
        $php = Install-TasinabilirPhp $mimari
    }
    Start-DahiliSunucu $php
    return 'dahili'
}

$cikisKodu = 0
try {
    $sonuc = Main
    Restore-Ekran
    if (($sonuc -eq 'xampp' -or $sonuc -eq 'demo') -and [Environment]::UserInteractive) {
        Write-Host ''
        Read-Host '  Pencereyi kapatmak için Enter tuşuna basın' | Out-Null
    }
} catch {
    $cikisKodu = 1
    try { Show-Hata $_.Exception.Message } catch { Write-Host "HATA: $($_.Exception.Message)" -ForegroundColor Red }
    if ($script:LogYolu) { try { Add-Content -LiteralPath $script:LogYolu -Value ("HATA: " + ($_ | Out-String)) -Encoding UTF8 } catch { } }
} finally {
    if ($script:SunucuSureci -and -not $script:SunucuSureci.HasExited) {
        Stop-Process -Id $script:SunucuSureci.Id -Force -ErrorAction SilentlyContinue
    }
    Restore-Ekran
}
exit $cikisKodu
