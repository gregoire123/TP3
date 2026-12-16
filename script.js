document.addEventListener("DOMContentLoaded", () => {
  const gallery = document.querySelector(".photo-gallery");
  if (!gallery) return;

  // Si tu n'as pas mis de .gallery-grid dans ton HTML, on en crée un automatiquement
  let grid = gallery.querySelector(".gallery-grid");
  if (!grid) {
    grid = document.createElement("div");
    grid.className = "gallery-grid";
    const images = Array.from(gallery.querySelectorAll("img"));
    images.forEach(img => grid.appendChild(img));
    gallery.appendChild(grid);
  }

  // Transformation de chaque <img> en flashcard
  const images = Array.from(grid.querySelectorAll("img"));
  images.forEach((img) => {
    const card = document.createElement("div");
    card.className = "flashcard";

    const inner = document.createElement("div");
    inner.className = "flashcard-inner";

    const front = document.createElement("div");
    front.className = "flashcard-front";

    const back = document.createElement("div");
    back.className = "flashcard-back";
    back.textContent = img.alt || "Aucune description";

    // On insère la carte à la place de l'image, puis on déplace l'image dedans
    img.parentNode.insertBefore(card, img);
    front.appendChild(img);
    inner.appendChild(front);
    inner.appendChild(back);
    card.appendChild(inner);

    // Bascule au clic
    card.addEventListener("click", () => {
      card.classList.toggle("is-flipped");
    });
  });
});
