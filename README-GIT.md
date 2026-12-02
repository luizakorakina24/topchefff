# Как выложить сайт на GitHub: статика в `main`, Laravel в `dev`

В архиве две папки:

| Папка | Куда | Что это |
|---|---|---|
| `main/` | ветка `main` (ваша старая папка `DostavkaObedov`) | готовая статика для GitHub Pages (русская и английская версии всех страниц) |
| `dev/` | ветка `dev` (новая папка `DostavkaObedov-laravel`) | Laravel-проект с исходниками |

## 1. Ветка main (статика) — старая папка
Откройте терминал в старой папке `DostavkaObedov` (она подключена к GitHub).

1. Уберите остатки Laravel, которым в `main` не место. Сначала посмотрите, что git о них думает:
   ```powershell
   git status --short
   ```
   Если `vendor`, `bootstrap`, `database`, `storage`, `public`, `.env`, `LeadController.php`, `leads.php`, `ListLeads.php`, `SetLocale.php`, `StoreLeadRequest.php`, `seo.php` и файл `et --hard 5903f09` помечены `??`, перенесите `vendor` и `.env` в новую папку (шаг 2) и удалите остальное:
   ```powershell
   Remove-Item -Recurse -Force bootstrap, database, storage, public
   Remove-Item -Force LeadController.php, leads.php, ListLeads.php, SetLocale.php, StoreLeadRequest.php, seo.php, "et --hard 5903f09"
   ```
2. Распакуйте содержимое папки `main/` из архива в эту папку (с заменой файлов). Старые `send.php`, `apache.htaccess`, `topchef.conf`, `project.ini` для Pages не нужны, их можно удалить.
3. Отправьте на GitHub:
   ```powershell
   git checkout main
   git add -A
   git commit -m "Обновлённая статика: SEO, английская версия, поиск по меню"
   git push origin main
   ```

## 2. Ветка dev (Laravel) — новая папка
1. Выйдите на уровень выше и скачайте репозиторий в новую папку (ссылку покажет `git remote -v` в старой папке):
   ```powershell
   cd ..
   git clone ССЫЛКА_НА_РЕПОЗИТОРИЙ DostavkaObedov-laravel
   cd DostavkaObedov-laravel
   git checkout dev
   ```
2. Перенесите из старой папки то, чего нет в git:
   ```powershell
   Move-Item ..\DostavkaObedov\vendor .\vendor
   Move-Item ..\DostavkaObedov\.env .\.env
   ```
3. Распакуйте содержимое папки `dev/` из архива в `DostavkaObedov-laravel` (с заменой файлов) и выполните:
   ```powershell
   .\setup.ps1
   php artisan serve --port=8000
   ```
4. Если сайт открылся на `http://127.0.0.1:8000`:
   ```powershell
   git add -A
   git commit -m "Laravel: layout, заявки, SEO, выгрузка статики"
   git push -u origin dev
   ```

## 3. Как смотреть на GitHub
- **Сайт:** репозиторий → Settings → Pages → Source: *Deploy from a branch*, ветка `main`, папка `/ (root)`. Через минуту сайт откроется по адресу `https://ВАШ_ЛОГИН.github.io/ИМЯ_РЕПОЗИТОРИЯ/`.
- **Код Laravel:** на странице репозитория переключите ветку с `main` на `dev`. Laravel на GitHub Pages не запускается, поэтому «сайтом» на GitHub является только ветка `main`.
- Для частного репозитория GitHub Pages на бесплатном тарифе недоступен.

## 4. Как обновлять дальше
Правки делаете в `DostavkaObedov-laravel` (ветка `dev`), затем:
```powershell
npm run export                    # выгрузка в папку dist/
# или сразу в папку ветки main:
php artisan site:export --to="C:\путь\к\DostavkaObedov"
```
После этого в папке `main` выполните `git add -A`, `git commit`, `git push origin main`.

## Важно
- В папке `dev` скрипт `npm run deploy` отправляет изменения в `dev`, в папке `main` в `main`. Не путайте папки.
- Страница `404.html` рассчитана на адрес `github.io/topchef/`. Если репозиторий называется иначе, поменяйте `/topchef/` в `main/404.html` (в начале файла) или задайте `STATIC_GITHUB_BASE` в `.env` Laravel-проекта.
- Сайт сейчас закрыт от поисковиков (`noindex`). Открыть: `npm run site:open`.
