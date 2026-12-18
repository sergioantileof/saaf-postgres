
"use strict";
(() => {
  window.addEventListener('scroll', stickyFn);
  var navbar = document.getElementById("sidebar");
  var sticky = navbar.offsetTop;
  function stickyFn() {
    if (window.pageYOffset >= 75) {
      navbar.classList.add("sticky-pin")
    } else {
      navbar.classList.remove("sticky-pin");
    }
  }
})();

// Se eliminó el listener de "unload": Chrome lo bloquea (aviso en la consola) y además
// stickyFn no existe fuera de la función de arriba, así que fallaba al salir de la página.
