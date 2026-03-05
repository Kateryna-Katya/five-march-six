<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $domainTitle ?> — Инновации на пальцах
    </title>
<link rel="icon" type="image/svg+xml"
    href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' style='stop-color:%23bef264'/%3E%3Cstop offset='100%25' style='stop-color:%23ec4899'/%3E%3C/linearGradient%3E%3C/defs%3E%3Cpath d='M16 2L2 16l14 14 14-14L16 2zm0 6a8 8 0 1 1 0 16 8 8 0 0 1 0-16z' fill='url(%23g)'/%3E%3Ccircle cx='16' cy='16' r='4' fill='%23fff'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&family=Manrope:wght@500;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header class="header" id="header">
        <div class="container header__container">
            <a href="./#hero" class="header__logo">
                <span class="logo__dot"></span>
                <?= $domainTitle ?>
            </a>

            <nav class="header__nav">
                <ul class="header__menu">
                    <li><a href="./#hero" class="header__link">Главная</a></li>
                    <li><a href="./#about" class="header__link">О платформе</a></li>
                    <li><a href="./#technologies" class="header__link">Технологии</a></li>
                    <li><a href="./#benefits" class="header__link">Преимущества</a></li>
                    <li><a href="./#reviews" class="header__link">Отзывы</a></li>
                </ul>
            </nav>

            <div class="header__actions">
                <a href="./#contact" class="btn btn--primary">Связаться</a>
                <button class="burger" aria-label="Menu">
                    <span></span>
                </button>
            </div>
        </div>
    </header>

<main>
    <section class="pages">
        <div class="container">
            <h1 data-aos="fade-right">Условия использования</h1>

            <div class="terms-intro" data-aos="fade-up">
                <p>
                    Добро пожаловать на образовательную платформу <strong><?= $domainTitle ?></strong>! Настоящие Условия использования
                    (далее — «Условия») представляют собой юридически обязывающий договор между вами (далее — «Пользователь») 
                    и <strong><?= $domainTitle ?></strong> (далее — «Компания»). 
                </p>
                <p>
                    Пожалуйста, внимательно ознакомьтесь с ними. Используя наш ресурс и любые связанные с ним
                    экспертные услуги, вы подтверждаете свое полное и безоговорочное согласие с
                    данными Условиями в рамках правового поля <strong>Германии и ЕС</strong>. Если вы не согласны, вы должны немедленно
                    прекратить использование платформы.
                </p>
            </div>

            <div class="terms-block" data-aos="fade-up">
                <h2>1. Предмет Соглашения</h2>
                <p>
                    Компания предоставляет Пользователю доступ к использованию сайта
                    <strong><?= $fullDomain ?></strong> и его функционала, включая: доступ к
                    инновационным технологиям, обучающим материалам, экспертным консультациям, AI-инструментам 
                    и стратегиям пассивного дохода. Соглашение регулирует все аспекты взаимодействия Пользователя с платформой.
                </p>
            </div>

            <div class="terms-block" data-aos="fade-up">
                <h2>2. Обязанности и права Пользователя</h2>
                <p>
                    Вы обязуетесь использовать сайт исключительно в законных целях для профессионального и личностного развития. 
                    При использовании <strong><?= $domainTitle ?></strong> запрещается:
                </p>
                <ul>
                    <li>Распространять информацию, нарушающую авторские права или законодательство ЕС.</li>
                    <li>Предпринимать действия, направленные на нарушение работы <strong>цифровой инфраструктуры</strong> платформы.</li>
                    <li>Использовать автоматизированные скрипты для несанкционированного сбора данных.</li>
                    <li>Предоставлять недостоверную информацию при регистрации на программы обучения.</li>
                </ul>
            </div>

            <div class="terms-block" data-aos="fade-up">
                <h2>3. Интеллектуальная собственность</h2>
                <p>
                    Весь контент, размещенный на <strong><?= $fullDomain ?></strong> (тексты, методологии, графика, программный код), является 
                    объектом интеллектуальной собственности Компании. Вам предоставляется ограниченная лицензия на использование материалов 
                    исключительно в личных целях. Любое копирование или коммерческое использование Контента без письменного разрешения запрещено.
                </p>
            </div>

            <div class="terms-block" data-aos="fade-up">
                <h2>4. Ограничение ответственности</h2>
                <p>
                    Услуги предоставляются по принципу «как есть». Мы не даем гарантий, что платформа будет работать абсолютно бесперебойно 
                    в условиях динамически меняющегося технологического рынка. Компания не несет ответственности за решения, принятые Пользователем 
                    на основе предоставленных инновационных стратегий.
                </p>
            </div>

            <div class="terms-block" data-aos="fade-up">
                <h2>5. Разрешение споров</h2>
                <p>
                    Все разногласия стороны стремятся разрешить путем переговоров. В случае невозможности достижения согласия, 
                    спор подлежит рассмотрению в судебных инстанциях по месту регистрации Компании в <strong>Берлине, Германия</strong>.
                </p>
            </div>

            <div class="pages-footer" style="margin-top: 50px; padding-top: 30px; border-top: 1px solid rgba(255,255,255,0.1);" data-aos="fade-in">
                <h2>Контактная информация</h2>
                <p>
                    Если у вас возникли вопросы, связанные с настоящими Условиями:
                    <br><br>
                    <strong>Email:</strong> <a href="mailto:support@<?= $fullDomain ?>">support@<?= $fullDomain ?></a><br>
                    <strong>Телефон:</strong> <a href="tel:+493015918726">+49 30 15918726</a><br>
                    <strong>Адрес:</strong> Friedrichstraße 176-179, 10117 Berlin, Germany
                </p>
                <p style="font-size: 0.8rem; opacity: 0.5; margin-top: 20px;">Актуальная редакция от марта 2026 года.</p>
            </div>
        </div>
    </section>
