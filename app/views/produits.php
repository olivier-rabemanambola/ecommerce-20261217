<?php
$nomActif = null;
foreach ($categories as $c) {
    if ((int) $c['id'] === $active) {
        $nomActif = $c['nom'];
    }
}
?>
<section class="conteneur" style="padding-top:40px;padding-bottom:24px">

    <div class="fil-ariane">
        <a href="/">Accueil</a> &nbsp;/&nbsp;
        <?php if ($nomActif === null): ?>
            <span class="courant">Produits</span>
        <?php else: ?>
            <a href="/produits">Produits</a> &nbsp;/&nbsp;
            <span class="courant"><?= htmlspecialchars($nomActif) ?></span>
        <?php endif; ?>
    </div>

    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:end;gap:20px 48px">
        <h1 class="titre" style="font-size:92px;line-height:1;letter-spacing:-.03em">
            <?php if ($nomActif === null): ?>
                Tous nos <em style="color:#B4472B">produits.</em>
            <?php else: ?>
                <?= htmlspecialchars($nomActif) ?><em style="color:#B4472B">.</em>
            <?php endif; ?>
        </h1>
        <p style="margin:0;max-width:340px;color:#4A433A;font-size:17px">Découvrez l'ensemble de nos pièces pour femmes, hommes et enfants.</p>
    </div>

    <nav class="onglets">
        <a href="/produits" class="onglet<?= $active === null ? ' onglet--actif' : '' ?>">Tout</a>
        <?php foreach ($categories as $c): ?>
            <a href="/categorie/<?= (int) $c['id'] ?>"
               class="onglet<?= (int) $c['id'] === $active ? ' onglet--actif' : '' ?>">
                <?= htmlspecialchars($c['nom']) ?>
            </a>
        <?php endforeach; ?>
    </nav>
</section>

<section class="conteneur" style="padding-top:32px;padding-bottom:64px">
    <?php if (empty($produits)): ?>
        <p>Aucun produit dans cette catégorie pour le moment.</p>
    <?php endif; ?>

    <div class="grille" style="--min:300px;--gap:48px 28px">
        <?php foreach ($produits as $i => $p): ?>
            <a href="/produit/<?= (int) $p['id'] ?>" class="carte"<?= $i % 3 === 1 ? ' style="margin-top:56px"' : '' ?>>
                <img src="/<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
                <span class="carte-infos aligne-base">
                    <span class="carte-nom"><?= htmlspecialchars($p['nom']) ?></span>
                    <span class="carte-prix">$<?= number_format($p['prix'], 2) ?></span>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
</section>