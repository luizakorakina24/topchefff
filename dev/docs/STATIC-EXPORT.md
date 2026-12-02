# Выгрузка статики для GitHub Pages (ветка main)

Laravel нельзя запустить на GitHub Pages (там нет PHP), поэтому сайт для Pages выгружается в готовые `.html` командой:

```powershell
npm run export
```
Это то же самое, что `node scripts/gen-sitemap.js` и `php artisan site:export`. По умолчанию результат попадает в папку `dist/`.
Чтобы выгрузить сразу в папку ветки `main`:

```powershell
php artisan site:export --to="C:\путь\к\DostavkaObedov"
```

Дальше в папке ветки `main`:

```powershell
git add -A
git commit -m "Обновление статики"
git push origin main
```

## Что делает выгрузка
- рендерит 14 страниц (7 на русском и 7 на английском: `/en`, `/en/menu`, `/en/promo` ...) и страницу 404;
- заменяет ссылки на относительные (`/menu` -> `menu.html`, `/en` -> `en/index.html`), поэтому сайт работает и на `github.io/репозиторий/`, и на своём домене;
- формы заявок переключает на formsubmit.co (на Pages нет PHP): адрес берётся из `LEADS_TO` в `.env`;
- копирует `style.css`, `script.js`, `menu-filter.js`, `picture/`, `fonts/`, `sitemap.xml`, `rss.xml`, `robots.txt`, создаёт `.nojekyll`.

## Настройки в .env
- `SITE_INDEX=true` и `npm run site:open`: открыть сайт для поисковиков (выгрузка берёт настройку на момент запуска);
- `STATIC_GITHUB_BASE=/имя-репозитория/`: путь сайта на github.io (нужен странице 404, по умолчанию `/topchef/`);
- `STATIC_CNAME=topchef.ru`: если у Pages свой домен, в выгрузку добавится файл `CNAME`.

## Первая отправка формы
formsubmit.co при первой заявке присылает на почту письмо с подтверждением адреса: его нужно подтвердить один раз, иначе заявки приходить не будут.
