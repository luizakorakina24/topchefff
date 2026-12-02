<?php

return [
    // Путь, под которым сайт открывается на github.io (проектный сайт: https://имя.github.io/topchef/).
    // Нужен только странице 404.html. На своём домене (topchef.ru) используется "/".
    'github_base' => env('STATIC_GITHUB_BASE', '/topchef/'),

    // Свой домен для GitHub Pages: если задан, в выгрузку попадёт файл CNAME.
    'cname' => env('STATIC_CNAME'),
];
