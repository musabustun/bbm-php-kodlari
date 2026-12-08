@echo off
rem ==================================================================
rem  PHP Kodlari - tek tikla kurulum ve calistirma (Windows 10/11)
rem  Hazirlayan: Musab Ustun - Bulut Bilisim Mimarileri Odevi
rem  Cift tiklayin. Ayrinti: araclar\windows\kur-ve-calistir.ps1
rem  Secenekler: BASLAT.bat -Mod Dahili   (XAMPP'yi atla)
rem              BASLAT.bat -Mod Xampp    (yalnizca XAMPP/Apache)
rem              BASLAT.bat -Port 8080    (dahili sunucu portu)
rem              BASLAT.bat -Demo         (sadece gorunum, hicbir sey kurmaz)
rem              BASLAT.bat -AnimasyonYok (acilis animasyonunu atla)
rem              BASLAT.bat -Uygulamalar 1,3,5   (menusuz secim; "hepsi" ya da "k" = katalog)
rem              BASLAT.bat -Katalog      (PDF katalogunu da sec)
rem ==================================================================
setlocal
title PHP Kodlari - Kurulum ve Calistirma - Musab Ustun
cd /d "%~dp0"

if not exist "%~dp0index.php" goto :zip_hatasi
if not exist "%~dp0araclar\windows\kur-ve-calistir.ps1" goto :zip_hatasi

rem 32 bit pencereden acildiysa 64 bit PowerShell'i kullan
set "PS=%SystemRoot%\System32\WindowsPowerShell\v1.0\powershell.exe"
if exist "%SystemRoot%\Sysnative\WindowsPowerShell\v1.0\powershell.exe" set "PS=%SystemRoot%\Sysnative\WindowsPowerShell\v1.0\powershell.exe"
if not exist "%PS%" set "PS=powershell.exe"

"%PS%" -NoProfile -ExecutionPolicy Bypass -File "%~dp0araclar\windows\kur-ve-calistir.ps1" %*
set "KOD=%ERRORLEVEL%"

if "%KOD%"=="9009" (
    echo.
    echo  PowerShell bulunamadi. Bu betik Windows 10 veya 11 gerektirir.
)
if not "%KOD%"=="0" (
    echo.
    echo  Kurulum tamamlanamadi. Sebebi yukaridaki kirmizi kutuda yaziyor.
    echo  Ayrintili kayit: %LOCALAPPDATA%\bbm-php\kurulum-log.txt
    echo.
    pause
)
exit /b %KOD%

:zip_hatasi
echo.
echo  Proje dosyalari bulunamadi.
echo  Zip dosyasinin ICINDEN calistiriyor olabilirsiniz.
echo  Once zip'e sag tiklayin, "Tumunu ayikla" deyin,
echo  sonra cikan klasordeki BASLAT.bat dosyasina cift tiklayin.
echo.
pause
exit /b 1
