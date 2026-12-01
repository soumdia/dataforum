@echo off
REM Lance Data Forum en local. Prérequis : MySQL démarré dans le panneau XAMPP.
cd /d "%~dp0"
set PATH=C:\xampp\php;%PATH%
php artisan config:clear >nul
echo.
echo  Data Forum : http://127.0.0.1:8000
echo  Fermez cette fenetre pour arreter le site.
echo.
start "" http://127.0.0.1:8000
php artisan serve --host 127.0.0.1 --port 8000
