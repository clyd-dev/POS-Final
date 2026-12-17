<?php
$base = BASE_URL;
$landingAssets = $base . '/assets/landing';
$foodAssets = $base . '/assets/feane/images';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Feane POS — Restaurant Point of Sale</title>
    <meta name="description" content="Feane POS is an all-in-one restaurant point of sale for faster checkout, live inventory, clear sales reports and a beautiful customer menu.">
    <meta name="theme-color" content="#0b1118">
    <link rel="icon" type="image/png" href="<?php echo $foodAssets; ?>/favicon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $landingAssets; ?>/css/landing.css">
</head>
<body class="landing">
<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header" id="siteHeader">
    <div class="container nav-wrap">
        <a class="brand" href="<?php echo $base; ?>/" aria-label="Feane POS home">
            <span class="brand-mark"><i class="fas fa-utensils"></i></span>
            <span class="brand-text">Feane<em>POS</em></span>
        </a>

        <nav class="nav-links" id="navLinks" aria-label="Primary navigation">
            <a href="#features">Features</a>
            <a href="#showcase">Showcase</a>
            <a href="#how-it-works">How it works</a>
            <a href="#menu">Menu preview</a>
            <a href="#faq">FAQ</a>
            <div class="nav-mobile-actions">
                <a class="btn btn-primary" href="<?php echo $base; ?>/auth/login"><i class="fas fa-right-to-bracket"></i> Staff login</a>
                <a class="btn btn-outline-light" href="<?php echo $base; ?>/customer/menu"><i class="fas fa-book-open"></i> Customer menu</a>
            </div>
        </nav>

        <div class="nav-actions">
            <a class="btn btn-ghost-light" href="<?php echo $base; ?>/customer/menu"><i class="fas fa-book-open"></i> Customer menu</a>
            <a class="btn btn-primary" href="<?php echo $base; ?>/auth/login"><i class="fas fa-right-to-bracket"></i> Staff login</a>
            <button class="nav-toggle" id="navToggle" type="button" aria-label="Toggle navigation" aria-expanded="false" aria-controls="navLinks">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
</header>

