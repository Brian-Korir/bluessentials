<?php
/** @var array $stats */
$storeName = (string) setting('store_name', 'BluEssentials Hardware');
$threshold = (float) setting('free_shipping_threshold', 15000);
?>

<section class="page-head page-head-about">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(url('/')) ?>">Home</a><span>/</span>
            <span class="is-current">About us</span>
        </nav>
        <div class="page-head-row">
            <div>
                <span class="eyebrow"><span class="eyebrow-dot"></span> About <?= e($storeName) ?></span>
                <h1>Good hardware shouldn’t be hard to find, specify or deliver.</h1>
                <p>We are a hardware importer and supplier focused on the fittings and finishes that keep homes, offices and construction sites moving.</p>
            </div>
        </div>
    </div>
</section>

<section class="section about-story-section">
    <div class="container">
        <div class="about-story">
            <div class="about-story-copy">
                <span class="eyebrow"><span class="eyebrow-dot"></span> Who we are</span>
                <h2>One dependable source for the parts that finish the job.</h2>
                <p>Door hinges that still line up after a thousand openings. Pipes and valves that hold pressure. Tiles, adhesives and sealants that look right and last. These are the details that decide whether a project is handed over on time — and whether it stays that way.</p>
                <p><?= e($storeName) ?> was built to take the guesswork out of buying them. We import in volume, keep the fast-moving lines in stock, and price them so that contractors, developers, tradespeople and homeowners can all buy well.</p>
                <p>Our team speaks your language: quantities, schedules, sites and specifications. Tell us what the job needs and we will help you get the right stock there with as little fuss as possible.</p>
                <div class="about-story-actions">
                    <a class="btn btn-primary" href="<?= e(url('/shop')) ?>">Explore the catalogue <?= icon('arrow-right', 'icon-sm') ?></a>
                    <a class="btn btn-outline" href="<?= e(url('/contact')) ?>">Talk to our team</a>
                </div>
            </div>

            <div class="about-visual">
                <div class="about-visual-card">
                    <img src="<?= e(asset('assets/img/logo-mark.svg')) ?>" alt="" width="64" height="64">
                    <span class="about-visual-eyebrow">Built for the finished job</span>
                    <h3>Trade-grade stock.<br>Straightforward service.</h3>
                    <div class="about-stats">
                        <div><strong><?= (int) $stats['departments'] ?></strong><span>Core departments</span></div>
                        <div><strong><?= (int) $stats['product_lines'] ?>+</strong><span>Product lines in stock</span></div>
                        <div><strong><?= e(money($threshold)) ?></strong><span>Free delivery threshold</span></div>
                    </div>
                </div>
                <div class="about-visual-float">
                    <span class="about-float-icon"><?= icon('truck', 'icon-sm') ?></span>
                    <div><strong>Nationwide dispatch</strong><span>Delivered to site or branch</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section about-values-section">
    <div class="container">
        <div class="section-head section-head-center">
            <div>
                <span class="eyebrow"><span class="eyebrow-dot"></span> What we stand for</span>
                <h2>Four things we refuse to compromise on.</h2>
            </div>
        </div>
        <div class="values-grid">
            <div class="value-card">
                <span class="value-icon"><?= icon('shield') ?></span>
                <h3>Stock we can stand behind</h3>
                <p>We choose lines for finish, fit and durability — then check them before they reach your site. If a batch isn’t right, it doesn’t go out.</p>
            </div>
            <div class="value-card">
                <span class="value-icon"><?= icon('tag') ?></span>
                <h3>Importer pricing</h3>
                <p>Buying direct in volume means fewer margins stacked on top of each other. You get trade-grade quality at a price that works for your project.</p>
            </div>
            <div class="value-card">
                <span class="value-icon"><?= icon('truck') ?></span>
                <h3>Delivery you can plan around</h3>
                <p>Clear flat-rate delivery, free over <?= e(money($threshold)) ?>, and honest timelines. We tell you what is possible before you commit.</p>
            </div>
            <div class="value-card">
                <span class="value-icon"><?= icon('headset') ?></span>
                <h3>People who pick up</h3>
                <p>Questions about sizes, threads, quantities or matching an existing fitting? Talk to a real person who knows the catalogue.</p>
            </div>
        </div>
    </div>
</section>

<section class="section about-process-section">
    <div class="container">
        <div class="process-panel">
            <div class="process-copy">
                <span class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> How we bring stock to you</span>
                <h2>From source to site, with a check at every step.</h2>
                <p>Our model is simple: concentrate on the products that matter, import them properly, hold real stock, and fulfil orders quickly and accurately.</p>
            </div>
            <div class="process-steps">
                <div class="process-step">
                    <span class="process-num">01</span>
                    <div><strong>Source</strong><p>We work with manufacturers who can meet consistent specifications at volume.</p></div>
                </div>
                <div class="process-step">
                    <span class="process-num">02</span>
                    <div><strong>Inspect &amp; receive</strong><p>Incoming stock is checked for finish, dimensions and completeness before it goes on the shelf.</p></div>
                </div>
                <div class="process-step">
                    <span class="process-num">03</span>
                    <div><strong>Pick &amp; pack</strong><p>Orders are picked against your list, quantities checked and items packed for transit.</p></div>
                </div>
                <div class="process-step">
                    <span class="process-num">04</span>
                    <div><strong>Deliver or collect</strong><p>We dispatch to your site, office or preferred branch and stay reachable until it arrives.</p></div>
                </div>
            </div>
        </div>
    </div>
</section>
