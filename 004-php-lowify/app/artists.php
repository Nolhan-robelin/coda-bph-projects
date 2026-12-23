<?php

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
require_once "inc/components.inc.php";


$db = null;
try {
    $db = new DatabaseManager(
        "mysql:host=mysql;dbname=lowify;charset=utf8mb4",
        "lowify",
        "lowifypassword"
    );
} catch (PDOException $e) {
    handleError("Impossible de se connecter à la base donnée");
}

$artists = [];
try {
    $artists = $db->executeQuery(<<<SQL
    SELECT *
    FROM artist
    SQL);
} catch (PDOException $e) {
    handleError("Erreur lors de la récupération des artistes");
}

$artistList = "<div class='library-grid'>";
foreach ($artists as $artist) {
    $artistList .= renderArtistCard($artist);
}
$artistList .= "</div>";

$html =<<<HTML
<div class="container mt-2">
    <h1> 
        Artistes 
    </h1>

    <ul>
        $artistList
    </ul>
</div>
HTML;

echo new HTMLPage("Lowify - Artistes")
    ->setupBootstrap()
    ->setupNavigationTransition()
    ->addStylesheet("/style.css")
    ->addContent($html)    
    ->render();