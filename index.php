<?php

$products = [
    [
        'id' => 1,
        'title' => "Справжньому чоловікові",
        'type' => 'strong', 
        'desc' => "Стандарт (6 пляшок): Розширена лінійка: додаємо імперський стаут з нотками кави, копчений раухбір та міцний портер. У комплекті — фірмовий бокал-пінта.",
        'price' => "1 250 грн",
        'abv' => "7.0% - 10.0%",
        'img' => "img/box1.jpg"
    ],
    [
        'id' => 2,
        'title' => "Вишуканій леді",
        'type' => 'light', 
        'desc' => "Стандарт (6 пляшок): Додаємо вишневий крік, легкий цитрусовий APA та яблучний сидр прямого віджиму. Елегантне оформлення з сухоцвітами.",
        'price' => "950 грн",
        'abv' => "3.4% - 7.6%",
        'img' => "img/box2.jpg"
    ],
    [
        'id' => 3,
        'title' => "Веселій компанії",
        'type' => 'all', 
        'desc' => "Стандарт (8 пляшок): Збільшений мікс для 2-3 друзів: різні стилі від гірких IPA до солодкуватих стаутів, щоб було про що посперечатися під час дегустації.",
        'price' => "1 100 грн",
        'abv' => "4.2% - 7.5%",
        'img' => "img/box3.jpg"
    ],
    [
        'id' => 4,
        'title' => "Справжньому чоловікові",
        'type' => 'strong',
        'desc' => "Октоберфест (12 пляшок): Повноцінна дегустація! Всі види міцного крафту, включно з лімітованими серіями, витриманими в бочках, та великий набір м'ясних снеків.",
        'price' => "2 400 грн",
        'abv' => "6.0% до 12.0%",
        'img' => "img/box4.jpg"
    ],
    [
        'id' => 5,
        'title' => "Вишуканій леді",
        'type' => 'light',
        'desc' => "Октоберфест (12 пляшок): Справжній сад ароматів: усі види фруктових елів, ігристі напої на основі меду (медовухи) та набір крафтових сирів і горішків.",
        'price' => "2 100 грн",
        'abv' => "3.5% до 7.0%",
        'img' => "img/box5.jpg"
    ],
    [
        'id' => 6,
        'title' => "Веселій компанії",
        'type' => 'all',
        'desc' => "Октоберфест (24 пляшки + атрибутика): Гігантський бокс для великої тусовки! Повний асортимент броварні, фірмові підставки під бокали (костери) та велика пачка крафтових чіпсів.",
        'price' => "3 200 грн",
        'abv' => "4.0% - 10.0%",
        'img' => "img/box6.jpg"
    ]
];

$randomKey = array_rand($products);
$promoProduct = $products[$randomKey];

$filter = isset($_GET['category']) ? $_GET['category'] : 'all';
$filteredProducts = [];

foreach ($products as $p) {
    if ($filter === 'all' || $p['type'] === $filter) {
        $filteredProducts[] = $p;
    }
}
?>

