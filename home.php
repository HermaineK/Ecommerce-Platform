<?php
session_start();
include_once 'includes/session_check.php';
include_once 'includes/db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>YouthConnect | Home</title>
  <link rel="stylesheet" href="assets/css/home.css">
</head>
<body>

  <!-- Sidebar -->
  <div id="sidebar" class="sidebar">
    <button id="closeSidebar" class="close-btn">✖</button>
    <h3 class="lang-label" data-key="menu">Menu</h3>
    <ul>
      <li><a class="lang-label" data-key="profile" href="profile.php">Profile</a></li>
      <li><a class="lang-label" data-key="resources" href="learn.php">Resources & Learning</a></li>
      <li><a class="lang-label" data-key="favourites" href="wishlist.php">Favourites</a></li>
      <li><a class="lang-label" data-key="history" href="cart.php">Get / Buy History</a></li>
    </ul>
    <div class="lang-selector">
      <label for="lang" class="lang-label" data-key="select-lang">Language:</label>
      <select id="lang">
        <option value="en">English</option>
        <option value="af">Afrikaans</option>
        <option value="kj">Oshiwambo</option>
        <option value="hz">Herero</option>
      </select>
    </div>
  </div>

  <!-- Header -->
  <header class="header">
    <button id="openSidebar" class="sidebar-btn">☰</button>
    <div class="search-container">
      <input type="text" placeholder="Search products or services..." class="search-bar">
    </div>
    <a href="store_redirect.php" class="store-btn">🏬 <span class="lang-label" data-key="store">Store</span></a>
  </header>

  <!-- Categories Dropdown -->
  <div class="categories">
    <button class="dropdown-btn lang-label" data-key="categories">Categories ▼</button>
    <div class="dropdown-content">
      <a href="#" class="lang-label" data-key="tech">Tech</a>
      <a href="#" class="lang-label" data-key="books">Books</a>
      <a href="#" class="lang-label" data-key="fashion">Fashion</a>
      <a href="#" class="lang-label" data-key="art">Art</a>
      <a href="#" class="lang-label" data-key="sports">Sports</a>
    </div>
  </div>

  <!-- Featured Products -->
  <section class="featured-products">
    <h2 class="lang-label" data-key="featured">Featured Interests</h2>
    <div class="product-scroll">
      <!-- Product Cards -->
      <div class="product-card">
        <img src="assets/img/wireless_hp.png" alt="Wireless Headphones">
        <p class="lang-label" data-key="wireless-headphones">Wireless Headphones</p>
        <form action="checkout.php" method="get">
          <input type="hidden" name="product_id" value="1">
          <button type="submit" class="buy-btn lang-label" data-key="buy">Buy</button>
        </form>
      </div>

      <div class="product-card">
        <img src="assets/img/hoodie.png" alt="Custom Hoodie">
        <p class="lang-label" data-key="custom-hoodie">Custom Hoodie</p>
        <form action="checkout.php" method="get">
          <input type="hidden" name="product_id" value="2">
          <button type="submit" class="buy-btn lang-label" data-key="buy">Buy</button>
        </form>
      </div>

      <div class="product-card">
        <img src="assets/img/sports_shoes.png" alt="Sports Shoes">
        <p class="lang-label" data-key="sports-shoes">Sports Shoes</p>
        <form action="checkout.php" method="get">
          <input type="hidden" name="product_id" value="3">
          <button type="submit" class="buy-btn lang-label" data-key="buy">Buy</button>
        </form>
      </div>

      <div class="product-card">
        <img src="assets/img/paintings.png" alt="Art Painting">
        <p class="lang-label" data-key="art-painting">Art Painting</p>
        <form action="checkout.php" method="get">
          <input type="hidden" name="product_id" value="4">
          <button type="submit" class="buy-btn lang-label" data-key="buy">Buy</button>
        </form>
      </div>

      <div class="product-card">
        <img src="assets/img/smart_watch.png" alt="Smart Watch">
        <p class="lang-label" data-key="smart-watch">Smart Watch</p>
        <form action="checkout.php" method="get">
          <input type="hidden" name="product_id" value="5">
          <button type="submit" class="buy-btn lang-label" data-key="buy">Buy</button>
        </form>
      </div>

      <div class="product-card">
        <img src="assets/img/books.png" alt="Book Bundle">
        <p class="lang-label" data-key="book-bundle">Book Bundle</p>
        <form action="checkout.php" method="get">
          <input type="hidden" name="product_id" value="6">
          <button type="submit" class="buy-btn lang-label" data-key="buy">Buy</button>
        </form>
      </div>
    </div>
  </section>

  <!-- Recommended Products -->
  <section class="recommended-products">
    <h2 class="lang-label" data-key="recommended">Recommended for You</h2>
    <div class="product-scroll">
      <div class="product-card">
        <img src="assets/img/wallet.png" alt="Leather Wallet">
        <p class="lang-label" data-key="leather-wallet">Leather Wallet</p>
      </div>
      <div class="product-card">
        <img src="assets/img/mouse.png" alt="Gaming Mouse">
        <p class="lang-label" data-key="gaming-mouse">Gaming Mouse</p>
      </div>
      <div class="product-card">
        <img src="assets/img/fitness_tracker.png" alt="Fitness Tracker">
        <p class="lang-label" data-key="fitness-tracker">Fitness Tracker</p>
      </div>
      <div class="product-card">
        <img src="assets/img/lamp.png" alt="Decor Lamp">
        <p class="lang-label" data-key="decor-lamp">Decor Lamp</p>
      </div>
      <div class="product-card">
        <img src="assets/img/necklace.png" alt="Handmade Necklace">
        <p class="lang-label" data-key="handmade-necklace">Handmade Necklace</p>
      </div>
      <div class="product-card">
        <img src="assets/img/keyboard.png" alt="Wireless Keyboard">
        <p class="lang-label" data-key="wireless-keyboard">Wireless Keyboard</p>
      </div>
    </div>
  </section>

  <!-- Bottom Navbar -->
  <nav class="bottom-nav">
    <a href="home.php" class="nav-item lang-label" data-key="home">🏠<br>Home</a>
    <a href="learn.php" class="nav-item lang-label" data-key="resources">📘<br>Resources</a>
    <a href="wishlist.php" class="nav-item lang-label" data-key="favourites">❤️<br>Favourites</a>
    <a href="cart.php" class="nav-item lang-label" data-key="history">🛍️<br>History</a>
    <a href="profile.php" class="nav-item lang-label" data-key="profile">👤<br>Profile</a>
  </nav>

  <!-- Language Switch JS -->
 <script>
