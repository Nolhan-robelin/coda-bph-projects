<?php
$playerChoice = $_GET["player"] ?? "Aucun Choix";
$nombreGagne = $_GET["w"] ?? 0;
$nombrePerdu = $_GET["p"] ?? 0;
$nombreEgalite = $_GET["e"] ?? 0;
$nbTotal = $_GET["partie"] ?? 0;

$playerChoiceSafe = htmlspecialchars($playerChoice, ENT_QUOTES);
// si le joueur n'a pas fait de choix, on l'invite à jouer
$invitePlayer = "";
$choices = ["pierre","feuille","ciseaux","lezard","spock"];

if ($playerChoice !== "Aucun Choix") {
    $phpChoice = array_rand($choices);
    $phpC = $choices[$phpChoice];
}

if ($playerChoice === "Aucun Choix") {
    $invitePlayer =<<<HTML
    <div class="row w-100 text-center mt-5">
        <div class="h3">Faites votre choix</div>
    </div>
    HTML;
    $phpC = "En attente…";
}
$error = "";
if (
    $playerChoice !== "" &&
    false === in_array($playerChoice, $choices)
    ) {
    $error =<<<HTML
    <div class="alert alert-danger mt-5" role="alert">
      <strong>Choix utilisateur invalide</strong>
      <div>Veuillez choisir parmi pierre, feuille, ciseaux, lezard ou spoke.</div>
    </div>
    HTML;
}

$resultat = "Perdu";
if ($playerChoiceSafe === $phpC){
    $resultat = "Égalité";
}
elseif ($playerChoiceSafe === "pierre" && ($phpC === "ciseaux" || $phpC === "lezard") ||
        $playerChoiceSafe === "feuille" && ($phpC === "pierre" || $phpC === "spock") ||
        $playerChoiceSafe === "ciseaux" && ($phpC === "feuille" || $phpC === "lezard") ||
        $playerChoiceSafe === "lezard" && ($phpC === "feuille" || $phpC === "spock") ||
        $playerChoiceSafe === "spock" && ($phpC === "pierre" || $phpC === "ciseaux")) 
{
        $resultat = "Gagné";
}

if ($resultat !== ""){
    $nbTotal++;
    if ($resultat === "Gagné"){
        $nombreGagne++;
    }
    elseif ($resultat === "Perdu"){
        $nombrePerdu++;
    }
    else {
        $nombreEgalite++;
    }
}

$html = <<<HTML
      <!doctype html>
      <html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Jeu Pierre, Feuille, Ciseaux</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Jeu Pierre, Feuille, Ciseaux, Lezard, Spock</h1>
<div class="choix">
    <div class="zone">
        <h2>Choix du joueur</h2>
        <p>$playerChoiceSafe</p>
    </div>
    <div class="zone">
        <h2>Choix de PHP</h2>
        <p>$phpC</p>
    </div>
</div>
<div class="zone">
    <h2>Résultat</h2>
    <p>$resultat</p>
</div>
$error
$invitePlayer

<a href="/?player=pierre&w=$nombreGagne&p=$nombrePerdu&e=$nombreEgalite&partie=$nbTotal" class="bouton" value="pierre" >Pierre</a>
<a href="/?player=feuille&w=$nombreGagne&p=$nombrePerdu&e=$nombreEgalite&partie=$nbTotal" class="bouton" value="feuille" >Feuille</a>
<a href="/?player=ciseaux&w=$nombreGagne&p=$nombrePerdu&e=$nombreEgalite&partie=$nbTotal" class="bouton" value="ciseaux" >Ciseaux</a>
<a href="/?player=lezard&w=$nombreGagne&p=$nombrePerdu&e=$nombreEgalite&partie=$nbTotal" class="bouton" value="lezard" >Lezard</a>
<a href="/?player=spock&w=$nombreGagne&p=$nombrePerdu&e=$nombreEgalite&partie=$nbTotal" class="bouton" value="spock" >Spock</a>
<a href="/?w=$nombreGagne&p=$nombrePerdu&e=$nombreEgalite&partie=$nbTotal" class="bouton reset">Réinitialiser</a>

<h2>Statistiques</h2>
<p>Partie jouées : $nbTotal</p>
<p>Partie gagnée par le joueur : $nombreGagne</p>
<p>Partie gagnée par PHP : $nombrePerdu</p>
<p>Partie terminée par égalité : $nombreEgalite</p>

</body>
</html>
HTML;

echo $html;