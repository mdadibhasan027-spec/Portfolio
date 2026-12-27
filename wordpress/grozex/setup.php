<?php
// Creates the pages and menu. Runs once from the installer; afterwards edit pages in WordPress.
function gxb_group($class, $inner) { return '<!-- wp:group {"className":"' . $class . '","layout":{"type":"default"}} --><div class="wp-block-group ' . $class . '">' . $inner . '</div><!-- /wp:group -->'; }
function gxb_h($n, $t) { $a = $n === 2 ? '' : ' {"level":' . $n . '}'; return "<!-- wp:heading$a --><h$n class=\"wp-block-heading\">$t</h$n><!-- /wp:heading -->"; }
function gxb_p($t, $class = '') { return $class ? "<!-- wp:paragraph {\"className\":\"$class\"} --><p class=\"$class\">$t</p><!-- /wp:paragraph -->" : "<!-- wp:paragraph --><p>$t</p><!-- /wp:paragraph -->"; }
function gxb_buttons($list) {
    $o = '<!-- wp:buttons --><div class="wp-block-buttons">';
    foreach ($list as $i => [$label, $url]) {
        $attr = $i ? ' {"className":"is-style-outline"}' : '';
        $cls = $i ? ' is-style-outline' : '';
        $o .= "<!-- wp:button$attr --><div class=\"wp-block-button$cls\"><a class=\"wp-block-button__link wp-element-button\" href=\"$url\">$label</a></div><!-- /wp:button -->";
    }
    return $o . '</div><!-- /wp:buttons -->';
}
function gxb_cards($items, $class = 'gx-grid') {
    $o = '';
    foreach ($items as $c) $o .= gxb_group('gx-card', (isset($c[2]) ? gxb_p($c[2], 'gx-tag') : '') . gxb_h(3, $c[0]) . ($c[1] !== '' ? gxb_p($c[1]) : ''));
    return gxb_group($class, $o);
}
function gxb_section($inner, $class = '') { return gxb_group(trim("gx-section $class"), gxb_group('gx-wrap', $inner)); }
function gxb_hero($eyebrow, $title, $text, $buttons = []) {
    return gxb_section(gxb_p($eyebrow, 'gx-eyebrow') . gxb_h(1, $title) . gxb_p($text) . ($buttons ? gxb_buttons($buttons) : ''), 'dark gx-hero');
}