document.addEventListener('DOMContentLoaded', () => {
  // Sidebar functionality
  const sidebar = document.getElementById('sidebar');
  const openBtn = document.getElementById('openSidebar');
  const closeBtn = document.getElementById('closeSidebar');

  openBtn.addEventListener('click', () => {
    sidebar.classList.add('open');
  });

  closeBtn.addEventListener('click', () => {
    sidebar.classList.remove('open');
  });

  // Language switch
  const languageSelect = document.getElementById('lang');
  const labels = document.querySelectorAll('.lang-label');

  const translations = {
    en: {
      menu: 'Menu',
      profile: 'Profile',
      resources: 'Resources & Learning',
      favourites: 'Favourites',
      history: 'Get / Buy History',
      select-lang: 'Language:',
      store: 'Store',
      categories: 'Categories ▼',
      tech: 'Tech',
      books: 'Books',
      fashion: 'Fashion',
      art: 'Art',
      sports: 'Sports',
      featured: 'Featured Interests',
      'wireless-headphones': 'Wireless Headphones',
      'custom-hoodie': 'Custom Hoodie',
      'sports-shoes': 'Sports Shoes',
      'art-painting': 'Art Painting',
      'smart-watch': 'Smart Watch',
      'book-bundle': 'Book Bundle',
      recommended: 'Recommended for You',
      'leather-wallet': 'Leather Wallet',
      'gaming-mouse': 'Gaming Mouse',
      'fitness-tracker': 'Fitness Tracker',
      'decor-lamp': 'Decor Lamp',
      'handmade-necklace': 'Handmade Necklace',
      'wireless-keyboard': 'Wireless Keyboard',
      buy: 'Buy',
      home: 'Home'
    },
    af: {
      menu: 'Spyslys',
      profile: 'Profiel',
      resources: 'Hulpbronne & Leer',
      favourites: 'Gunstelinge',
      history: 'Kry / Koop Geskiedenis',
      select-lang: 'Taal:',
      store: 'Winkel',
      categories: 'Kategorieë ▼',
      tech: 'Tegnologie',
      books: 'Boeke',
      fashion: 'Mode',
      art: 'Kuns',
      sports: 'Sport',
      featured: 'Uitgeligte Belangstellings',
      'wireless-headphones': 'Draadlose Koptelefoon',
      'custom-hoodie': 'Pasgemaakte Hoodie',
      'sports-shoes': 'Sportsskoene',
      'art-painting': 'Kuns Skildery',
      'smart-watch': 'Slimhorlosie',
      'book-bundle': 'Boekpak',
      recommended: 'Aanbeveel Vir Jou',
      'leather-wallet': 'Leer Beursie',
      'gaming-mouse': 'Speelmuis',
      'fitness-tracker': 'Fiksheidsbande',
      'decor-lamp': 'Versier Lamp',
      'handmade-necklace': 'Handgemaakte Halsketting',
      'wireless-keyboard': 'Draadlose Sleutelbord',
      buy: 'Koop',
      home: 'Tuis'
    },
    kj: {
      menu: 'Omakulo',
      profile: 'Omukalo',
      resources: 'Ondjokelo',
      favourites: 'Okahalo',
      history: 'Okupya / Okuvanda',
      select-lang: 'Oshigwana:',
      store: 'Okawayo',
      categories: 'Oshinyalo ▼',
      tech: 'Teknolo',
      books: 'Oshivanda',
      fashion: 'Okupya',
      art: 'Oshikalo',
      sports: 'Okusport',
      featured: 'Okukwetha Okulandithwa',
      'wireless-headphones': 'Omukwasha Dhwireles',
      'custom-hoodie': 'Ohoodie yomuntu',
      'sports-shoes': 'Okuskoene',
      'art-painting': 'Okushikalo',
      'smart-watch': 'Okusmart horlo',
      'book-bundle': 'Okavanda',
      recommended: 'Okulandithwa',
      'leather-wallet': 'Okabeursie',
      'gaming-mouse': 'Okamuis',
      'fitness-tracker': 'Okafitness',
      'decor-lamp': 'Okalamp',
      'handmade-necklace': 'Okahalsketting',
      'wireless-keyboard': 'Okakeyboard',
      buy: 'Vanda',
      home: 'OkuTsha'
    },
    hz: {
      menu: 'Oshiro',
      profile: 'Omakalo',
      resources: 'Ondjokelo',
      favourites: 'Okahalo',
      history: 'Okuvanda / OkuTasha',
      select-lang: 'Oshigwana:',
      store: 'OmaWinkel',
      categories: 'Oshinyalo ▼',
      tech: 'Teknologie',
      books: 'Okavanda',
      fashion: 'Okupya',
      art: 'Oshikalo',
      sports: 'Okusport',
      featured: 'Okulandithwa',
      'wireless-headphones': 'Omukwasha Dhwireles',
      'custom-hoodie': 'Ohoodie yomuntu',
      'sports-shoes': 'Okuskoene',
      'art-painting': 'Okushikalo',
      'smart-watch': 'Okusmart horlo',
      'book-bundle': 'Okavanda',
      recommended: 'Okulandithwa',
      'leather-wallet': 'Okabeursie',
      'gaming-mouse': 'Okamuis',
      'fitness-tracker': 'Okafitness',
      'decor-lamp': 'Okalamp',
      'handmade-necklace': 'Okahalsketting',
      'wireless-keyboard': 'Okakeyboard',
      buy: 'Vanda',
      home: 'OkuTsha'
    }
  };

  function updateLanguage(lang) {
    labels.forEach(label => {
      const key = label.dataset.key;
      if (translations[lang][key]) {
        label.textContent = translations[lang][key];
      }
    });
  }

  languageSelect.addEventListener('change', () => {
    updateLanguage(languageSelect.value);
  });

  // Initialize language on load
  updateLanguage(languageSelect.value);
});
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const openBtn = document.getElementById('openSidebar');
    const closeBtn = document.getElementById('closeSidebar');

    // Open sidebar
    openBtn.addEventListener('click', () => {
        sidebar.style.left = '0';
    });

    // Close sidebar
    closeBtn.addEventListener('click', () => {
        sidebar.style.left = '-250px';
    });
});
</script>


</body>
</html>
