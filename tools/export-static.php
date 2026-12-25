<?php
// Exports the PHP site as plain HTML for GitHub Pages. The PHP files are only read, never changed.
// Usage: php tools/export-static.php <output folder> <public address>
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
if ($argc !== 3) { fwrite(STDERR, "Usage: php tools/export-static.php <output folder> <public address>\n"); exit(1); }

$root = dirname(__DIR__);
require $root . '/includes/config.php';
$out = rtrim($argv[1], '/');
$url = rtrim($argv[2], '/');
$base = rtrim(parse_url($url, PHP_URL_PATH) ?? '', '/');

function stop(string $m): never { fwrite(STDERR, "$m\n"); exit(1); }
function put(string $file, string $text): void {
    if (!is_dir(dirname($file))) mkdir(dirname($file), 0755, true);
    file_put_contents($file, $text);
}
if (is_dir($out) && array_diff(scandir($out), ['.', '..', '.git'])) stop("$out is not empty");

$form = str_replace('{{EMAIL}}', CONTACT_EMAIL, file_get_contents(__DIR__ . '/static-form.html'));
$privacy = [
    'This policy covers grozex.com.' => 'This policy covers the Grozex website.',
    'We collect what you type into the contact form and use it to answer you.' => 'We receive only what you choose to email us, and use it to answer you.',
    'The contact form asks for your name, email address, company (optional) and message.' => 'The contact form prepares a draft in your own email app. We receive your name, email address, company and message only if you send it.',
];

$pages = ['index.php' => 'index.html', '404.php' => '404.html'];
foreach (['services', 'work', 'work/transcript-api', 'about', 'contact', 'privacy'] as $p) $pages["$p/index.php"] = "$p/index.html";

foreach ($pages as $src => $dest) {
    exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg("$root/$src"), $lines, $code);
    $html = implode("\n", $lines) . "\n";
    $lines = [];
    if ($code || !str_contains($html, '</html>')) stop("Could not render $src");

    $html = preg_replace_callback('~<form class="form".*?</form>~s', fn() => trim($form), $html, -1, $n);
    if ($n !== (in_array($src, ['index.php', 'contact/index.php']) ? 1 : 0)) stop("Unexpected contact form in $src");
    if ($src === 'privacy/index.php') foreach ($privacy as $a => $b) {
        if (!str_contains($html, $a)) stop("Privacy text changed: update tools/export-static.php");
        $html = str_replace($a, $b, $html);
    }
    // Links are relative so the site works in a subfolder. The 404 page can appear at any depth, so it can't be.
    $up = $dest === '404.html' ? "$base/" : (str_repeat('../', substr_count($dest, '/')) ?: './');
    $html = preg_replace('~(href|src)="/(?!/)~', '$1="' . $up, $html);
    put("$out/$dest", str_replace([SITE_URL, str_replace('/', '\/', SITE_URL)], $url, $html));
}

foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$root/assets", FilesystemIterator::SKIP_DOTS)) as $f) {
    put($out . substr($f->getPathname(), strlen($root)), file_get_contents($f->getPathname()));
}
file_put_contents("$out/assets/site.js", file_get_contents(__DIR__ . '/static-form.js'), FILE_APPEND);
foreach (['robots.txt', 'sitemap.xml'] as $f) put("$out/$f", str_replace(SITE_URL, $url, file_get_contents("$root/$f")));
put("$out/.nojekyll", '');
echo "Exported " . count($pages) . " pages to $out\n";
