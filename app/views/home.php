<section class="container">
    <div style="display:flex;flex-direction:column;gap:28px">
        <span class="span">Boutique
            en ligne · Mode femme, homme, enfant</span>
        <h1 class="h1">
            Les détails font <em style="color:#B4472B;font-weight:400">toute la différence.</em>
        </h1>
        
        <p class="paragraphe">Des pièces choisies une à une, des coupes
            simples et des matières qui durent. Bienvenue chez Hexashop.
        </p>

        <div style="display:flex;flex-wrap:wrap;gap:16px 28px;align-items:center">
            <a href="products.html" class="bouton">Découvrir la collection</a>
            <a href="#nouveautes" class="bouton2">Voir les
                nouveautés</a>
        </div>
    </div>

    <div style="position:relative;height:640px">
        <img src="assets/images/left-banner-image.jpg" alt="Femme en robe bordeaux avec des sacs de shopping"
            style="position:absolute;right:0;top:0;width:68%;height:600px;object-fit:cover;border-radius:999px 999px 0 0">
        <img src="assets/images/baner-right-image-01.jpg" alt="Femme avec lunettes et sac"
            style="position:absolute;left:0;bottom:0;width:230px;height:230px;object-fit:cover;border-radius:50%;border:8px solid #F5EFE6">
        <img src="assets/images/explore-image-01.jpg" alt="Sac matelassé et accessoires"
            style="position:absolute;left:6%;top:40px;width:150px;height:190px;object-fit:cover;border-radius:16px">
            
        <div
            style="position:absolute;right:-4px;bottom:34px;width:128px;height:128px;border-radius:50%;background:#B4472B;color:#fff;display:flex;align-items:center;justify-content:center;text-align:center;font-family:'Fraunces',Georgia,serif;font-style:italic;font-size:19px;line-height:1.15;padding:12px;box-sizing:border-box;transform:rotate(-10deg)">
            Nouvelle collection</div>
    </div>
</section>

<div style="background:#4F5B3A;color:#F5EFE6;overflow:hidden">
    <div
        style="max-width:1280px;margin:0 auto;padding:34px 40px;display:flex;flex-wrap:wrap;justify-content:space-between;gap:12px 40px;font-family:'Fraunces',Georgia,serif;font-style:italic;font-size:40px">
        <?php foreach($categories as $categorie) { ?>
<span><?php echo htmlspecialchars($categorie['nom']); ?></span>
<?php  } ?>
    </div>
</div>

<section style="max-width:1280px;margin:0 auto;padding:112px 40px 40px">
    <div
        style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:end;gap:16px 40px;margin-bottom:56px">
        <h2
            style="margin:0;font-family:'Fraunces',Georgia,serif;font-weight:400;font-size:52px;letter-spacing:-.02em;line-height:1.08">
            Quatre façons<br>de s'habiller.</h2>
        <p style="margin:0;max-width:380px;color:#4A433A">Chaque univers a sa collection, ses coupes et ses
            nouveautés de la saison.</p>
    </div>
    <div
        style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(250px,100%),1fr));gap:28px;align-items:start">
        

<?php foreach ($categories as $i => $categorie): ?>
    <a href="#<?= htmlspecialchars(strtolower($categorie['nom'])) ?>"
       style="display:flex;flex-direction:column;gap:14px<?= $i % 2 === 1 ? ';margin-top:56px' : '' ?>">

        <img src="assets/images/<?= htmlspecialchars($categorie['image']) ?>"
             alt="<?= htmlspecialchars($categorie['nom']) ?>"
             style="width:100%;aspect-ratio:3/4;object-fit:cover;border-radius:999px 999px 0 0">

        <span style="display:flex;justify-content:space-between;align-items:baseline">
            <span style="font-family:'Fraunces',Georgia,serif;font-size:28px">
                <?= htmlspecialchars($categorie['nom']) ?>
            </span>
            <span style="font-size:13px;color:#6B6358">
                <?= sprintf('%02d', $i + 1) ?>
            </span>
        </span>
    </a>
<?php endforeach; ?>


</div>

    </div>
</section>

