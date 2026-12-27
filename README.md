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
| `.github/workflows/deploy.yml` | Envoi du site chez o2switch à chaque push sur `main` |
| `.htaccess` | Réglages pour o2switch : cache, en-têtes de sécurité, fichiers cachés bloqués |
| `favicon.svg` | Icône (enclume stylisée) |
| `CNAME` | Domaine pour GitHub Pages, à supprimer après le passage chez o2switch |

## Voir le site en local

```sh
php -S localhost:8000
# puis ouvrir http://localhost:8000
```

## Déploiement

Chaque push sur `main` envoie le site chez o2switch par FTPS
(`.github/workflows/deploy.yml`). Seuls les fichiers modifiés partent. Ne rien
modifier directement sur le serveur : le prochain envoi pourrait l'écraser.

Secrets, dans *Settings → Secrets and variables → Actions* :

| Nom | Valeur |
|---|---|
| `FTP_HOST` | Le serveur FTP indiqué par cPanel, ou `ftp.forgecommune.fr` |
| `FTP_USERNAME` | L'identifiant complet, par exemple `deploy@forgecommune.fr` |
| `FTP_PASSWORD` | Son mot de passe |

Le compte se crée dans cPanel, *Comptes FTP*. Son répertoire doit être
**exactement** la racine des documents de `forgecommune.fr` : cPanel propose
par défaut un sous-dossier, à corriger.

Sans ces secrets, le site n'est pas envoyé et la tâche affiche un
avertissement. Une fois ajoutés, relancer dans *Actions → Déployer sur
o2switch → Run workflow*.

## Passage chez o2switch

- [x] DNS vers o2switch, enregistrements `A` et `AAAA` de GitHub supprimés
- [ ] Boîte `contact@forgecommune.fr` créée (*Comptes de messagerie*)
- [ ] PHP 8.1 ou plus (*Sélectionner une version de PHP*)
- [ ] Compte FTP, secrets GitHub, premier envoi
- [ ] Certificat : *Sécurité → Let's Encrypt SSL → Générer*, en décochant les
      sous-domaines qui ne pointent pas vers l'hébergement
- [ ] HTTPS forcé : retirer les `#` des quatre lignes au début de `.htaccess`,
      dans le dépôt
- [ ] Message d'essai reçu, indésirables compris
- [ ] GitHub Pages désactivé (*Settings → Pages*) et `CNAME` supprimé

## À compléter après la création de l'association

- [ ] Mentions légales : siège, RNA, SIREN, directeur de publication
