@echo off
:: Script untuk menarik update terbaru dari GitHub
title Git - Tarik Update Terbaru

echo ======================================================
echo           MENARIK UPDATE TERBARU DARI GITHUB          
echo ======================================================
echo.

:: Cek status git
git status >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Folder ini bukan repository Git atau Git belum terinstall!
    goto end
)

echo [1/3] Menyimpan sementara pekerjaan lokal Anda jika ada yang belum disimpan...
git stash

echo [2/3] Mengambil update terbaru dari GitHub...
git pull origin main

echo [3/3] Mengembalikan kembali pekerjaan lokal Anda...
git stash pop 2>nul

echo.
echo ======================================================
echo UPDATE SELESAI!
echo ======================================================
echo TIPS: Jika ada perubahan database dari teman Anda,
echo silakan jalankan perintah ini di CMD/Terminal:
echo php artisan migrate
echo ======================================================

:end
pause
