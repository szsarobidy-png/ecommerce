<?php // En-tête commun du site ?>
<header class="header-area header-sticky">
<div class="container">
<div class="row">
<div class="col-12">
<nav class="main-nav">
<!-- ***** Logo Start ***** -->
<a class="logo" href="/">
<img src="/assets/images/logo.png"/>
</a>
<!-- ***** Logo End ***** -->
<!-- ***** Menu Start ***** -->
<ul class="nav">
<li class="scroll-to-section"><a class="active" href="/">Home</a></li>
<?php foreach (($categories ?? []) as $cat): ?>
<li><a href="/categorie/<?= (int) $cat['id'] ?>"><?= htmlspecialchars($cat['nom'], ENT_QUOTES, 'UTF-8') ?></a></li>
<?php endforeach; ?>
<li class="submenu">
<a href="javascript:;">Pages</a>
<ul>
<li><a href="#">About Us</a></li>
<li><a href="/categorie/1">Products</a></li>
<li><a href="/produit/1">Single Product</a></li>
<li><a href="#">Contact Us</a></li>
</ul>
</li>
<li class="submenu">
<a href="javascript:;">Features</a>
<ul>
<li><a href="#">Features Page 1</a></li>
<li><a href="#">Features Page 2</a></li>
<li><a href="#">Features Page 3</a></li>
<li><a href="https://templatemo.com/page/4" rel="nofollow" target="_blank">Template Page 4</a></li>
</ul>
</li>
<li class="scroll-to-section"><a href="#explore">Explore</a></li>
</ul>
<a class="menu-trigger">
<span>Menu</span>
</a>
<!-- ***** Menu End ***** -->
</nav>
</div>
</div>
</div>
</header>
