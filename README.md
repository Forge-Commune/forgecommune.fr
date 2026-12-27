# forgecommune.fr

Site internet de Forge Commune : une page de présentation statique (HTML +
CSS, sans dépendance ni étape de build).

| Fichier | Rôle |
|---|---|
| `index.html` | Page d'accueil : mission, fonctionnement, projets, principes, participer |
| `appel.js` | Formulaire de l'appel à intérêt : prépare un courriel, n'envoie rien au site |
| `partage.png` | Image affichée quand le lien est partagé (1200 × 630) |
| `mentions-legales.html` | Mentions légales (à compléter une fois l'association déclarée) |
| `style.css` | Styles : une affiche en quatre couleurs, la même palette de jour comme de nuit |
| `polices/` | Anybody et Familjen Grotesk, hébergées avec le site (licence SIL OFL) |
| `.htaccess` | Réglages pour o2switch : cache, en-têtes de sécurité, fichiers cachés bloqués |
| `favicon.svg` | Icône (enclume stylisée) |
| `CNAME` | Domaine pour GitHub Pages, à supprimer après le passage chez o2switch |

## Voir le site en local

```sh
python3 -m http.server 8000
# puis ouvrir http://localhost:8000
```

## Mise en ligne chez o2switch

Le site est aujourd'hui servi par GitHub Pages. Pour le déplacer :

1. Dans cPanel, ajouter `forgecommune.fr` aux domaines s'il n'y est pas, et
   noter sa « Racine du document ».
2. Y déposer le contenu du dépôt (télécharger le ZIP depuis GitHub, puis
   l'envoyer avec le gestionnaire de fichiers). Vérifier que `.htaccess`, un
   fichier caché, est bien là.
3. Dans la zone DNS du domaine, remplacer les quatre adresses `A` de
   `forgecommune.fr` (185.199.108.153 à 185.199.111.153, GitHub) par
   l'adresse IP de l'hébergement. **Ne pas toucher aux lignes `MX` et `mail`**,
   qui servent au courriel. Vérifier aussi `www`.
4. Une fois le DNS à jour, créer le certificat : *Sécurité → Let's Encrypt
   SSL → Générer*.
5. Quand `https://forgecommune.fr` répond, forcer HTTPS en suivant le
   [guide d'o2switch](https://faq.o2switch.fr/guides/webmastering/forcer-https/).
6. Désactiver GitHub Pages dans *Settings → Pages* et supprimer `CNAME`.

## À compléter

- [ ] Adresse `contact@forgecommune.fr` : à créer
- [ ] Mentions légales : responsable du site, siège, RNA, SIREN, directeur de publication
- [ ] Lien vers les statuts : à remettre dans le pied de page quand le dépôt
      `Documents` sera public
