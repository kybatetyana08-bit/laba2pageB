
const burger = document.getElementById("burger");
const navLinks = document.getElementById("nav-links");


burger.addEventListener("click", () => {

  navLinks.classList.toggle("active");
 
  burger.classList.toggle("active");
});

const subForm = document.getElementById("subscriptionForm");
if (subForm) {
  subForm.addEventListener("submit", async function(e) {
    e.preventDefault();

    document.getElementById("nameError").textContent = "";
    document.getElementById("emailError").textContent = "";
    const responseBox = document.getElementById("formResponseMessage");
    responseBox.textContent = "";
    responseBox.className = "form-response";

    const nameInput = document.getElementById("subName").value.trim();
    const emailInput = document.getElementById("subEmail").value.trim();
    let isValid = true;

    if (!nameInput) {
      document.getElementById("nameError").textContent = "Будь ласка, вкажіть ваше ім'я.";
      isValid = false;
    }
    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailInput) {
      document.getElementById("emailError").textContent = "Будь ласка, вкажіть ваш email.";
      isValid = false;
    } else if (!emailRegex.test(emailInput)) {
      document.getElementById("emailError").textContent = "Некоректний формат email-адреси.";
      isValid = false;
    }

    if (!isValid) return;

    const btn = document.getElementById("subBtn");
    btn.disabled = true;
    btn.textContent = "Обробка...";

    try {
    
      const response = await fetch("subscriptions.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ name: nameInput, email: emailInput })
      });

      const result = await response.json();

      if (result.success) {
        responseBox.textContent = result.message;
        responseBox.classList.add("success");
        subForm.reset();
      } else {
        responseBox.textContent = result.message;
        responseBox.classList.add("error");
      }
    } catch (error) {
      responseBox.textContent = "Помилка з'єднання з сервером. Спробуйте пізніше.";
      responseBox.classList.add("error");
    } finally {
      btn.disabled = false;
      btn.textContent = "Підписатися";
    }
  });
}