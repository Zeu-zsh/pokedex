<?php
// Étape 4 : une première page PHP. Le serveur fabrique le HTML, le navigateur ne reçoit que le résultat.
// Niveaux : ★ facile, ★★ moyen. Fais les TODO dans l'ordre de leurs numéros : 1, 2 et 3 (★), puis 4 et 5 (★★).
require __DIR__ . '/src/db.php';
require __DIR__ . '/src/pokemon.php';
$pokemons = findAllPokemons(getDb());

$pageTitle = 'Catalogue';

require __DIR__ . '/partials/header.php';
?>
<p class="status"> <?php echo count($pokemons); ?> Pokémon</p>
<ul class="grid">
  <?php foreach ($pokemons as $pokemon): ?>
    <li>
      <div class="card">
        <span class="card-number">#<?= str_pad($pokemon['id'], 3, '0', STR_PAD_LEFT) ?></span>
        <img class="card-image"
          src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/<?= $pokemon['id'] ?>.png"
          alt="" width="72" height="72">
        <span class="card-name"><?php echo $pokemon['name']; ?></span>
      </div>
    </li>
  <?php endforeach; ?>
</ul>
<?php require __DIR__ . '/partials/footer.php'; ?>