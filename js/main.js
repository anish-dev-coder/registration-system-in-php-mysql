// get value by ids
const menu = document.getElementById("bar");
const navbar = document.querySelector(".navbar");

menu.onclick = () => {
  menu.classList.toggle("fa-times");
  navbar.classList.toggle("show");
  userbox.classList.remove("show");
};

const icon = document.getElementById("user");
const userbox = document.querySelector(".usericon");

icon.onclick = () => {
  userbox.classList.toggle("show");
  menu.classList.remove("fa-times");
  navbar.classList.remove("show");
};

window.onscroll = () => {
  menu.classList.remove("fa-times");
  navbar.classList.remove("show");
  userbox.classList.remove("show");
};
