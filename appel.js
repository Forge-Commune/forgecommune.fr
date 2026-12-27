// Envoie le formulaire sans quitter la page. Sans JavaScript, il part
// normalement vers contact.php, qui affiche sa propre réponse.
(() => {
  const form = document.getElementById("form-interet");
  if (!form) return;
  const etat = document.getElementById("form-etat");
  const bouton = form.querySelector("button[type=submit]");
  const secours =
    "L'envoi a échoué. Votre texte est toujours là : réessayez, " +
    "ou écrivez à contact@forgecommune.fr.";

  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    if (bouton.disabled) return;
    bouton.disabled = true;
    etat.textContent = "Envoi en cours…";
    try {
      const reponse = await fetch(form.action, {
        method: "POST",
        body: new FormData(form),
        headers: { Accept: "application/json" },
        signal: AbortSignal.timeout(20000),
      });
      const { ok, message } = await reponse.json();
      etat.textContent = message;
      if (ok) form.reset();
    } catch {
      etat.textContent = secours;
    } finally {
      bouton.disabled = false;
    }
  });

  // Les panneaux de l'appel cochent le rôle correspondant.
  document.querySelectorAll("a[data-role]").forEach((lien) => {
    lien.addEventListener("click", () => {
      const choix = form.querySelector(`input[value="${lien.dataset.role}"]`);
      if (choix) choix.checked = true;
    });
  });
})();