<!doctype html>
<html lang="uk">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Buzz - Твій гід у світі крафтового пива</title>
    <link rel="stylesheet" href="style.css" />
    <link
      href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
  </head>
  <section class="promo-section">
      <div class="container">
        <div class="promo-badge">🔥 Пропозиція дня</div>
        <div class="promo-card">
          <div class="promo-img-wrap">
            <img src="<?php echo $promoProduct['img']; ?>" alt="<?php echo $promoProduct['title']; ?>">
          </div>
          <div class="promo-info">
            <h2>🎉 Лише сьогодні: бокс «<?php echo $promoProduct['title']; ?>»</h2>
            <p><?php echo $promoProduct['desc']; ?></p>
            <div class="promo-footer">
              <span class="old-price">Замість <?php echo $promoProduct['price']; ?></span>
              <span class="new-price">🔥 Ексклюзив: -15% для тебе!</span>
              <span class="promo-abv">Міцність: <?php echo $promoProduct['abv']; ?></span>
            </div>
            <a href="#subscribe" class="btn btn-orange-solid" style="margin-top: 15px;">Забронювати за знижкою ➔</a>
          </div>
        </div>
      </div>
    </section>
  <body>
    <nav class="navbar">
      <div class="logo">B</div>

      <div class="burger" id="burger">
        <span class="line"></span>
        <span class="line"></span>
        <span class="line"></span>
      </div>

      <ul class="nav-links" id="nav-links">
        <li><a href="#">Посилання</a></li>
        <li><a href="#">Про нас</a></li>
        <li><a href="#">Доставка та оплата</a></li>
        <li><a href="#">Набори</a></li>
        <li><a href="#">Блог</a></li>
        <li><a href="#">Сервіс</a></li>
      </ul>
      <a href="#" class="btn btn-primary contact-btn">Contact</a>
    </nav>

    <header class="hero">
      <div class="hero-content">
        <h1>Привіт, ми — Buzz! Твій гід у світі крафтового пива</h1>
        <p>
          "Buzz" — це не про алкоголь, це про культуру споживання та мистецтво
          подарунку. Назва походить від англійського слова, що означає приємний
          гомін дружньої компанії та легке піднесення від першого ковтка
          якісного напою.
        </p>
        <div class="stats-grid">
          <div class="stat-box">
            <span class="stat-title">50+ сортів у</span>
            <span class="stat-desc">асортименті</span>
          </div>
          <div class="stat-box">
            <span class="stat-title">6+ видів</span>
            <span class="stat-desc">наборів</span>
          </div>
          <div class="stat-box">
            <span class="stat-title">500+ задоволених</span>
            <span class="stat-desc">гурманів</span>
          </div>
        </div>
      </div>
    </header>

    <section class="founder-wrapper">
      <div class="founder-card">
        <div class="founder-image">
          <img src="img/founder.jpg" alt="Тетяна - провідниця у світ крафту" />
        </div>
        <div class="founder-info">
          <h2>Тетяна — Ваша провідниця у світ крафту</h2>
          <p>
            Як директор компанії "Buzz", я особисто відповідаю за кожну пляшку у
            вашому наборі. Моя мета — не просто продати пиво, а створити
            досконалий гастрономічний досвід. Ми ретельно відбираємо локальні
            броварні та тестуємо сотні сортів, щоб ви могли насолодитися
            справжньою якістю та унікальністю.
          </p>
          <div class="founder-actions">
            <a href="#" class="btn btn-primary">Наші бокси</a>
            <a href="#" class="btn btn-outline">Умови доставки</a>
          </div>
        </div>
      </div>
    </section>

    <section class="how-it-works">
      <div class="container steps-container">
        <div class="steps-text">
          <h2>Як ми працюємо</h2>
          <p>
            Ми не просто доставляємо напій, ми дбаємо про культуру крафтового
            споживання. Наш процес побудований так, щоб кожен сорт пива потрапив
            до вашого келиха у первісному вигляді: зі збереженим ароматом,
            правильною температурою та автентичним смаком, який задумав бровар.
          </p>
        </div>
        <div class="steps-grid">
          <div class="step-card">
            <div class="icon">📋</div>
            <h3>1. Пакування</h3>
            <p>Вишукано оформлюємо в наші фірмові бокси</p>
          </div>
          <div class="step-card">
            <div class="icon">📈</div>
            <h3>2. Формування</h3>
            <p>Створюємо ідеальне поєднання за міцністю та смаком</p>
          </div>
          <div class="step-card">
            <div class="icon">✏️</div>
            <h3>3. Відбір</h3>
            <p>Вибираємо кращі сорти пива</p>
          </div>
          <div class="step-card">
            <div class="icon">💻</div>
            <h3>4. Доставка</h3>
            <p>Відправляємо бокс, щоб він був у вас вчасно</p>
          </div>
        </div>
      </div>
    </section>

    <section class="boxes-collection">
      <div class="container">
        <div class="section-header">
          <h2>Колекція Подарункових Боксів</h2>
          <p>
            Авторські сети крафту, зібрані за характером, смаком та настроєм<br />відкривайте
            нові грані крафтового мистецтва у кожному наборі
          </p>
        </div>

        <div class="filter-buttons">
          <a href="index.php?category=all#boxes" class="filter-btn <?php echo $filter === 'all' ? 'active' : ''; ?>">Усі сети</a>
          <a href="index.php?category=strong#boxes" class="filter-btn <?php echo $filter === 'strong' ? 'active' : ''; ?>">💪 Міцні (7%+)</a>
          <a href="index.php?category=light#boxes" class="filter-btn <?php echo $filter === 'light' ? 'active' : ''; ?>">🍓 Легкі та Фруктові</a>
        </div>

        <div class="products-grid" id="boxes">
          <?php if (empty($filteredProducts)): ?>
            <p>Наразі товарів у цій категорії немає.</p>
          <?php else: ?>
            <?php foreach ($filteredProducts as $product): ?>
              <div class="product-card">
                <img src="<?php echo $product['img']; ?>" alt="<?php echo $product['title']; ?>" />
                <div class="product-info">
                  <div class="info-top">
                    <h3><?php echo $product['title']; ?></h3>
                    <p><?php echo $product['desc']; ?></p>
                  </div>
                  <div class="card-footer">
                    <div class="price"><?php echo $product['price']; ?></div>
                    <div class="action-row">
                      <a href="#" class="btn-add" onclick="alert('Товар додано в кошик!'); return false;">Додати в кошик ➔</a>
                      <span class="abv"><?php echo $product['abv']; ?></span>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <div class="view-all-wrapper">
          <a href="#" class="btn btn-orange-solid">Переглянути усі набори</a>
        </div>

        <p class="warning-text">
          Надмірне споживання алкоголю шкідливе для вашого здоров'я. Продаж
          тільки особам від 18 років
        </p>
      </div>
    </section>

    <section class="special-event">
      <div class="container event-content">
        <h2>Маєте особливу подію?</h2>
        <p>
          Організовуєте вечірку, корпоратив чи весілля? Ми допоможемо підібрати
          індивідуальну карту напоїв та розрахуємо потрібну кількість під ваш
          бюджет
        </p>
        <a href="#" class="btn btn-brown">Отримати консультацію ➔</a>
      </div>
    </section>
    <div class="carousel-dots">
          <span class="dot active"></span>
          <span class="dot"></span>
          <span class="dot"></span>
        </div>
      </div>
    </section>

    <section class="subscription-section" id="subscribe">
      <div class="container">
        <div class="subscription-wrap">
          <h3>Отримай персональний гід-каталог крафту</h3>
          <p>Залиш свої контакти, і ми надішлемо тобі ексклюзивну добірку боксів та індивідуальну знижку!</p>
          
          <form id="subscriptionForm" novalidate>
            <div class="form-group">
              <input type="text" id="subName" name="name" placeholder="Твоє ім'я" autocomplete="off">
              <span class="error-msg" id="nameError"></span>
            </div>
            <div class="form-group">
              <input type="email" id="subEmail" name="email" placeholder="Твій Email" autocomplete="off">
              <span class="error-msg" id="emailError"></span>
            </div>
            <button type="submit" class="btn btn-primary" id="subBtn">Підписатися</button>
          </form>
          <div id="formResponseMessage" class="form-response"></div>
        </div>
      </div>
    </section>

    <?php include 'footer.php'; ?>
    <script src="main.js"></script>
  </body>
