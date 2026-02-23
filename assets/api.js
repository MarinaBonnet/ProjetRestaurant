const ratio = 0.1;
const options = {
  root: null,
  rootMargin: "0px",
  threshold: ratio,
};

const handleIntersect = function (entries, observer) {
  entries.forEach((entry) => {
    if (entry.isIntersectionRatio >= ratio) {
      entry.target.classList.add("reveal-visible");
      observer.unobserve(entry.target);
    }
  });
};

const observer = new IntersectionObserver(handleIntersect, options);
document.querySelectorAll('[class*="reveal"]').forEach(function (r) {
  observer.observe(r);
});

const burger = document.querySelector(".burger");
const mobileNav = document.querySelector(".mobile-nav");

burger.addEventListener("click", () => {
  burger.classList.toggle("open");
  mobileNav.classList.toggle("open");
});

const form = document.querySelector("form");
if (form) {
  document.querySelector("form").addEventListener("submit", function (e) {
    const fullname = document
      .querySelector("input[name='fullname']")
      .value.trim();
    const email = document.querySelector("input[name='email']").value.trim();
    const date = document.querySelector("input[name='date_resa']").value;
    const time = document.querySelector("input[name='time_resa']").value;
    const persons = document.querySelector("input[name='persons']").value;
    const message = document
      .querySelector("textarea[name='messages']")
      .value.trim();

    // Vérification du nom (lettres, espaces, tirets)
    const nameRegex = /^[A-Za-zÀ-ÖØ-öø-ÿ\s'-]{2,50}$/;

    if (!nameRegex.test(fullname)) {
      e.preventDefault();
      alert("Veuillez entrer un nom valide.");
      return;
    }

    // Vérification email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailRegex.test(email)) {
      e.preventDefault();
      alert("Veuillez entrer un email valide.");
      return;
    }

    // Vérification date
    if (!date) {
      e.preventDefault();
      alert("Veuillez choisir une date.");
      return;
    }

    // Vérification heure
    if (!time) {
      e.preventDefault();
      alert("Veuillez choisir une heure.");
      return;
    }

    // Vérification nombre de personnes
    if (persons <= 0) {
      e.preventDefault();
      alert("Le nombre de personnes doit être supérieur à 0.");
      return;
    }

    // Vérification message (pas obligatoire mais sécurisé)
    const forbidden = /<|>|script|SELECT|INSERT|DELETE|UPDATE|DROP|--/i;

    if (forbidden.test(message)) {
      e.preventDefault();
      alert("Votre message contient des caractères interdits.");
      return;
    }
  });
}
/*Ce que ça bloque :
noms invalides

emails incorrects

caractères dangereux

tentatives d’injection HTML/JS/SQL

champs vides*/
