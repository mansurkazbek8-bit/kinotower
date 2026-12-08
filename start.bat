@echo off
chcp 65001 >nul
rem Запуск админки Kinotower (OSPanel: PHP-8.4 + MySQL-8.4 должны быть включены)
cd /d "%~dp0"
set PHP=C:\OSPanel\modules\PHP-8.4\php.exe
start "" http://127.0.0.1:8000/admin
"%PHP%" artisan serve --host=127.0.0.1 --port=8000