</html>

    <section class="blog-section">
      <div class="container">
        <div class="section-header">
          <h2>Гід у світі крафту</h2>
          <p>Все про світ крафту: від порад сомельє до секретів броваріння</p>
        </div>

        <div class="blog-grid">
          <div class="blog-card">
            <img src="img/blog1.jpg" alt="Дегустація крафту" />
            <div class="blog-info">
              <span class="blog-meta">22 Oct, 2020 / 246 Comments</span>
              <h3>Як правильно дегустувати крафт: поради від сомельє Buzz</h3>
            </div>
          </div>
          <div class="blog-card">
            <img src="img/blog2.jpg" alt="Закуски до пива" />
            <div class="blog-info">
              <span class="blog-meta">22 Oct, 2020 / 246 Comments</span>
              <h3>Топ-5 закусок, що ідеально пасують до темного стауту</h3>
            </div>
          </div>
          <div class="blog-card">
            <img src="img/blog3.jpg" alt="Склянка для пива" />
            <div class="blog-info">
              <span class="blog-meta">22 Oct, 2020 / 246 Comments</span>
              <h3>Чому склянка має значення? Обираємо келих для IPA</h3>
            </div>
          </div>
          <div class="blog-card">
            <img src="img/blog4.jpg" alt="Історія броварні" />
            <div class="blog-info">
              <span class="blog-meta">22 Oct, 2020 / 246 Comments</span>
              <h3>Історія однієї броварні: як створювався наш хіт сезону</h3>
            </div>
          </div>
        </div>

        <div class="carousel-dots" style="margin-top: 40px">
          <span class="dot active"></span>
          <span class="dot"></span>
          <span class="dot"></span>
        </div>
        <p class="warning-text no-border">
          Надмірне споживання алкоголю шкідливе для вашого здоров'я. Продаж
          тільки особам від 18 років
        </p>
      </div>
    </section>

    <section class="advantages-section">
      <div class="container advantages-container">
        <div class="advantages-text">
          <h2>Наші переваги</h2>
          <p class="subtitle">Чому обирають Buzz?</p>
          <p class="desc">
            Ми перетворили звичайну доставку на справжню гастрономічну пригоду,
            поєднавши глибоку пристрасть до крафтового мистецтва з бездоганним
            сервісом преміумкласу. Кожен наш бокс — це не просто набір пляшок, а
            ретельно вибудувана концепція: від прямої співпраці з кращими
            незалежними броварнями України до контролю температури при доставці
            та естетичного пакування, що створює атмосферу свята з першої
            секунди. Ми дбаємо про ваш комфорт та враження, залишаючи за вами
            лише найприємніше — вибір свого ідеального смаку.
          </p>
          <a href="#" class="btn btn-orange-solid">Обрати набір!</a>
        </div>
        <div class="advantages-cards">
          <div class="adv-card">
            <h3>Безкомпромісна свіжість</h3>
            <p>
              Ми не визнаємо компромісів у якості. Кожна пляшка в наборі
              потрапляє до нас безпосередньо з локальних броварень, оминаючи
              довгі полиці супермаркетів. Ви відчуєте той самий смак, який
              задумав бровар у момент першого розливу.
            </p>
          </div>
          <div class="adv-card">
            <h3>Культура правильного градуса</h3>
            <p>
              Крафт — це живий організм. Ми забезпечуємо професійну холодову
              логістику на кожному етапі. Від камер зберігання до ваших дверей
              напої подорожують у термобоксах, щоб зберегти складний профіль
              хмелю та ідеальну карбонізацію.
            </p>
          </div>
          <div class="adv-card">
            <h3>Естетика подарунка</h3>
            <p>
              За кожним набором стоїть глибока аналітика смаків. Ми дегустуємо
              сотні сортів, щоб відібрати лише ті, що мають характер. Ваш бокс —
              це збалансована подорож від м'яких солодових нот до яскравих
              хмелевих вибухів.
            </p>
          </div>
        </div>
      </div>
    </section>

    <section class="testimonials">
      <div class="container text-center">
        <h2 class="happy-title">Happy Clients</h2>
        <p class="happy-subtitle">З ким ми створюємо культуру</p>

        <div class="partners-logos">
          <span>Varvar</span>
          <span>Underwood</span>
          <span>Pravda</span>
          <span>Rebrew</span>
          <span>2085</span>
        </div>

        <h3 class="reviews-title">Відгуки</h3>

        <div class="review-content">
          <p>
            Відгук №1: «Замовляв бокс "Октоберфест" для великої компанії.
            Доставили вчасно, пиво було ідеальної температури. Найбільше вразив
            вибір темних сортів. Рекомендую!» — Максим, Київ.
          </p>
          <br />
          <p>
            Відгук №2: «Набір "Вишуканій леді" став ідеальним подарунком для
            подруги. Пакування дуже стильне, навіть не потрібно було нічого
            додавати. Дуже дякую за сервіс!» — Валерія, Одеса.
          </p>
        </div>

        <div class="review-author">
          <h4>Esther Howard</h4>
          <p>Managing Director, ABC company</p>
        </div>
        <div class="carousel-dots">
          <span class="dot active"></span>
          <span class="dot"></span>
          <span class="dot"></span>
        </div>
      </div>
    </section>
    
    <?php include 'footer.php'; ?>
    <script src="main.js"></script>
  </body>
</html>