function grozex_setup() {
    $home = home_url('/');
    $services = [
        ['Website design and development', 'Company, business and portfolio websites that load fast and work well on every phone.'],
        ['E-commerce solutions', 'Online shops with product management, orders and delivery tracking.'],
        ['Custom software development', 'ERP, POS, CRM, HR, accounting and school management systems built around your work.'],
        ['Mobile app development', 'Android and iOS apps for your customers and your team.'],
        ['SEO services', 'Keyword research, on-page and technical SEO, and local SEO to help customers find you.'],
        ['Digital marketing', 'Social media management, content and paid ad campaigns with clear reporting.'],
        ['Graphic design and branding', 'Logo, brand identity, social media creatives and printed materials.'],
        ['Project management tools', 'Tools that keep tasks, deadlines and team progress in one place.'],
        ['SaaS development', 'Subscription software taken from idea to launch, with accounts, billing and dashboard.'],
        ['AI chatbot and automation', 'Chatbots and automated workflows that save your team time.'],
        ['API development and integration', 'Connect your website, software, payments and other services.'],
        ['Maintenance and support', 'Updates, backups, security checks and fixes after launch.'],
    ];
    $steps = gxb_cards([
        ['Discovery', 'We listen to your goals and understand your business.'],
        ['Proposal', 'You get the scope, timeline and price in writing.'],
        ['Design', 'You review and approve the design first.'],
        ['Development', 'We build in stages and keep you updated.'],
        ['Launch', 'We test everything and go live.'],
        ['Support', 'We stay with you to maintain and improve.'],
    ], 'gx-grid gx-steps');
    $work = [
        ['Transcript API', 'Product website, customer dashboard, documentation and billing for a subscription service.', 'SaaS platform'],
        ['SoldComps', 'Website and service for checking eBay sold prices.', 'Web product'],
        ['School management system', 'Online school software with a student portal.', 'Custom software'],
    ];
    $cta = gxb_section(gxb_h(2, 'Have a project in mind?') . gxb_p('Tell us what you need. We will reply with questions or a proposal.') . gxb_buttons([['Get a free consultation', $home . 'contact/']]), 'dark');
    $faq = '';
    foreach ([
        ['What services do you provide?', 'Websites, e-commerce, custom software, mobile apps, SEO, digital marketing, design and project management tools.'],
        ['How much does a project cost?', 'It depends on the scope. We give you a written price before work starts.'],
        ['How long does a website take?', 'It depends on the size of the site. You get a timeline with the proposal.'],
        ['Do you provide support after launch?', 'Yes. We offer maintenance, updates and fixes.'],
        ['Do you work with clients outside Bangladesh?', 'Yes, we work with clients remotely.'],
    ] as [$q, $a]) $faq .= "<!-- wp:details --><details class=\"wp-block-details\"><summary>$q</summary>" . gxb_p($a) . '</details><!-- /wp:details -->';

    $intro = gxb_group('gx-col', gxb_p('IT company in Dhaka', 'gx-eyebrow') . gxb_h(1, 'Technology and marketing that grow your business') . gxb_p('Grozex designs websites, builds software and apps, and helps you reach customers through SEO and digital marketing.') . gxb_buttons([['Get a free consultation', $home . 'contact/'], ['View our services', $home . 'services/']]));
    $panel = gxb_group('gx-panel', gxb_p('<strong>Build</strong><br>Websites, online shops, software and apps', 'gx-tile') . gxb_p('<strong>Grow</strong><br>SEO, social media and paid campaigns', 'gx-tile') . gxb_p('<strong>Brand</strong><br>Logo, identity and creative design', 'gx-tile') . gxb_p('<strong>Manage</strong><br>Project tools, automation and support', 'gx-tile'));
    $front = gxb_section(gxb_group('gx-hero-grid', $intro . $panel), 'dark gx-hero')
        . gxb_section(gxb_h(2, 'Our services') . gxb_p('Everything your business needs online, from one team.', 'gx-lead') . gxb_cards($services), 'alt')
        . gxb_section(gxb_group('gx-split', gxb_group('gx-col', gxb_h(2, 'About Grozex') . gxb_buttons([['More about us', $home . 'about/']])) . gxb_group('gx-col', gxb_p('Grozex is an IT company based in Mohammadpur, Dhaka. We help businesses, institutions and startups use technology to work better and sell more.') . gxb_p('One team handles design, development and marketing, so you do not have to manage several vendors.'))))
        . gxb_section(gxb_h(2, 'Why choose us') . gxb_cards([['One team for everything', 'Design, development, SEO and marketing under one roof.'], ['Clear pricing', 'Scope and price agreed in writing before we start.'], ['Built for results', 'We plan around your business goal, not only the looks.'], ['Support after launch', 'We stay available for updates and fixes.']]), 'alt')
        . gxb_section(gxb_h(2, 'Our work') . gxb_cards($work) . gxb_buttons([['See portfolio', $home . 'portfolio/']]))
        . gxb_section(gxb_h(2, 'How we work') . $steps, 'alt')
        . gxb_section(gxb_h(2, 'Industries we serve') . gxb_cards([['Education', ''], ['E-commerce and retail', ''], ['Healthcare', ''], ['Real estate', ''], ['Restaurants and hospitality', ''], ['Government and NGOs', ''], ['Manufacturing', ''], ['Startups', '']]))
        . gxb_section(gxb_h(2, 'Technologies we use') . gxb_cards([['Web', 'WordPress, PHP, JavaScript, Node.js'], ['Software and data', 'Python, FastAPI, PostgreSQL'], ['Apps', 'Android and cross-platform'], ['Marketing', 'Google and Meta tools']]), 'alt')
        . gxb_section(gxb_h(2, 'Frequently asked questions') . $faq)
        . $cta;

    $pages = [
        'home' => ['Home', $front],
        'about' => ['About', gxb_hero('About us', 'A team that plans it and builds it', 'Grozex is an IT company in Dhaka offering software, web, app and digital marketing services.')
            . gxb_section(gxb_cards([['Our mission', 'Help businesses grow with practical technology.'], ['Our vision', 'To be a trusted technology partner for businesses at home and abroad.'], ['Our values', 'Honest advice, quality work and on-time communication.']]))
            . gxb_section(gxb_h(2, 'Leadership') . gxb_cards([['Founder', 'Profile coming soon'], ['Co-founder', 'Profile coming soon']], 'gx-grid gx-team'), 'alt') . $cta],
        'services' => ['Services', gxb_hero('Services', 'IT and digital marketing services', 'Choose one service or let us handle your whole digital presence.') . gxb_section(gxb_cards($services), 'alt') . gxb_section(gxb_h(2, 'How we work') . $steps) . $cta],
        'portfolio' => ['Portfolio', gxb_hero('Portfolio', 'Our work', 'A selection of projects we have built.') . gxb_section(gxb_cards($work), 'alt') . $cta],
        'contact' => ['Contact', gxb_hero('Contact', 'Let us talk about your project', 'Send us a message and we will get back to you.')
            . gxb_section(gxb_group('gx-split', gxb_group('gx-col', gxb_h(2, 'Our office') . gxb_p('House 8, Road 1, Future Town,<br>Mohammadpur, Dhaka') . gxb_p('<a href="mailto:hello@grozex.com">hello@grozex.com</a>')) . gxb_group('gx-col', '<!-- wp:shortcode -->[grozex_contact]<!-- /wp:shortcode -->')))],
        'privacy-policy' => ['Privacy Policy', gxb_section(gxb_h(1, 'Privacy policy') . gxb_p('We collect the details you send through our contact form (name, email, phone and message) and use them only to reply to you and to work with you.') . gxb_p('We do not sell your information. Our hosting and email providers process it so that the site can work.') . gxb_p('To see, correct or delete your information, email hello@grozex.com.'))],
    ];

    kses_remove_filters();
    $ids = [];
    foreach ($pages as $slug => [$title, $content]) {
        $old = get_page_by_path($slug);
        $data = ['post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $title, 'post_content' => wp_slash($content)];
        if ($old) $data['ID'] = $old->ID;
        $ids[$slug] = wp_insert_post($data, true);
        if (is_wp_error($ids[$slug])) exit('page failed: ' . $slug);
    }
    // Hide the WordPress sample content without deleting it.
    foreach ([['hello-world', 'post'], ['sample-page', 'page']] as [$slug, $type]) {
        $p = get_page_by_path($slug, OBJECT, $type);
        if ($p) wp_update_post(['ID' => $p->ID, 'post_status' => 'draft']);
    }
    update_option('blogname', 'Grozex');
    update_option('blogdescription', 'IT company in Dhaka');
    update_option('show_on_front', 'page');
    update_option('page_on_front', $ids['home']);

    $menu = wp_get_nav_menu_object('Grozex main');
    $menu_id = $menu ? $menu->term_id : wp_create_nav_menu('Grozex main');
    if (!$menu) foreach (['home', 'services', 'portfolio', 'about', 'contact'] as $slug) {
        wp_update_nav_menu_item($menu_id, 0, ['menu-item-title' => $pages[$slug][0], 'menu-item-object' => 'page', 'menu-item-object-id' => $ids[$slug], 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish']);
    }
    set_theme_mod('nav_menu_locations', ['main' => $menu_id]);

    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/misc.php';
    global $wp_rewrite;
    $wp_rewrite->set_permalink_structure('/%postname%/');
    $wp_rewrite->flush_rules(true);
}