<section id="nouveautes" style="max-width:1280px;margin:0 auto;padding:96px 40px 40px">
    <h2
        style="margin:0 0 56px;font-family:'Fraunces',Georgia,serif;font-weight:400;font-size:52px;letter-spacing:-.02em">
        Les nouveautés</h2>

    <?php foreach ($categories as $i => $categorie): ?>
        <div id="<?= htmlspecialchars(strtolower($categorie['nom'])) ?>" class="grille bloc"
             style="--min:230px;--gap:24px<?= $i === count($categories) - 1 ? ';border-bottom:1.5px solid #1F1B16' : '' ?>">

            <div style="display:flex;flex-direction:column;gap:14px">
                <h3 class="titre titre-bloc"><?= htmlspecialchars($categorie['nom']) ?></h3>
                <p style="margin:0;color:#4A433A;font-size:15px"><?= htmlspecialchars($categorie['description']) ?></p>
                <a href="/categorie/<?= (int) $categorie['id'] ?>" class="bouton-lien"
                   style="align-self:flex-start;font-size:14px">Tout voir</a>
            </div>

            <?php foreach ($nouveautes[$categorie['id']] as $p): ?>
                <a href="/produit/<?= (int) $p['id'] ?>" class="carte carte--petite">
                    <img src="/<?= htmlspecialchars($p['photo']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
                    <span class="carte-infos">
                        <span class="carte-nom"><?= htmlspecialchars($p['nom']) ?></span>
                        <span class="carte-prix">$<?= number_format($p['prix'], 2) ?></span>
                    </span>
                </a>
            <?php endforeach; ?>

            <?php if (empty($nouveautes[$categorie['id']])): ?>
                <p style="margin:0;color:#6B6358">Bientôt de nouveaux produits.</p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</section>

<section style="max-width:1280px;margin:0 auto;padding:72px 40px">
    <div
        style="background:#4F5B3A;color:#F5EFE6;border-radius:28px;padding:56px;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(380px,100%),1fr));gap:48px;align-items:center">
        <div style="display:flex;flex-direction:column;gap:22px">
            <span
                style="font-size:13px;letter-spacing:.14em;text-transform:uppercase;font-weight:700;color:#E9C9A8">Maroquinerie</span>
            <h2
                style="margin:0;font-family:'Fraunces',Georgia,serif;font-weight:400;font-size:52px;line-height:1.08;letter-spacing:-.02em">
                Sacs en cuir, <em>nouvelle collection.</em></h2>
            <p style="margin:0;max-width:420px;font-size:17px">Plus de 304 produits, des modèles différents pour
                chaque occasion, du quotidien à la soirée.</p>
            <a href="#"
                style="align-self:flex-start;background:#F5EFE6;color:#1F1B16;border-radius:999px;padding:15px 30px;font-weight:700">Découvrir</a>
        </div>
        <div style="display:flex;gap:20px">
            <img src="assets/images/explore-image-01.jpg" alt="Sac matelassé noir et accessoires"
                style="flex:1;min-width:0;aspect-ratio:3/4;object-fit:cover;border-radius:999px 999px 0 0">
            <img src="assets/images/explore-image-02.jpg" alt="Femme en combinaison bleue avec un sac"
                style="flex:1;min-width:0;aspect-ratio:3/4;object-fit:cover;border-radius:999px 999px 0 0;margin-top:48px">
        </div>
    </div>
</section>

<section
    style="max-width:1280px;margin:0 auto;padding:40px 40px 112px;text-align:center;display:flex;flex-direction:column;align-items:center;gap:24px">
    <h2
        style="margin:0;font-family:'Fraunces',Georgia,serif;font-weight:400;font-size:60px;line-height:1.05;letter-spacing:-.025em;max-width:760px">
        Abonnez-vous et recevez <em style="color:#B4472B">30 % de réduction.</em></h2>
    <p style="margin:0;color:#4A433A;max-width:460px">Une lettre de temps en temps : nouveautés, ventes privées et
        coulisses de la boutique.</p>
    <form style="display:flex;flex-wrap:wrap;gap:12px;justify-content:center;width:100%;max-width:560px">
        <label for="mail-a" style="position:absolute;left:-9999px">Adresse e-mail</label>
        <input id="mail-a" type="email" placeholder="votre@email.com"
            style="flex:1 1 280px;min-width:0;height:56px;box-sizing:border-box;border:1.5px solid #1F1B16;border-radius:999px;background:transparent;padding:0 24px;font:inherit;font-size:16px;color:#1F1B16">
        <button type="button"
            style="height:56px;background:#1F1B16;color:#F5EFE6;border:0;border-radius:999px;padding:0 32px;font:inherit;font-weight:700;font-size:16px;cursor:pointer">Je
            m'abonne</button>
    </form>
</section>


</div>

</html>