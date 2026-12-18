<section class="conteneur" style="padding-top:40px;padding-bottom:96px">

    <div class="fil-ariane" style="margin-bottom:32px">
        <a href="/">Accueil</a> &nbsp;/&nbsp;
        <a href="/produits">Produits</a> &nbsp;/&nbsp;
        <span class="courant"><?= htmlspecialchars($produit['nom']) ?></span>
    </div>

    <div class="grille" style="--min:520px;--gap:64px;align-items:start">

        <img src="/<?= htmlspecialchars($produit['photo']) ?>"
             alt="<?= htmlspecialchars($produit['nom']) ?>"
             style="width:100%;aspect-ratio:1/1;object-fit:cover;border-radius:6px">

        <div style="display:flex;flex-direction:column;gap:24px">
            <a href="/categorie/<?= (int) $produit['categorie_id'] ?>" class="span"><?= htmlspecialchars($produit['categorie_nom']) ?></a>
            <h1 class="titre" style="font-size:72px;line-height:1;letter-spacing:-.025em"><?= htmlspecialchars($produit['nom']) ?></h1>
            <span class="titre" style="font-size:36px;color:#B4472B">$<?= number_format($produit['prix'], 2) ?></span>
            <p style="margin:0;font-size:18px;color:#4A433A;max-width:480px"><?= htmlspecialchars($produit['description']) ?></p>

            <div style="border-top:1.5px solid #1F1B16;padding-top:28px;display:flex;flex-direction:column;gap:20px">
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:16px 32px">
                    <span style="font-weight:700;font-size:15px">Quantité</span>
                    <div style="display:flex;align-items:center;gap:6px">
                        <button type="button" id="dec" aria-label="Diminuer la quantité" style="width:48px;height:48px;border-radius:50%;border:1.5px solid #1F1B16;background:transparent;font:inherit;font-size:22px;cursor:pointer;color:#1F1B16">−</button>
                        <span id="qty" style="min-width:48px;text-align:center;font-weight:700;font-size:20px">1</span>
                        <button type="button" id="inc" aria-label="Augmenter la quantité" style="width:48px;height:48px;border-radius:50%;border:1.5px solid #1F1B16;background:transparent;font:inherit;font-size:22px;cursor:pointer;color:#1F1B16">+</button>
                    </div>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:baseline;font-size:18px">
                    <span>Total</span>
                    <b class="titre" style="font-size:30px;font-weight:600" id="total">$<?= number_format($produit['prix'], 2) ?></b>
                </div>
                <button type="button" style="height:60px;background:#B4472B;color:#fff;border:0;border-radius:999px;font:inherit;font-weight:700;font-size:17px;cursor:pointer">Ajouter au panier</button>
            </div>
        </div>
    </div>
</section>
<section class="conteneur" style="padding-bottom:112px">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:end;gap:16px 40px;padding-top:56px;border-top:1.5px solid #1F1B16;margin-bottom:40px">
        <h2 class="titre" style="font-size:48px;letter-spacing:-.02em">Vous aimerez <em style="color:#B4472B">aussi.</em></h2>
        <a href="/produits" class="bouton2" style="font-size:14px">Tous les produits</a>
    </div>

    <div class="grille" style="--min:260px">
        <?php foreach ($autres as $a): ?>
            <a href="/produit/<?= (int) $a['id'] ?>" class="carte carte--moyenne">
                <img src="/<?= htmlspecialchars($a['photo']) ?>" alt="<?= htmlspecialchars($a['nom']) ?>">
                <span class="carte-infos">
                    <span class="carte-nom"><?= htmlspecialchars($a['nom']) ?></span>
                    <span class="carte-prix">$<?= number_format($a['prix'], 2) ?></span>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<script>
(function () {
    var q = 1, price = <?= (float) $produit['prix'] ?>;
    var qty = document.getElementById('qty'), total = document.getElementById('total');
    function maj() { qty.textContent = q; total.textContent = '$' + (price * q).toFixed(2); }
    document.getElementById('dec').addEventListener('click', function () { q = Math.max(1, q - 1); maj(); });
    document.getElementById('inc').addEventListener('click', function () { q = Math.min(99, q + 1); maj(); });
})();
</script>