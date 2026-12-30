<?php
/** @var array $stats */
$storeName = (string) setting('store_name', 'Blue Essentials Ltd');
$threshold = (float) setting('free_shipping_threshold', 15000);
$storeAddress = (string) setting('store_address', '');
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
                <h1>Construction Journey Re-imagined.</h1>
                <p>Blue Essentials Ltd is a Kenyan enterprise based in Nairobi, specialising in the importation and supply of leading fasteners, fixings, fittings and accessories for the building and interiors industry.</p>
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
                <p>From MDF and gypsum screws to door locks, drawer rails, bathroom fittings, corner tapes and chrome pipes, we bring together the everyday components that complete a project properly. These are the details that decide whether a build is finished on time — and whether it stays that way.</p>
                <p><?= e($storeName) ?> was founded to make those essentials easier to buy. We import high quality and competitively priced products directly, hold real stock of the fast-moving lines, and supply hardware retailers, turnkey project contractors and individual home developers across Kenya.</p>
                <p>Our team understands quantities, schedules, sites and specifications. Tell us what the job needs and we will help you get the right stock there with as little fuss as possible.</p>
                <div class="about-story-actions">
                    <a class="btn btn-primary" href="<?= e(url('/shop')) ?>">Explore the catalogue <?= icon('arrow-right', 'icon-sm') ?></a>
                    <a class="btn btn-outline" href="<?= e(url('/contact')) ?>">Talk to our team</a>
                </div>
            </div>

            <div class="about-visual">
                <div class="about-visual-card">
                    <img src="<?= e(asset('assets/img/logo-mark.svg')) ?>" alt="" width="64" height="64">
                    <span class="about-visual-eyebrow">Built for the finished job</span>
                    <h3>Quality products.<br>Dependable supply.</h3>
                    <div class="about-stats">
                        <div><strong><?= (int) $stats['departments'] ?></strong><span>Core departments</span></div>
                        <div><strong><?= (int) $stats['product_lines'] ?>+</strong><span>Product lines in stock</span></div>
                        <div><strong><?= e(money($threshold)) ?></strong><span>Free delivery threshold</span></div>
                    </div>
                </div>
                <div class="about-visual-float">
                    <span class="about-float-icon"><?= icon('pin', 'icon-sm') ?></span>
                    <div><strong>Based in Nairobi</strong><span><?= e($storeAddress !== '' ? $storeAddress : 'Serving customers across Kenya') ?></span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section mission-section">
    <div class="container">
        <div class="section-head section-head-center">
            <div>
                <span class="eyebrow"><span class="eyebrow-dot"></span> Our purpose</span>
                <h2>Why we do what we do.</h2>
            </div>
        </div>
        <div class="mission-grid">
            <div class="mission-card">
                <span class="mission-icon"><?= icon('target') ?></span>
                <h3>Our mission</h3>
                <p>To make high quality, competitively priced fasteners, fixings, fittings and accessories readily available to Kenya’s construction and interiors trade — backed by responsive service that keeps every project moving.</p>
            </div>
            <div class="mission-card">
                <span class="mission-icon"><?= icon('sparkle') ?></span>
                <h3>Our vision</h3>
                <p>To be the first-choice supply partner for hardware retailers, project contractors and developers across the region — recognised for dependable products, honest pricing and a construction journey re-imagined.</p>
            </div>
        </div>
    </div>
</section>

<section class="section about-values-section">
    <div class="container">
        <div class="section-head section-head-center">
            <div>
                <span class="eyebrow"><span class="eyebrow-dot"></span> What we stand for</span>
                <h2>Three values we refuse to compromise on.</h2>
            </div>
        </div>
        <div class="values-grid values-grid-3">
            <div class="value-card">
                <span class="value-icon"><?= icon('shield') ?></span>
                <h3>Integrity</h3>
                <p>We do what we say we will do. Honest product descriptions, clear pricing and straight answers about stock, lead times and what is possible — before you commit.</p>
            </div>
            <div class="value-card">
                <span class="value-icon"><?= icon('check-circle') ?></span>
                <h3>Responsibility</h3>
                <p>We take ownership of every order from source to site. Stock is checked before dispatch, quantities are verified, and we stay reachable until your delivery arrives.</p>
            </div>
            <div class="value-card">
                <span class="value-icon"><?= icon('sparkle') ?></span>
                <h3>Innovation</h3>
                <p>We keep improving how hardware is sourced, presented and delivered — adding the right products, making ordering simple and helping our customers work smarter.</p>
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
                    <div><strong>Source</strong><p>We work with manufacturers who can meet consistent specifications at volume, bringing leading fastener, fixing and fitting brands to Kenya.</p></div>
                </div>
                <div class="process-step">
                    <span class="process-num">02</span>
                    <div><strong>Inspect &amp; receive</strong><p>Incoming stock is checked for finish, dimensions and completeness before it goes onto our shelves in Nairobi.</p></div>
                </div>
                <div class="process-step">
                    <span class="process-num">03</span>
                    <div><strong>Pick &amp; pack</strong><p>Orders are picked against your list, quantities checked and items packed for transit whether you need a single box or a project supply.</p></div>
                </div>
                <div class="process-step">
                    <span class="process-num">04</span>
                    <div><strong>Deliver or collect</strong><p>We dispatch to your site, office or preferred branch nationwide — and stay reachable until it arrives.</p></div>
                </div>
            </div>
        </div>
    </div>
</section>