<main id="main">

    <!-- ============================== HERO ============================== -->
    <section class="hero">
        <div class="hero-bg" aria-hidden="true">
            <img src="<?php echo $landingAssets; ?>/images/restaurant-interior.jpg" alt="">
        </div>

        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="eyebrow-pill"><span class="pulse-dot"></span> All-in-one restaurant POS</span>
                <h1>Sell faster. <span class="hl">Track everything.</span> Run a smarter restaurant.</h1>
                <p class="lead">Feane POS brings your counter, kitchen, stock and sales into one beautifully simple screen — so your team can focus on guests, not paperwork.</p>

                <div class="hero-cta">
                    <a class="btn btn-primary btn-lg" href="<?php echo $base; ?>/auth/login">
                        Open the POS <i class="fas fa-arrow-right"></i>
                    </a>
                    <a class="btn btn-outline-light btn-lg" href="<?php echo $base; ?>/customer/menu">
                        <i class="fas fa-book-open"></i> View customer menu
                    </a>
                </div>

                <ul class="hero-points">
                    <li><i class="fas fa-circle-check"></i> Instant checkout</li>
                    <li><i class="fas fa-circle-check"></i> Live stock updates</li>
                    <li><i class="fas fa-circle-check"></i> Daily sales reports</li>
                </ul>
            </div>

            <div class="hero-visual" aria-hidden="true">
                <div class="pos-window">
                    <div class="pos-topbar">
                        <div class="traffic"><span></span><span></span><span></span></div>
                        <div class="pos-title"><i class="fas fa-utensils"></i> Feane POS <span>/ New order</span></div>
                        <div class="pos-user"><span class="avatar">AD</span><span>Admin</span></div>
                    </div>

                    <div class="pos-body">
                        <div class="pos-menu">
                            <div class="pos-search">
                                <i class="fas fa-magnifying-glass"></i> Search menu…
                                <span class="kbd">Ctrl K</span>
                            </div>
                            <div class="pos-chips">
                                <span class="chip active">All</span>
                                <span class="chip">Pizza</span>
                                <span class="chip">Burgers</span>
                                <span class="chip">Sides</span>
                                <span class="chip">Pasta</span>
                            </div>
                            <div class="pos-items">
                                <div class="dish">
                                    <div class="dish-img tone-1"><img src="<?php echo $foodAssets; ?>/f3.png" alt=""></div>
                                    <div class="dish-meta"><strong>Margherita Pizza</strong><span>$12.50</span></div>
                                </div>
                                <div class="dish">
                                    <div class="dish-img tone-2"><img src="<?php echo $foodAssets; ?>/f8.png" alt=""></div>
                                    <div class="dish-meta"><strong>Classic Burger</strong><span>$8.50</span></div>
                                </div>
                                <div class="dish">
                                    <div class="dish-img tone-3"><img src="<?php echo $foodAssets; ?>/f5.png" alt=""></div>
                                    <div class="dish-meta"><strong>Truffle Fries</strong><span>$5.50</span></div>
                                </div>
                                <div class="dish">
                                    <div class="dish-img tone-4"><img src="<?php echo $foodAssets; ?>/f4.png" alt=""></div>
                                    <div class="dish-meta"><strong>Creamy Pasta</strong><span>$9.80</span></div>
                                </div>
                            </div>
                        </div>

                        <aside class="pos-ticket">
                            <div class="ticket-head">
                                <span>Order <strong>#1042</strong></span>
                                <span class="badge-dine">Dine in</span>
                            </div>
                            <div class="ticket-lines">
                                <div class="t-line"><span><b>2×</b> Margherita Pizza</span><span>$25.00</span></div>
                                <div class="t-line"><span><b>1×</b> Classic Burger</span><span>$8.50</span></div>
                                <div class="t-line"><span><b>1×</b> Truffle Fries</span><span>$5.50</span></div>
                                <div class="t-line"><span><b>1×</b> Creamy Pasta</span><span>$9.80</span></div>
                            </div>
                            <div class="ticket-sum">
                                <div><span>Subtotal</span><span>$48.80</span></div>
                                <div><span>Tax (8%)</span><span>$3.90</span></div>
                                <div class="total"><span>Total</span><span>$52.70</span></div>
                            </div>
                            <div class="ticket-pay">
                                <span><i class="fas fa-credit-card"></i> Charge</span>
                                <span>$52.70</span>
                            </div>
                        </aside>
                    </div>
                </div>

                <div class="float-card float-sales">
                    <div class="fc-icon green"><i class="fas fa-arrow-trend-up"></i></div>
                    <div><span>Today's sales</span><strong>$2,480.50</strong></div>
                    <em>+12.4%</em>
                </div>

                <div class="float-card float-order">
                    <div class="fc-icon amber"><i class="fas fa-circle-check"></i></div>
                    <div><span>Order #1041</span><strong>Paid · $18.20</strong></div>
                </div>

                <div class="float-card float-stock">
                    <div class="fc-icon rose"><i class="fas fa-triangle-exclamation"></i></div>
                    <div><span>Low stock</span><strong>Fresh Basil · 4 left</strong></div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="hero-stats">
                <div class="stat">
                    <span class="stat-ic"><i class="fas fa-bolt"></i></span>
                    <div><strong>Fast checkout</strong><span>Tap-friendly order screen</span></div>
                </div>
                <div class="stat">
                    <span class="stat-ic"><i class="fas fa-boxes-stacked"></i></span>
                    <div><strong>Live inventory</strong><span>Stock syncs with every order</span></div>
                </div>
                <div class="stat">
                    <span class="stat-ic"><i class="fas fa-chart-line"></i></span>
                    <div><strong>Clear reports</strong><span>Daily sales &amp; order history</span></div>
                </div>
                <div class="stat">
                    <span class="stat-ic"><i class="fas fa-mobile-screen-button"></i></span>
                    <div><strong>Customer menu</strong><span>Public, mobile-ready menu</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================== FEATURES ============================== -->
    <section class="section features" id="features">
        <div class="container">
            <div class="section-head reveal">
                <span class="eyebrow">Everything in one place</span>
                <h2>One system for the <span class="hl-dark">whole shift</span></h2>
                <p>From the first order of the day to the final sales report, Feane POS keeps every part of your restaurant in sync.</p>
            </div>

            <div class="feature-grid">
                <article class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                    <h3>Lightning-fast orders</h3>
                    <p>Build a ticket in seconds with a clean, tap-friendly interface that keeps the queue moving and totals crystal clear.</p>
                </article>

                <article class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-boxes-stacked"></i></div>
                    <h3>Inventory that keeps up</h3>
                    <p>Stock is deducted automatically when orders are placed and restored when they are cancelled — no manual tallying required.</p>
                </article>

                <article class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                    <h3>Sales at a glance</h3>
                    <p>Daily sales summaries and complete order history show exactly how service is going and what is selling best.</p>
                </article>

                <article class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-clipboard-list"></i></div>
                    <h3>Effortless menu control</h3>
                    <p>Update categories, prices and availability, and upload dish photos that are stored safely in your database.</p>
                </article>

                <article class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-users"></i></div>
                    <h3>Staff accounts &amp; roles</h3>
                    <p>Give admins full control and cashiers a focused checkout workspace, with securely hashed passwords and easy password changes.</p>
                </article>

                <article class="feature-card reveal">
                    <div class="feature-icon"><i class="fas fa-mobile-screen-button"></i></div>
                    <h3>A customer menu that shines</h3>
                    <p>Share a beautiful, mobile-friendly menu that opens on any phone — no app install and no staff login required.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- ============================== SHOWCASE ============================== -->
    <section class="section showcase" id="showcase">
        <div class="container showcase-grid">
            <div class="showcase-media reveal">
                <div class="media-frame">
                    <img src="<?php echo $landingAssets; ?>/images/pos-terminal.jpg" alt="A cashier taking a card payment at a modern point of sale terminal">
                </div>
                <div class="float-card float-pay">
                    <div class="fc-icon green"><i class="fas fa-circle-check"></i></div>
                    <div><span>Payment approved</span><strong>Order #1042 · $52.70</strong></div>
                </div>
                <div class="float-card float-sync">
                    <div class="fc-icon amber"><i class="fas fa-boxes-stacked"></i></div>
                    <div><span>Inventory updated</span><strong>Stock synced automatically</strong></div>
                </div>
            </div>

            <div class="showcase-copy reveal">
                <span class="eyebrow light">Built for busy service</span>
                <h2>From order to receipt in seconds.</h2>
                <p>The counter is where the rush happens. Feane POS keeps every tap quick, every total accurate and every stock count up to date.</p>

                <ul class="check-list">
                    <li>
                        <span class="check-ic"><i class="fas fa-check"></i></span>
                        <div>
                            <strong>Tap, build, charge</strong>
                            <p>Add dishes to the ticket, review quantities and totals, then finish the sale with a clear, printable receipt.</p>
                        </div>
                    </li>
                    <li>
                        <span class="check-ic"><i class="fas fa-check"></i></span>
                        <div>
                            <strong>Stock that updates itself</strong>
                            <p>Every placed order deducts ingredients from inventory. Cancellations restore stock and reverse the sale in the summary.</p>
                        </div>
                    </li>
                    <li>
                        <span class="check-ic"><i class="fas fa-check"></i></span>
                        <div>
                            <strong>Numbers you can trust</strong>
                            <p>Sales summaries, order history and low-stock alerts stay in one dashboard, ready whenever you need them.</p>
                        </div>
                    </li>
                </ul>

                <a class="btn btn-primary" href="<?php echo $base; ?>/auth/login">
                    Try the live demo <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ============================== HOW IT WORKS ============================== -->
    <section class="section how" id="how-it-works">
        <div class="container">
            <div class="section-head reveal">
                <span class="eyebrow">How it works</span>
                <h2>Up and running in <span class="hl-dark">three simple steps</span></h2>
                <p>No complicated setup and no training manual. Your team can start taking orders right away.</p>
            </div>

            <div class="steps">
                <article class="step-card reveal" data-step="01">
                    <span class="step-num">01</span>
                    <h3>Sign in as staff</h3>
                    <p>Open the dashboard with your admin or cashier account. Roles keep the right tools in the right hands.</p>
                </article>

                <article class="step-card reveal" data-step="02">
                    <span class="step-num">02</span>
                    <h3>Build the order</h3>
                    <p>Pick dishes from the visual menu, review the ticket and totals, then charge and hand over the receipt.</p>
                </article>

                <article class="step-card reveal" data-step="03">
                    <span class="step-num">03</span>
                    <h3>Watch stock &amp; sales update</h3>
                    <p>Inventory deducts automatically and the sales summary records every paid or cancelled order as it happens.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- ============================== CUSTOMER MENU ============================== -->
    <section class="section menu-preview" id="menu">
        <div class="container menu-grid">
            <div class="menu-copy reveal">
                <span class="eyebrow">Guest experience</span>
                <h2>A menu your guests will actually <span class="hl-dark">want to browse</span></h2>
                <p>Share one link and let customers explore your dishes from their phone. The public menu stays in sync with the items you manage in the dashboard.</p>

                <ul class="mini-points">
                    <li><i class="fas fa-circle-check"></i> Beautiful dish photos, names and prices on any screen</li>
                    <li><i class="fas fa-circle-check"></i> Category filters make it easy to find a favourite</li>
                    <li><i class="fas fa-circle-check"></i> No login needed — only available items are shown</li>
                </ul>

                <a class="btn btn-dark" href="<?php echo $base; ?>/customer/menu">
                    Open customer menu <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="phone-wrap reveal" aria-hidden="true">
                <div class="phone">
                    <div class="phone-notch"></div>
                    <div class="phone-screen">
                        <div class="phone-hero">
                            <div class="phone-brand">
                                <span class="brand-mark small"><i class="fas fa-utensils"></i></span> Feane
                            </div>
                            <span class="phone-pill">Open now · Dine in &amp; takeaway</span>
                            <h3>Fresh from our kitchen</h3>
                        </div>

                        <div class="phone-cats">
                            <span class="active">All</span>
                            <span>Pizza</span>
                            <span>Burgers</span>
                            <span>Pasta</span>
                        </div>

                        <div class="phone-item">
                            <div class="pi-img tone-1"><img src="<?php echo $foodAssets; ?>/f3.png" alt=""></div>
                            <div><strong>Margherita Pizza</strong><span class="pi-price">$12.50</span></div>
                            <span class="pi-add"><i class="fas fa-plus"></i></span>
                        </div>

                        <div class="phone-item">
                            <div class="pi-img tone-2"><img src="<?php echo $foodAssets; ?>/f8.png" alt=""></div>
                            <div><strong>Classic Burger</strong><span class="pi-price">$8.50</span></div>
                            <span class="pi-add"><i class="fas fa-plus"></i></span>
                        </div>

                        <div class="phone-item">
                            <div class="pi-img tone-4"><img src="<?php echo $foodAssets; ?>/f7.png" alt=""></div>
                            <div><strong>Pasta Bowl</strong><span class="pi-price">$9.80</span></div>
                            <span class="pi-add"><i class="fas fa-plus"></i></span>
                        </div>
                    </div>
                </div>

                <div class="float-card float-menu">
                    <div class="fc-icon amber"><i class="fas fa-mobile-screen-button"></i></div>
                    <div><span>Customer menu</span><strong>Works on any phone</strong></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================== FAQ ============================== -->
    <section class="section faq" id="faq">
        <div class="container narrow">
            <div class="section-head reveal">
                <span class="eyebrow">Good to know</span>
                <h2>Questions, <span class="hl-dark">answered</span></h2>
                <p>A few quick details about how Feane POS works day to day.</p>
            </div>

            <div class="faq-list reveal">
                <details class="faq-item" open>
                    <summary>Do I need to install any software? <i class="fas fa-chevron-down"></i></summary>
                    <p>Not at all. Feane POS runs in the browser on a desktop, tablet or phone. Staff simply sign in from any device with an internet connection.</p>
                </details>

                <details class="faq-item">
                    <summary>How does inventory stay accurate? <i class="fas fa-chevron-down"></i></summary>
                    <p>Stock levels are checked when an order is placed and deducted automatically. If an order is cancelled, the stock is restored and its contribution to the sales summary is reversed.</p>
                </details>

                <details class="faq-item">
                    <summary>Can guests see the menu without logging in? <i class="fas fa-chevron-down"></i></summary>
                    <p>Yes. The <a class="hl-dark" href="<?php echo $base; ?>/customer/menu"><strong>Customer menu</strong></a> is public and shows the dishes currently marked as available. The dashboard, checkout and reports require a staff login.</p>
                </details>

                <details class="faq-item">
                    <summary>How are staff accounts managed? <i class="fas fa-chevron-down"></i></summary>
                    <p>Admins can create and manage users, assign Admin or Cashier roles, and reset passwords. Passwords are stored securely using hashing, and staff can change their own password at any time. The demo login is <code>admin</code> / <code>admin123</code> — change it after setup.</p>
                </details>

                <details class="faq-item">
                    <summary>Where is restaurant data stored? <i class="fas fa-chevron-down"></i></summary>
                    <p>Orders, menu items, inventory and sales summaries live in your MySQL or TiDB database. Dish photos are stored securely in the database too, so they load reliably even on serverless hosting.</p>
                </details>

                <details class="faq-item">
                    <summary>Does it work on a tablet at the counter? <i class="fas fa-chevron-down"></i></summary>
                    <p>Yes. The staff dashboard and customer menu are both responsive and touch-friendly, so a tablet makes a great counter companion alongside a traditional monitor.</p>
                </details>
            </div>
        </div>
    </section>

    <!-- ============================== CTA ============================== -->
    <section class="cta-band">
        <div class="cta-bg" aria-hidden="true">
            <img src="<?php echo $landingAssets; ?>/images/restaurant-interior.jpg" alt="">
        </div>
        <div class="container">
            <div class="cta-card reveal">
                <div>
                    <span class="eyebrow light">Ready when you are</span>
                    <h2>Take the next order with Feane POS.</h2>
                    <p>Sign in with the demo account and explore the full dashboard, menu, inventory and sales reports.</p>
                </div>
                <div class="cta-actions">
                    <a class="btn btn-primary btn-lg" href="<?php echo $base; ?>/auth/login">
                        Staff login <i class="fas fa-arrow-right"></i>
                    </a>
                    <a class="btn btn-outline-light btn-lg" href="<?php echo $base; ?>/customer/menu">
                        View menu
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="brand" href="<?php echo $base; ?>/" aria-label="Feane POS home">
                <span class="brand-mark"><i class="fas fa-utensils"></i></span>
                <span class="brand-text">Feane<em>POS</em></span>
            </a>
            <p>The all-in-one point of sale for restaurants, cafés and bars — fast checkout, live inventory, clear reports and a customer menu that looks great everywhere.</p>
        </div>

        <div class="footer-col">
            <h4>Product</h4>
            <a href="#features">Features</a>
            <a href="#showcase">Showcase</a>
            <a href="#how-it-works">How it works</a>
            <a href="#faq">FAQ</a>
        </div>

        <div class="footer-col">
            <h4>Quick access</h4>
            <a href="<?php echo $base; ?>/auth/login">Staff login</a>
            <a href="<?php echo $base; ?>/customer/menu">Customer menu</a>
        </div>

        <div class="footer-col">
            <h4>Demo access</h4>
            <p>Username: <code>admin</code><br>Password: <code>admin123</code></p>
        </div>
    </div>

    <div class="container footer-bottom">
        <span>&copy; <?php echo date('Y'); ?> Feane POS. Restaurant point of sale.</span>
        <span>Built with PHP &amp; MySQL</span>
    </div>
</footer>

<script src="<?php echo $landingAssets; ?>/js/landing.js" defer></script>
</body>
</html>
