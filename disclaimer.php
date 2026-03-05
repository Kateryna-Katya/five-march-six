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
            <h1 data-aos="fade-right">Отказ от ответственности (Дисклеймер)</h1>

            <div class="disclaimer-content">
                <p data-aos="fade-up">
                    <strong>Общая информация:</strong> Все материалы, статьи, обучающие модули и сведения,
                    опубликованные на платформе <strong><?= $domainTitle ?></strong>, носят исключительно
                    инновационно-ознакомительный характер. Они не являются и не должны
                    рассматриваться как персональная инвестиционная рекомендация,
                    профессиональный юридический или финансовый совет, публичная оферта или призыв к совершению
                    каких-либо финансовых операций в рамках законодательства Германии или других стран.
                </p>

                <p data-aos="fade-up">
                    <strong>Отсутствие гарантий:</strong> Команда проекта <strong><?= $domainTitle ?></strong> не дает никаких гарантий
                    относительно абсолютной точности, полноты или актуальности представленной информации о передовых цифровых инфраструктурах. 
                    Любые упоминания потенциального карьерного роста, использования AI-инструментов для реальных задач или программ пассивного дохода 
                    не гарантируют аналогичных результатов в будущем. Индивидуальные итоги вашей деятельности зависят от множества факторов, 
                    включая рыночные условия в ЕС, ваш личный опыт и технические навыки.
                </p>

                <p data-aos="fade-up">
                    <strong>Ограничение ответственности:</strong> Администрация сайта <strong><?= $fullDomain ?></strong>,
                    его владельцы и эксперты не несут ответственности за
                    любые прямые или косвенные убытки, решения или действия,
                    предпринятые вами на основе информации с этого ресурса. Вся
                    ответственность за использование предложенных методологий, стратегий роста на базе инноваций и возможные последствия
                    лежит исключительно на пользователе. Контент платформы <strong><?= $domainTitle ?></strong> собирается из
                    открытых источников, которые считаются надежными на момент публикации в 2026 году.
                </p>

                <p data-aos="fade-up">
                    <strong>Предупреждение о рисках:</strong> Любая деятельность, направленная на
                    внедрение новых технологий или инвестиции в технологические проекты, сопряжена с
                    определенным уровнем риска. Перед принятием любых важных стратегических решений мы настоятельно рекомендуем 
                    провести собственное исследование и проконсультироваться с квалифицированным независимым специалистом в Берлине или вашем регионе.
                </p>

                <p data-aos="fade-up">
                    <strong>Подтверждение пользователя:</strong> Продолжая использовать
                    платформу <strong><?= $domainTitle ?></strong>, вы подтверждаете, что вам исполнилось 18 лет, вы
                    действуете по собственной воле, полностью осознаете и принимаете все
                    упомянутые риски и условия данного отказа от ответственности.
                </p>
            </div>

            <div class="pages-footer" style="margin-top: 50px; padding-top: 30px; border-top: 1px solid rgba(255,255,255,0.1);" data-aos="fade-in">
                <p style="font-size: 0.9rem; opacity: 0.5;">Последнее обновление: Март 2026 года. Предложение активно только в странах ЕС.</p>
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