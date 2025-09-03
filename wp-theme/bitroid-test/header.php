<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?> itemscope itemtype="https://schema.org/WebSite">
<?php wp_body_open(); ?>

<header class="site-header" role="banner">
  <div class="site-header__container">
    <a href="<?php echo esc_url( home_url('/') ); ?>" class="site-header__logo">Логотип</a>

    <nav class="site-header__nav" aria-label="Основное меню">
      <ul class="site-header__menu">
        <li class="site-header__menu-item"><a class="site-header__menu-link" href="#">Театр</a></li>
        <li class="site-header__menu-item"><a class="site-header__menu-link" href="#">Музыка</a></li>
        <li class="site-header__menu-item"><a class="site-header__menu-link" href="#">Выставки</a></li>
        <li class="site-header__menu-item"><a class="site-header__menu-link" href="#">Кино</a></li>
        <li class="site-header__menu-item"><a class="site-header__menu-link" href="#">Фестивали и праздники</a></li>
        <li class="site-header__menu-item"><a class="site-header__menu-link" href="#">Образовательные мероприятия</a></li>
      </ul>
      <?php
      ?>
    </nav>

    <div class="site-header__special">
      <button type="button" class="site-header__btn">
        <span>Учреждения</span>
        <svg class="ico" width="12" height="8" viewBox="0 0 12 8" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M11.6897 0.650864C12.0896 1.03175 12.105 1.66473 11.7241 2.06466L6.72414 7.31466C6.53539 7.51284 6.27368 7.625 6 7.625C5.72632 7.625 5.4646 7.51284 5.27586 7.31466L0.275861 2.06466C-0.105025 1.66473 -0.0895863 1.03175 0.310344 0.650863C0.710275 0.269977 1.34325 0.285416 1.72414 0.685346L6 5.175L10.2759 0.685347C10.6567 0.285416 11.2897 0.269978 11.6897 0.650864Z" fill="#242424"/></svg>
      </button>
      <button type="button" class="site-header__btn">
        <span>Новости</span>
        <svg class="ico" width="12" height="8" viewBox="0 0 12 8" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M11.6897 0.650864C12.0896 1.03175 12.105 1.66473 11.7241 2.06466L6.72414 7.31466C6.53539 7.51284 6.27368 7.625 6 7.625C5.72632 7.625 5.4646 7.51284 5.27586 7.31466L0.275861 2.06466C-0.105025 1.66473 -0.0895863 1.03175 0.310344 0.650863C0.710275 0.269977 1.34325 0.285416 1.72414 0.685346L6 5.175L10.2759 0.685347C10.6567 0.285416 11.2897 0.269978 11.6897 0.650864Z" fill="#242424"/></svg>
      </button>
    </div>

    <form class="site-header__search" role="search" action="<?php echo esc_url( home_url('/') ); ?>" method="get">
      <label class="visually-hidden" for="q">Поиск по сайту</label>
      <div class="site-header__search-input">
        <input id="q" name="s" type="search" placeholder="Поиск по сайту"/>
        <span class="icon-wrap" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="7"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
        </span>
      </div>
    </form>

    <button class="site-header__burger" type="button" aria-label="Открыть меню" aria-expanded="false" data-js="burger">
      <span></span><span></span><span></span>
    </button>
  </div>

  <div class="site-header__backdrop" data-js="backdrop" hidden></div>

  <div class="site-header__mobile" data-js="mobile-nav" hidden>
    <nav class="site-header__mobile-nav" aria-label="Мобильное меню">
      <ul class="site-header__menu">
        <li><a class="site-header__menu-link" href="#">Театр</a></li>
        <li><a class="site-header__menu-link" href="#">Музыка</a></li>
        <li><a class="site-header__menu-link" href="#">Выставки</a></li>
        <li><a class="site-header__menu-link" href="#">Кино</a></li>
        <li><a class="site-header__menu-link" href="#">Фестивали и праздники</a></li>
        <li><a class="site-header__menu-link" href="#">Образовательные мероприятия</a></li>
      </ul>

      <div class="site-header__mobile-special">
        <button type="button" class="site-header__btn">
          <span>Учреждения</span>
          <svg class="ico" width="12" height="8" viewBox="0 0 12 8" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M11.6897 0.650864C12.0896 1.03175 12.105 1.66473 11.7241 2.06466L6.72414 7.31466C6.53539 7.51284 6.27368 7.625 6 7.625C5.72632 7.625 5.4646 7.51284 5.27586 7.31466L0.275861 2.06466C-0.105025 1.66473 -0.0895863 1.03175 0.310344 0.650863C0.710275 0.269977 1.34325 0.285416 1.72414 0.685346L6 5.175L10.2759 0.685347C10.6567 0.285416 11.2897 0.269978 11.6897 0.650864Z" fill="#242424"/></svg>
        </button>
        <button type="button" class="site-header__btn">
          <span>Новости</span>
          <svg class="ico" width="12" height="8" viewBox="0 0 12 8" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M11.6897 0.650864C12.0896 1.03175 12.105 1.66473 11.7241 2.06466L6.72414 7.31466C6.53539 7.51284 6.27368 7.625 6 7.625C5.72632 7.625 5.4646 7.51284 5.27586 7.31466L0.275861 2.06466C-0.105025 1.66473 -0.0895863 1.03175 0.310344 0.650863C0.710275 0.269977 1.34325 0.285416 1.72414 0.685346L6 5.175L10.2759 0.685347C10.6567 0.285416 11.2897 0.269978 11.6897 0.650864Z" fill="#242424"/></svg>
        </button>
      </div>

      <form class="site-header__search site-header__search--mobile" role="search" action="<?php echo esc_url( home_url('/') ); ?>" method="get">
        <label class="visually-hidden" for="q-mob">Поиск по сайту</label>
        <div class="site-header__search-input">
          <input id="q-mob" name="s" type="search" placeholder="Поиск по сайту"/>
          <span class="icon-wrap" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="11" cy="11" r="7"></circle>
              <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
          </span>
        </div>
      </form>
    </nav>
  </div>
</header>

<main class="content" role="main">
