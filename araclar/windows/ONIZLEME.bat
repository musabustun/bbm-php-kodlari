@echo off
rem ==================================================================
rem  PHP Kodlari - kurulum ekraninin ONIZLEMESI (demo)
rem  Hazirlayan: Musab Ustun
rem  Hicbir sey kurmaz, indirmez ya da degistirmez; yalnizca ekranin
rem  nasil gorunecegini gosterir.
rem ==================================================================
setlocal
title PHP Kodlari - Kurulum Onizlemesi - Musab Ustun
set "PS=%SystemRoot%\System32\WindowsPowerShell\v1.0\powershell.exe"
if exist "%SystemRoot%\Sysnative\WindowsPowerShell\v1.0\powershell.exe" set "PS=%SystemRoot%\Sysnative\WindowsPowerShell\v1.0\powershell.exe"
if not exist "%PS%" set "PS=powershell.exe"
"%PS%" -NoProfile -ExecutionPolicy Bypass -File "%~dp0kur-ve-calistir.ps1" -Demo
exit /b %ERRORLEVEL%
