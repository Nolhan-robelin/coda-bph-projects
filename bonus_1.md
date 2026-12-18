# Le jeu des 6 erreurs

> Défi bonus : débusquer et corriger les erreurs dans le code d'un stagiaire.

Vous venez de prendre un stagiaire et vous lui demandez de créer deux fonctions :

`afficherNombresPairs()` qui affiche les nombres pairs de 0 à 20.
`listerNombresPairs()` qui retourne un tableau contenant les nombres pairs de 0 à 20.

...Le problème, c'est que votre stagiaire n'est pas très expérimenté et a fait des erreurs dans son code. Voici ce qu'il a écrit :

```php
<?php
function afficherNombresPairs(): void {
    $i = 1;
    while ($i <= 20) {
        if ($i % 2 = 0) {
            echo $i . "\n";
        }
        $i += 1;
    }
}
function listerNombresPairs(): array {
    $resultat = [];
    foreach (range(1, 20) as $num) {
        if ($num % 2 == 0) {
            $resultat = $num;
        }
    }
    return $resultat;
}
afficherNombresPairs();
echo "\n";
echo implode(" ", listerNombresPairs());
```

Le code est censé afficher :

```txt
0 2 4 6 8 10 12 14 16 18 20
0 2 4 6 8 10 12 14 16 18 20
```

Vous avez une visio avec le client dans 30 minutes...

Pouvez-vous identifier et corriger les erreurs dans le code de votre stagiaire ?

---

Utilisez [https://onlinephp.io/](https://onlinephp.io/) pour résoudre votre problème.
