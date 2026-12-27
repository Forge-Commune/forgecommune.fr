<?php
// Reçoit le formulaire de l'appel à intérêt et l'envoie par courriel.
// Rien n'est enregistré, sauf un compteur anonyme d'une heure contre les abus.
declare(strict_types=1);

const ADRESSE = 'contact@forgecommune.fr';
const ROLES = ['Administrer', 'Contribuer', 'Proposer un projet', 'Financer', 'Suivre le projet'];
const TEMPS = ['À voir ensemble', 'Quelques heures par an', 'Quelques heures par mois', 'Quelques heures par semaine'];
const MAX_PAR_IP = 5;
const MAX_TOTAL = 60;

function repondre(int $code, string $message): never
{
    http_response_code($code);
    header('Cache-Control: no-store');
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $code === 200, 'message' => $message], JSON_UNESCAPED_UNICODE);
        exit;
    }
    // Sans JavaScript, le navigateur affiche cette page.
    header('Content-Type: text/html; charset=utf-8');
    $titre = $code === 200 ? 'Merci !' : 'Message non envoyé';
    $texte = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    echo <<<HTML
    <!doctype html>
    <html lang="fr">
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="robots" content="noindex">
      <title>$titre</title>
      <link rel="icon" href="favicon.ico?v=2" sizes="32x32">
      <link rel="icon" href="favicon.svg?v=2" type="image/svg+xml">
      <link rel="apple-touch-icon" href="apple-touch-icon.png?v=2">
      <link rel="stylesheet" href="style.css">
    </head>
    <body>
      <main class="page">
        <a class="marque" href="./"><img src="favicon.svg" alt="" width="38" height="38">Forge Commune</a>
        <h1>$titre</h1>
        <p>$texte</p>
        <p><a href="./#participer">Retour au site</a></p>
      </main>
    </body>
    </html>
    HTML;
    exit;
}

function champ(string $nom): string
{
    $valeur = $_POST[$nom] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

// Compte les envois de l'heure en cours. L'adresse IP n'est gardée que hachée.
function limiteAtteinte(): bool
{
    $fichier = @fopen(sys_get_temp_dir() . '/forgecommune-' . md5(__DIR__) . '.json', 'c+');
    if (!$fichier || !flock($fichier, LOCK_EX)) {
        return false;
    }
    $heure = intdiv(time(), 3600);
    $etat = json_decode((string) stream_get_contents($fichier), true);
    if (!is_array($etat) || ($etat['heure'] ?? null) !== $heure) {
        $etat = ['heure' => $heure, 'sel' => bin2hex(random_bytes(16)), 'total' => 0, 'ip' => []];
    }
    $cle = hash_hmac('sha256', $_SERVER['REMOTE_ADDR'] ?? '', $etat['sel']);
    $atteinte = $etat['total'] >= MAX_TOTAL || ($etat['ip'][$cle] ?? 0) >= MAX_PAR_IP;
    if (!$atteinte) {
        $etat['total']++;
        $etat['ip'][$cle] = ($etat['ip'][$cle] ?? 0) + 1;
        rewind($fichier);
        ftruncate($fichier, 0);
        fwrite($fichier, json_encode($etat));
    }
    fclose($fichier);
    return $atteinte;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    repondre(405, 'Utilisez le formulaire du site.');
}

$origine = $_SERVER['HTTP_ORIGIN'] ?? '';
$hote = preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? '');
if ($origine !== '' && parse_url($origine, PHP_URL_HOST) !== $hote) {
    repondre(403, 'Utilisez le formulaire du site.');
}

// Champ piège, invisible pour les visiteurs : seul un robot le remplit.
// On répond comme si tout allait bien pour ne pas le renseigner.
$merci = 'Votre message est envoyé. Nous vous répondrons par courriel.';
if (champ('site') !== '') {
    repondre(200, $merci);
}

$nom = champ('nom');
$courriel = champ('courriel');
$message = str_replace("\r\n", "\n", champ('message'));

// \p{C} exclut les caractères de contrôle, donc les sauts de ligne.
if (!preg_match('/^\P{C}{1,100}$/u', $nom)) {
    repondre(422, 'Indiquez votre nom (100 caractères au plus).');
}
if (strlen($courriel) > 254 || !filter_var($courriel, FILTER_VALIDATE_EMAIL)) {
    repondre(422, 'Vérifiez votre adresse de courriel.');
}
if (!preg_match('/^.{1,3000}$/us', $message)) {
    repondre(422, 'Écrivez quelques mots (3 000 caractères au plus).');
}

$roles = array_intersect(ROLES, (array) ($_POST['role'] ?? []));
$temps = in_array(champ('temps'), TEMPS, true) ? champ('temps') : TEMPS[0];

if (limiteAtteinte()) {
    repondre(429, 'Trop de messages en peu de temps. Réessayez dans une heure ou écrivez à ' . ADRESSE . '.');
}

$corps = "Nom : $nom\nCourriel : $courriel\n"
    . 'Souhaite : ' . (implode(', ', $roles) ?: 'à préciser') . "\n"
    . "Disponibilité : $temps\n\n$message\n";

// Sujet découpé en mots encodés courts, comme le demande la RFC 2047.
preg_match_all('/.{1,12}/u', "Appel à intérêt : $nom", $morceaux);
$sujet = implode(' ', array_map(fn($m) => '=?UTF-8?B?' . base64_encode($m) . '?=', $morceaux[0]));

$envoye = mail(ADRESSE, $sujet, chunk_split(base64_encode($corps)), [
    'From' => 'Forge Commune <' . ADRESSE . '>',
    'Reply-To' => $courriel,
    'MIME-Version' => '1.0',
    'Content-Type' => 'text/plain; charset=utf-8',
    'Content-Transfer-Encoding' => 'base64',
], '-f' . ADRESSE);

if (!$envoye) {
    error_log('forgecommune : échec de mail() pour le formulaire de contact');
    repondre(500, "L'envoi a échoué. Écrivez-nous directement à " . ADRESSE . '.');
}
repondre(200, $merci);
