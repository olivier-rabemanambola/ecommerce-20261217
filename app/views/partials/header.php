<header style="max-width:1280px;margin:0 auto;padding:22px 40px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px 32px">
<a href="/" style="font-family:'Fraunces',Georgia,serif;font-style:italic;font-weight:600;font-size:30px;letter-spacing:-.01em">Hexashop</a><nav style="display:flex;flex-wrap:wrap;gap:8px 32px;font-size:15px;font-weight:500">
<a href="/" style="padding:10px 0">Accueil</a>


<?php foreach($categories as $categorie) { ?>
<a href="/categorie/<?= (int) $categorie['id'] ?>" style="padding:10px 0"><?php echo htmlspecialchars($categorie['nom']); ?></a>
<?php  } ?>

<a href="/produits" style="padding:10px 0">Produits</a>


</nav>
<a href="#" style="border:1.5px solid #1F1B16;border-radius:999px;padding:11px 22px;font-size:14px;font-weight:700">Panier (0)</a>
</header>