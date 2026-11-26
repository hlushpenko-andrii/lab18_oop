<!DOCTYPE html>
<html>
<head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="description" content="%meta_desc%" />
        <meta name="keywords" content="%meta_key%" />
        <title>%meta_title%</title>
        <link rel="stylesheet" href="%address%css/style.css" type="text/css" />
</head>
<body>
        <div id="wrapper">
                <div id="header">
                        <h1>Довідник PHP</h1>
                        <p>Сайт, створений за допомогою об'єктно-орієнтованого програмування на PHP</p>
                </div>

                <div id="sidebar">
                        <div class="block">
                                %auth%
                        </div>
                        <div class="block">
                                <h3>Меню</h3>
                                <ul class="menu">
                                        %menu%
                                </ul>
                        </div>
                        <div class="block">
                                <h3>Пошук</h3>
                                %search%
                        </div>
                        <div class="block">
                                <h3>Реклама</h3>
                                %banners%
                        </div>
                </div>

                <div id="content">
                        %top%
                        %middle%
                        %bottom%
                </div>

                <div id="footer">
                        <p>Лабораторна робота №8 (18). Основи об'єктно-орієнтованого програмування в PHP.</p>
                </div>
        </div>
</body>
</html>
