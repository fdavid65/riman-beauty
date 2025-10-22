document.addEventListener('DOMContentLoaded', function() {
  AOS.init({
    duration: 800, // Az animációk hossza (milliszekundumban)
    once: true,    // Az animáció csak egyszer fusson le
    offset: 100    // Mennyivel az elem megjelenése előtt induljon az animáció (pixelben)
  });
});