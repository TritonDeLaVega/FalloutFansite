// === METTRE À JOUR L'HORLOGE DYNAMIQUEMENT ===
function updateDateTime() {
    const now = new Date();
    const formattedDate = now.toLocaleDateString();
    const formattedTime = now.toLocaleTimeString();
    document.getElementById("datetime").innerText = `Nous sommes le ${formattedDate} et il est ${formattedTime}.`;
}
setInterval(updateDateTime, 1000);
updateDateTime();
