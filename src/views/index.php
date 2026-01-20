<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/css/main.css">
</head>


<body>

    <header class="site-header">
        <h1>Pokemon</h1>
    </header>

    <main class="container">

        <p class="wild">Un pokemon sauvage apparait, <?php echo $pokemons[$rand]["name"] ?> est dans la place! </p>

        <form class="actions" action="" method="post">
            <button class="btn btn-capture" value=" <?= $pokemons[$rand]["id"] ?>" name="capture">Capturer</button>
            <button class="btn btn-leave" value=" <?= $pokemons[$rand]["id"] ?>" name="liberer">Laisser tranquille</button>
        </form>

        <section class="captured">
            <h2>Pokémon capturés</h2>

            <div class="captured-list">
                <?php if (count($showCapturedPokemon) > 0) {
                    foreach ($showCapturedPokemon as $pokemon) { ?>
                        <p class="nomPokemon"><?= $pokemon['name'] ?></p>
                        <form action="" method="post">
                            <button class="btn btn-release" name='liberer' value="<?= $pokemon["id"] ?>">Libérer</button>
                        </form>
                <?php }
                }
                ?>
                </div>

        </section>


</body>

</html>