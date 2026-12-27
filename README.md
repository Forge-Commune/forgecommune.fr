# forgecommune.fr

Site internet de Forge Commune : une page de présentation statique (HTML +
CSS, plus un petit script PHP pour le formulaire, sans étape de build).

| Fichier | Rôle |
|---|---|
| `index.html` | Page d'accueil : mission, fonctionnement, projets, principes, participer |
| `appel.js` | Formulaire de l'appel à intérêt : envoi sans quitter la page |
| `contact.php` | Reçoit le formulaire et l'envoie à `contact@forgecommune.fr` (PHP 8.1 ou plus) |
| `partage.png` | Image affichée quand le lien est partagé (1200 × 630) |
| `mentions-legales.html` | Mentions légales (à compléter une fois l'association déclarée) |
| `style.css` | Styles : une affiche en quatre couleurs, la même palette de jour comme de nuit |
| `polices/` | Anybody et Familjen Grotesk, hébergées avec le site (licence SIL OFL) |
| `.htaccess` | Réglages pour o2switch : cache, en-têtes de sécurité, fichiers cachés bloqués |
| `favicon.svg` | Icône (enclume stylisée) |
| `CNAME` | Domaine pour GitHub Pages, à supprimer après le passage chez o2switch |

## Voir le site en local

```sh
php -S localhost:8000
# puis ouvrir http://localhost:8000
```

## Mise en ligne chez o2switch

Le site est encore servi par GitHub Pages. Tout se fait dans cPanel.

1. **Adresse de contact** : *Comptes de messagerie*, créer
   `contact@forgecommune.fr`.
2. **Dossier du site** : *Domaines configurés*, noter la racine des documents
   de `forgecommune.fr`. Ajouter le domaine s'il n'y est pas.
3. **PHP** : *Sélectionner une version de PHP*, 8.1 ou plus.
4. **Fichiers** : *Gestionnaire de fichiers*, déposer dans ce dossier tout le
   dépôt sauf `CNAME` et `README.md`. Afficher les fichiers cachés pour
   vérifier que `.htaccess` est là.
5. **DNS** : *Zone Editor → Gérer*, pour `forgecommune.fr` :
   - garder **un seul** enregistrement `A`, avec l'adresse IP de
     l'hébergement, et supprimer les autres (185.199.108.153 à
     185.199.111.153, GitHub) ;
   - supprimer les quatre `AAAA` (2606:50c0:…, GitHub), sinon une partie des
     visiteurs reste sur l'ancien site ;
   - **ne pas toucher** à `MX`, `mail`, `TXT` (courriel), ni à `www`, qui suit
     le domaine.
6. **HTTPS** : attendre jusqu'à 4 heures que le DNS se propage, puis
   *Sécurité → Let's Encrypt SSL → Générer*. Décocher les sous-domaines qui ne
   pointent pas vers l'hébergement.
7. **Forcer HTTPS** : quand `https://forgecommune.fr` répond, retirer les `#`
   devant les quatre lignes prévues au début de `.htaccess`.
8. **Essai** : envoyer un message avec le formulaire, vérifier sa réception,
   y compris dans les indésirables, et y répondre.
9. **Ménage** : désactiver GitHub Pages dans *Settings → Pages* et supprimer
   `CNAME`.

## À compléter

- [ ] Adresse `contact@forgecommune.fr` : à créer
- [ ] Mentions légales : responsable du site, siège, RNA, SIREN, directeur de publication
- [ ] Rendre le dépôt `Documents` public avant la mise en ligne : le site y
      renvoie pour les statuts
