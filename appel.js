// Prépare un courriel à partir du formulaire. Rien n'est envoyé par le site :
// la personne relit et envoie depuis sa propre messagerie.
(() => {
  const form = document.getElementById("form-interet");
  if (!form) return;
  const etat = document.getElementById("form-etat");
  const adresse = "contact@forgecommune.fr";

  const composer = () => {
    const data = new FormData(form);
    const roles = data.getAll("role");
    const nom = data.get("nom").trim();
    const lignes = [
      `Nom : ${nom}`,
      `Je souhaite : ${roles.join(", ") || "à préciser"}`,
      `Disponibilité : ${data.get("temps")}`,
      "",
      data.get("message").trim(),
    ];
    return { sujet: `Appel à intérêt : ${nom}`, corps: lignes.join("\n") };
  };

  form.addEventListener("submit", (event) => {
    event.preventDefault();
    const { sujet, corps } = composer();
    // RFC 6068 : les sauts de ligne d'un mailto s'écrivent %0D%0A.
    const corpsEncode = encodeURIComponent(corps.replace(/\r?\n/g, "\r\n"));
    window.location.href =
      `mailto:${adresse}?subject=${encodeURIComponent(sujet)}&body=${corpsEncode}`;
    etat.textContent =
      "Votre messagerie devrait s'ouvrir : relisez, puis envoyez. " +
      `Si rien ne s'ouvre, copiez le message et envoyez-le à ${adresse}.`;
  });

  const copier = document.getElementById("form-copier");
  copier.hidden = false;
  copier.addEventListener("click", async () => {
    if (!form.reportValidity()) return;
    const { corps } = composer();
    try {
      await navigator.clipboard.writeText(corps);
      etat.textContent = `Message copié. Envoyez-le à ${adresse}.`;
    } catch {
      // Le presse-papiers est refusé hors HTTPS : on affiche le texte.
      const texte = document.getElementById("form-texte");
      texte.value = corps;
      texte.hidden = false;
      texte.focus();
      texte.select();
      etat.textContent = `Copiez le texte ci-dessous et envoyez-le à ${adresse}.`;
    }
  });

  // Les cartes « Qui cherchons-nous » cochent le rôle correspondant.
  document.querySelectorAll("a[data-role]").forEach((lien) => {
    lien.addEventListener("click", () => {
      const choix = form.querySelector(`input[value="${lien.dataset.role}"]`);
      if (choix) choix.checked = true;
    });
  });
})();
