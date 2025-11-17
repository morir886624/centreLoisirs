// gestion du bouton menu tablette
document.getElementById("menu-button").addEventListener("click", function() {
  const menu = document.getElementById("nav-menu");
  const icon = document.getElementById("menu-icon");

  menu.classList.toggle("active");
  icon.textContent = menu.classList.contains("active") ? "close" : "menu";
});