</main>

    <footer class="footer">
        <div class="container footer__container">
            <div class="footer__col">
                <a href="./#hero" class="footer__logo">
                    <?= $domainTitle ?>
                </a>
                <p class="footer__description">
                    Платформа года, где сложные технологии становятся понятными. Обучаем решениям, которые меняют
                    правила игры.
                </p>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Навигация</h4>
                <ul class="footer__list">
                    <li><a href="./#hero">Главная</a></li>
                    <li><a href="./#about">О платформе</a></li>
                    <li><a href="./#technologies">Технологии</a></li>
                    <li><a href="./#benefits">Преимущества</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Документы</h4>
                <ul class="footer__list">
                    <li><a href="./privacy.php">Privacy Policy</a></li>
                    <li><a href="./cookies.php">Cookie Policy</a></li>
                    <li><a href="./terms.php">Terms of Service</a></li>
                    <li><a href="./return.php">Return Policy</a></li>
                    <li><a href="./disclaimer.php">Disclaimer</a></li>
                    <li><a href="./contact.php">Contact Us</a></li>
                    <li><a href="./personal-data-policy.php">Data Policy</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Контакты</h4>
                <ul class="footer__contact-info">
                    <li>
                        <i class="fas fa-phone-alt"></i>
                        <a href="tel:+493015918726">+49 30 15918726</a>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:hello@<?= $fullDomain ?>">hello@
                            <?= $fullDomain ?>
                        </a>
                    </li>
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Friedrichstraße 176-179, 10117 Berlin, Germany</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="footer__bottom">
            <div class="container">
                <p>&copy; 2026
                    <?= $domainTitle ?>. Все права защищены. Предложение активно только в странах ЕС.
                </p>
            </div>
        </div>
    </footer>
<div class="mobile-menu">
    <div class="mobile-menu__content">
        <ul class="mobile-menu__list">
            <li><a href="./#hero">Главная</a></li>
            <li><a href="./#about">О платформе</a></li>
            <li><a href="./#technologies">Технологии</a></li>
            <li><a href="./#benefits">Преимущества</a></li>
            <li><a href="./#reviews">Отзывы</a></li>
            <li><a href="./#contact" class="btn btn--primary">Запросить доступ</a></li>
        </ul>
    </div>
</div>
<div class="cookie-popup" id="cookie-popup">
    <div class="cookie-popup__content">
        <p>Этот сайт использует cookies для улучшения работы. Подробнее — в нашей <a href="./cookies.php">Cookie
                политике</a>.</p>
        <button class="btn btn--primary btn--sm" id="cookie-accept">Принять</button>
    </div>
</div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="script.js"></script>
</body>

</html>