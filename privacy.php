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
            <h1 data-aos="fade-right">Политика конфиденциальности</h1>

            <p data-aos="fade-up">
                Политика конфиденциальности распространяется на все персональные данные,
                предоставляемые пользователями платформы <strong><?= $domainTitle ?></strong>, как для получения доступа к 
                инновационным образовательным модулям, так и для других взаимодействий в электронном
                формате, включая участие в экспертных программах, вебинарах и получение технической поддержки.
            </p>

            <p data-aos="fade-up">
                <strong><?= $domainTitle ?></strong> оставляет за собой право вносить изменения и дополнения
                в действующие положения Политики. Эти изменения будут иметь приоритет над текущими
                положениями. Обратите внимание, что наши ресурсы могут содержать ссылки на сторонние сервисы (например, аналитические инструменты), которые имеют свои
                собственные правила. В таких случаях <strong><?= $domainTitle ?></strong> не несет ответственности за соблюдение
                конфиденциальности сторонними компаниями. Предоставляя свои данные, вы даете полное согласие
                на их обработку способами, предусмотренными настоящей Политикой.
            </p>

            <h2 data-aos="fade-up">Порядок сбора, хранения и уничтожения данных</h2>
            <p data-aos="fade-up">
                <strong><?= $domainTitle ?></strong> собирает персональные данные исключительно с согласия
                пользователя для предоставления качественных услуг: доступа к обучающим материалам,
                участия в стратегических сессиях по внедрению AI-инструментов и получения аналитических отчетов. Для
                предотвращения утечки информации мы используем комплекс мер безопасности в соответствии со стандартами Германии и ЕС.
            </p>

            <p data-aos="fade-up">
                Максимальный срок хранения персональных данных составляет 75
                лет в соответствии с архивным законодательством или до момента официального отзыва согласия пользователем. 
                Уничтожение или обезличивание данных осуществляется сразу после достижения целей обработки или по вашему запросу.
            </p>

            <h2 data-aos="fade-up">Категории собираемой информации:</h2>
            <ul data-aos="fade-up">
                <li>Время доступа, IP-адрес и тип используемого браузера;</li>
                <li>Источники перехода на ресурс <strong><?= $fullDomain ?></strong>;</li>
                <li>Посещаемые страницы и просмотренные обучающие блоки;</li>
                <li>Номер телефона (при совершении звонка в офис в Берлине или заполнении форм);</li>
                <li>Имя и Email, необходимые для аутентификации и персонализации обучения.</li>
            </ul>

            <h2 data-aos="fade-up">Информация о действиях пользователя:</h2>
            <ul data-aos="fade-up">
                <li>Сведения о соглашениях и контрактах между клиентом и <strong><?= $domainTitle ?></strong>;</li>
                <li>Данные о запросах, отправленных через формы экспертной поддержки;</li>
                <li>Сведения о пройденных программах и полученных консультациях;</li>
                <li>Произведенные платежи и иная финансовая информация, предусмотренная законодательством ЕС.</li>
            </ul>

            <h2 data-aos="fade-up">Цели обработки данных:</h2>
            <ul data-aos="fade-up">
                <li>Предоставление доступа к образовательной платформе и аналитике;</li>
                <li>Учет пожеланий при разработке новых инновационных курсов;</li>
                <li>Информирование о программах пассивного дохода и обновлениях AI-инструментов;</li>
                <li>Обеспечение оперативной экспертной поддержки.</li>
            </ul>

            <h2 data-aos="fade-up">Передача данных третьим лицам</h2>
            <p data-aos="fade-up">
                <strong><?= $domainTitle ?></strong> не предоставляет данные клиентов третьим лицам, за исключением случаев:
            </p>
            <ul data-aos="fade-up">
                <li>Получения вашего прямого согласия;</li>
                <li>Требования компетентных органов Германии в рамках закона;</li>
                <li>Стратегической реорганизации или слияния компании.</li>
            </ul>

            <h2 data-aos="fade-up">Права пользователя и GDPR</h2>
            <p data-aos="fade-up">
                Если вы хотите отредактировать свои данные, получить копию хранящейся информации или полностью прекратить их обработку в соответствии с нормами <strong>GDPR</strong>, 
                пожалуйста, свяжитесь с командой <strong><?= $domainTitle ?></strong>:
                <br><br>
                <strong>Email:</strong> <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a><br>
                <strong>Телефон:</strong> <a href="tel:+493015918726">+49 30 15918726</a><br>
                <strong>Адрес:</strong> Friedrichstraße 176-179, 10117 Berlin, Germany
            </p>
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