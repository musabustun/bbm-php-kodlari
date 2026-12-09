# ==================================================================
#  PHP Kodlari - tek komutla indir ve calistir (Windows 10/11)
#  Hazirlayan: Musab Ustun - Bulut Bilisim Mimarileri Odevi
#
#  Kullanim (cmd, PowerShell ya da Win+R penceresine yapistirin):
#    powershell -NoProfile -ExecutionPolicy Bypass -Command "irm https://raw.githubusercontent.com/musabustun/bbm-php-kodlari/main/kur.ps1 | iex"
#
#  Ne yapar: Projenin son halini GitHub'dan zip olarak indirir, Masaustu\bbm-php-kodlari
#  klasorune acar ve kurulum ekranini (araclar\windows\kur-ve-calistir.ps1) baslatir.
#  Git gerekmez. Bu dosya uzaktan "iex" ile calistigi icin bilerek yalnizca ASCII icerir.
# ==================================================================

& {
    $ErrorActionPreference = 'Stop'
    $ProgressPreference = 'SilentlyContinue'

    $depo  = 'musabustun/bbm-php-kodlari'
    $dal   = 'main'
    $zipUrl = "https://github.com/$depo/archive/refs/heads/$dal.zip"
    $klasorAdi = 'bbm-php-kodlari'

    function Yaz([string]$Metin, [string]$Renk = 'Gray') { Write-Host "  $Metin" -ForegroundColor $Renk }

    try { [Net.ServicePointManager]::SecurityProtocol = [Net.ServicePointManager]::SecurityProtocol -bor [Net.SecurityProtocolType]::Tls12 } catch { }
    # Okul proxy'si varsa Windows'taki proxy ayarini oturum kimligiyle kullan
    try { $vp = [Net.WebRequest]::DefaultWebProxy; if ($vp) { $vp.Credentials = [Net.CredentialCache]::DefaultNetworkCredentials } } catch { }

    Write-Host ''
    Yaz 'PHP Kodlari - Musab Ustun' 'Cyan'
    Yaz 'Proje GitHub''dan indiriliyor...' 'Cyan'

    # Hedef: Masaustu (OneDrive'a yonlendirilmis olabilir), yazilamazsa kullanici klasoru
    $ana = $null
    try { $ana = [Environment]::GetFolderPath('Desktop') } catch { }
    if (-not $ana -or -not (Test-Path -LiteralPath $ana)) { $ana = $env:USERPROFILE }
    $hedef = Join-Path $ana $klasorAdi

    $gecici = Join-Path $env:TEMP ("bbm-indir-" + (Get-Random))
    New-Item -ItemType Directory -Path $gecici -Force | Out-Null
    $zip = Join-Path $gecici 'proje.zip'

    try {
        $indi = $false
        for ($deneme = 1; $deneme -le 3 -and -not $indi; $deneme++) {
            try {
                Invoke-WebRequest -Uri $zipUrl -OutFile $zip -UseBasicParsing -TimeoutSec 300
                $indi = $true
            } catch {
                Yaz "Deneme $deneme/3 basarisiz: $($_.Exception.Message)" 'Yellow'
                Start-Sleep -Seconds (2 * $deneme)
            }
        }
        # Son care: Windows 10/11 ile gelen curl.exe
        if (-not $indi -and (Get-Command curl.exe -ErrorAction SilentlyContinue)) {
            Yaz 'curl ile deneniyor...' 'Yellow'
            & curl.exe -fsSL --retry 2 --connect-timeout 30 -o $zip $zipUrl
            if ($LASTEXITCODE -eq 0 -and (Test-Path -LiteralPath $zip)) { $indi = $true }
        }
        if (-not $indi) { throw "Indirilemedi: $zipUrl  (internet baglantisini / okul proxy'sini kontrol edin)" }

        Yaz 'Arsiv aciliyor...' 'Cyan'
        Expand-Archive -LiteralPath $zip -DestinationPath $gecici -Force
        $kaynak = Join-Path $gecici "$($depo.Split('/')[1])-$dal"
        if (-not (Test-Path -LiteralPath (Join-Path $kaynak 'BASLAT.bat'))) { throw 'Indirilen arsiv beklenen dosyalari icermiyor.' }

        if (-not (Test-Path -LiteralPath $hedef)) { New-Item -ItemType Directory -Path $hedef -Force | Out-Null }
        # Var olan klasoru guncelle (yeni ve degisen dosyalar kopyalanir, kullanicinin ekledigi dosyalar silinmez)
        & robocopy.exe $kaynak $hedef /E /R:1 /W:1 /NFL /NDL /NJH /NJS /NP | Out-Null
        if ($LASTEXITCODE -ge 8) { Copy-Item -Path (Join-Path $kaynak '*') -Destination $hedef -Recurse -Force }
        Yaz "Proje hazir: $hedef" 'Green'
    } finally {
        Remove-Item -LiteralPath $gecici -Recurse -Force -ErrorAction SilentlyContinue
    }

    # Asil kurulum ekranini ayri bir PowerShell surecinde baslat (64 bit, betik engeli olmadan)
    $ps = Join-Path $env:SystemRoot 'System32\WindowsPowerShell\v1.0\powershell.exe'
    $ps64 = Join-Path $env:SystemRoot 'Sysnative\WindowsPowerShell\v1.0\powershell.exe'
    if (Test-Path -LiteralPath $ps64) { $ps = $ps64 }
    if (-not (Test-Path -LiteralPath $ps)) { $ps = 'powershell.exe' }

    & $ps -NoProfile -ExecutionPolicy Bypass -File (Join-Path $hedef 'araclar\windows\kur-ve-calistir.ps1')
    if ($LASTEXITCODE -ne 0) {
        Write-Host ''
        Yaz 'Kurulum tamamlanamadi; sebebi yukaridaki kirmizi kutuda yaziyor.' 'Yellow'
        Yaz "Tekrar denemek icin: $hedef\BASLAT.bat" 'Yellow'
    }
}
