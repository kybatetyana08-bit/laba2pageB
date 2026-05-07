// Знаходимо бургер і саме меню за їхніми ID
const burger = document.getElementById("burger");
const navLinks = document.getElementById("nav-links");

// Коли клікаємо на бургер...
burger.addEventListener("click", () => {
  // ...додаємо або забираємо клас 'active' у меню
  navLinks.classList.toggle("active");
  // Також додаємо клас бургеру, щоб можна було зробити з нього хрестик
  burger.classList.toggle("active");
});
