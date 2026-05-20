@echo off
:: Script untuk mengirim update pekerjaan ke GitHub
title Git - Kirim Update Ke GitHub

echo ======================================================
echo             MENGIRIM PEKERJAAN KE GITHUB              
echo ======================================================
echo.

:: Cek status git
git status >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Folder ini bukan repository Git atau Git belum terinstall!
    goto end
)

:: Tampilkan file yang berubah
echo File yang berubah saat ini:
echo ------------------------------------------------------
git status -s
echo ------------------------------------------------------
echo.

:: Tanya pesan commit
set /p commit_msg="Masukkan pesan singkat (apa yang Anda ubah/perbaiki): "

if "%commit_msg%"=="" (
    echo.
    echo [Peringatan] Pesan perubahan tidak boleh kosong!
    goto end
)

echo.
echo [1/3] Menambahkan file yang diubah...
git add .

echo [2/3] Menyimpan perubahan secara lokal...
git commit -m "%commit_msg%"

echo [3/3] Mengirimkan perubahan ke GitHub...
git push origin main

echo.
echo ======================================================
echo UPLOAD BERHASIL! 
echo Pekerjaan Anda sudah ada di GitHub dan bisa ditarik
echo oleh teman-teman se-tim Anda.
echo ======================================================

:end
pause
