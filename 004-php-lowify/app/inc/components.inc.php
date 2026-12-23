<?php

function renderArtistCard(array $artistData): string {
    $name = $artistData["name"];
    $cover = $artistData["cover"];
    $id = $artistData["id"];
    return <<<HTML
        <div class="spotify-card artist-card">
            <a href="/artist.php?id=$id">
            <img src="$cover" alt="cover" class="cover">
        </a>
        <div class="title">$name</div> 
    </div>
HTML;
}

function renderArtistHeader(array $artistData): string {
    $name = htmlspecialchars($artistData["name"]);
    $cover = htmlspecialchars($artistData["cover"]);
    $biography = htmlspecialchars($artistData["biography"]);
    $monthlyListeners = monthlyListenersCountConverter((int) $artistData["monthly_listeners"]);

    return <<<HTML
    <header>
        <div>
            <img src="$cover" alt="cover">
            <div>$name</div>
            <div>$biography</div>
            <div>$monthlyListeners auditeurs mensuels</div>
        </div>
    </header>
HTML;
}

function renderArtistSong(array $songData, string $artistName = ""): string {
    $name = htmlspecialchars($songData["name"]);
    $albumCover = htmlspecialchars($songData["cover"]);
    $songDuration = formatDuration((int) $songData["duration"]);
    $note = htmlspecialchars((string) $songData["note"]);
    $artist = htmlspecialchars($artistName);

    return <<<HTML
        <div class="song-row">
            <img src="$albumCover" alt="cover">
            <div class="song-meta">
                <span>$name</span>
                <span>$artist</span>
            </div>
            <span class="song-note">$note</span>
            <span class="song-duration">$songDuration</span>
        </div>
HTML;
}

function renderArtistAlbums(array $artistData): string {
    $name = $artistData["name"];
    $cover = $artistData["cover"];
    $dateSortie = $artistData["release_date"];

    return <<<HTML
        <div class="spotify-card album-card">
            <img src="$cover" alt="cover" class="cover">
        <div class="title">$name</div> 
        <div class="date">$dateSortie</div>
    </div>
    HTML;

}

function afficherArtiste(int $identifiant, array $artistData): string{
    $name = $artistData["name"];
    $cover = $artistData["cover"];


    return <<<HTML
        <div>
            <img src="$cover" alt="cover">
        <div>$name</div> 
    </div>
HTML;
}

function monthlyListenersCountConverter(int $monthlyListeners): string
{
    if ($monthlyListeners >= 1000000) {
        return round($monthlyListeners / 1000000, 1) . "M";
    }
    if ($monthlyListeners >= 1000) {
        return round($monthlyListeners / 1000, 1) . "K";
    }
    return (string) $monthlyListeners;
}

function formatDuration(int $seconds): string {
    $minutes = intdiv($seconds, 60);
    $rest = $seconds % 60;
    return sprintf('%02d:%02d', $minutes, $rest);
}
