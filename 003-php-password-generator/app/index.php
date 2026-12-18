<?php

const DEFAULT_PASSWORD_SIZE = 10;
const PASSWORD_MAJUSCULE = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
const PASSWORD_MINUSCULE = "abcdefghijklmnopqrstuvwxyz";
const PASSWORD_NOMBRE = "0123456789";
const PASSWORD_SYMBOLE = "?!;:.,<>&'-_@()[]{}~#|`^";

function generateSelectOptions(int $selected = DEFAULT_PASSWORD_SIZE): string
{
    $options = "";

    foreach (range(8, 42) as $value) {
        $attribute = ($value === $selected) ? " selected" : "";
        $options .= "<option value=\"$value\"$attribute>$value</option>";
    }

    return $options;
}

function chooseRandomChar(string $chaine): string
{
    $index = random_int(0, strlen($chaine) - 1);
    return $chaine[$index];
}

function generatePassword(int $taille, int $maj, int $min, int $nomb, int $symb): string
{
    $sequence = [];

    if ($maj === 1) {
        $sequence[] = PASSWORD_MAJUSCULE;
    }
    if ($min === 1) {
        $sequence[] = PASSWORD_MINUSCULE;
    }
    if ($nomb === 1) {
        $sequence[] = PASSWORD_NOMBRE;
    }
    if ($symb === 1) {
        $sequence[] = PASSWORD_SYMBOLE;
    }

    $password = "";

    foreach ($sequence as $chaine) {
        $password .= chooseRandomChar($chaine);
    }

    // Complète jusqu'à la taille demandée
    $limBoucle = $taille - count($sequence);
    $maxSeqIndex = count($sequence) - 1;

    for ($i = 0; $i < $limBoucle; $i++) {
        $randomSeq = $sequence[random_int(0, $maxSeqIndex)];
        $password .= chooseRandomChar($randomSeq);
    }

    return str_shuffle($password);
}

$longueur = DEFAULT_PASSWORD_SIZE;
$majuscule = 1;
$minuscule = 1;
$nombre = 1;
$symbole = 1;
$motDePasse = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $longueur = (int) ($_POST["longueur"] ?? DEFAULT_PASSWORD_SIZE);
    if ($longueur < 8 || $longueur > 42) {
        $longueur = DEFAULT_PASSWORD_SIZE;
    }

    $majuscule = isset($_POST["uppercase"]) ? 1 : 0;
    $minuscule = isset($_POST["lowercase"]) ? 1 : 0;
    $nombre = isset($_POST["digits"]) ? 1 : 0;
    $symbole = isset($_POST["symbols"]) ? 1 : 0;

    if ($majuscule === 0 && $minuscule === 0 && $nombre === 0 && $symbole === 0) {
        $errorMessage = <<<HTML
        <div class="alert alert-danger" role="alert">
          <strong>Erreur</strong>
          <div>Veuillez cocher au moins une checkbox.</div>
        </div>
        HTML;
    } else {
        $generated = generatePassword($longueur, $majuscule, $minuscule, $nombre, $symbole);
        $motDePasse = htmlspecialchars($generated, ENT_QUOTES, "UTF-8");
    }
}

$majusculeChecked = $majuscule === 1 ? " checked" : "";
$minusculeChecked = $minuscule === 1 ? " checked" : "";
$nombreChecked = $nombre === 1 ? " checked" : "";
$symboleChecked = $symbole === 1 ? " checked" : "";

$sizeOption = generateSelectOptions($longueur);

$html = <<<HTML
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Générateur de mots de passe</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="card">
    <h1>Générateur de mots de passe</h1>
    <p class="subtitle">Créez un mot de passe aléatoire et sécurisé en un clic.</p>

    <div class="output-group">
      <input
        type="text"
        id="password"
        readonly
        value="$motDePasse"
        placeholder="Votre mot de passe apparaîtra ici"
        aria-label="Mot de passe généré"
      >
      <button type="button" id="copy-btn" class="btn-secondary">Copier</button>
    </div>

    <form method="POST" action="">
      $errorMessage
      <label>Nombre de caractères : <select name="longueur">$sizeOption</select></label>
      <label><input type="checkbox" name="uppercase" value="1"$majusculeChecked> Majuscules</label>
      <label><input type="checkbox" name="lowercase" value="1"$minusculeChecked> Minuscules</label>
      <label><input type="checkbox" name="digits" value="1"$nombreChecked> Chiffres</label>
      <label><input type="checkbox" name="symbols" value="1"$symboleChecked> Symboles</label>

      <button type="submit">Générer</button>
    </form>
  </main>
</body>
</html>
HTML;

echo $html;