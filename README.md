# coda-bph-projects

Dépôt de départ des ateliers du module **PHP backend (B1)** de Coda.

Les consignes, les cours et les fiches sont sur le site du module :
<https://school.adriengras.fr/docs/coda/b1/php>.

## Démarrer

1. Forkez ce dépôt sur votre compte GitHub, puis clonez votre fork.
2. Chaque atelier vit dans son propre dossier et se lance indépendamment :

   ```bash
   cd 002-php-chifoumi
   docker compose up -d --build
   ```

3. Ouvrez <https://localhost> dans votre navigateur (le certificat est auto-signé : acceptez l'avertissement).
4. Arrêtez l'atelier avant d'en lancer un autre, ils utilisent les mêmes ports :

   ```bash
   docker compose down
   ```

| Dossier | Atelier |
|---|---|
| `002-php-chifoumi/` | Chifoumi |
| `003-php-password-generator/` | Générateur de mots de passe |
| `004-php-lowify/` | Lowify |

## Lowify : base de données

Le dossier `004-php-lowify/` lance trois conteneurs : PHP, MySQL 8.4 et Adminer.

- Installez les données en ouvrant <https://localhost/install/>.
- Adminer est sur <http://localhost:8081> :

| Champ | Valeur |
|---|---|
| Système | MySQL |
| Serveur | `mysql` |
| Utilisateur | `lowify` |
| Mot de passe | `lowifypassword` |
| Base de données | `lowify` |

Pour repartir d'une base vide, supprimez les volumes : `docker compose down -v`.

Un port déjà occupé sur votre machine ? La fiche « Changer les ports Docker » du site explique la marche à suivre.

## Assistants IA

Le dépôt contient des fichiers d'instructions lus par les assistants IA des éditeurs :
`AGENTS.md` (la référence), et ses relais `CLAUDE.md`, `GEMINI.md` et
`.github/copilot-instructions.md`. Ils demandent à l'assistant de se comporter en mentor :
il vous pose des questions et vous donne des indices, jamais la solution.

Vous pouvez les modifier, ce sont vos fichiers. Cela ne change rien à la règle du module :
pas de vibecoding. Le code que vous rendez, vous devez l'avoir écrit et savoir l'expliquer.

## Utilisations IA

J'ai utilisé Gemini pour avoir la page html correspondant à ce que j'avais imagine, la page marchait déja au préalable, il ne manquait que quelque assets html pour pouvoir ressembler à ce que je voulait (components.inc.php très légèrement modifier, artist.php pour du visuel)