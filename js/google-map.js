/**
 * google-map.js — versión limpia sin dependencia de Google Maps API
 * ---------------------------------------------------------------
 * - Evita errores "InvalidKeyMapError", "Map: Expected mapDiv..." y warnings async
 * - Crea un marcador de mapa simulado con estilo visual (sin requerir API Key)
 * - Compatible con todas las páginas (no rompe si no hay <div id="map">)
 */

document.addEventListener("DOMContentLoaded", function () {
  const mapDiv = document.getElementById("map");

  // Si no hay div con id="map", no hacer nada
  if (!mapDiv) return;

  // Simulación visual del mapa (sin usar la API de Google)
  mapDiv.style.width = "100%";
  mapDiv.style.height = "400px";
  mapDiv.style.border = "2px solid #007bff";
  mapDiv.style.borderRadius = "8px";
  mapDiv.style.background =
    "linear-gradient(135deg, #cfe9ff 25%, #ffffff 25%, #ffffff 50%, #cfe9ff 50%, #cfe9ff 75%, #ffffff 75%, #ffffff 100%)";
  mapDiv.style.backgroundSize = "40px 40px";
  mapDiv.style.display = "flex";
  mapDiv.style.alignItems = "center";
  mapDiv.style.justifyContent = "center";
  mapDiv.style.color = "#007bff";
  mapDiv.style.fontSize = "1.1rem";
  mapDiv.style.fontFamily = "Poppins, sans-serif";

  // Mensaje en el centro del mapa
  mapDiv.textContent = "Map preview disabled (no API key)";
});
