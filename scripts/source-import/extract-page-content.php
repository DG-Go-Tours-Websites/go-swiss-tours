<?php

// Extracts the main content of goswisstours.com pages that use the older page layout (survey hero + content column +
// "More reasons to choose us" sidebar) into database/seeders/data/source/page-content.json.
// Per page: hero title lines, clean body HTML (images as "src:YYYY/MM/file" placeholders, imported later), the packages
// the page links to (in order). Also collects every testimonial card and the travel consultants (team) on the way.
// Boilerplate the site renders itself is dropped: hero + survey, sidebar, testimonial carousels, Google review widget,
// "Contact Us Today" block, buttons, popups, header/footer.
// Usage: php scripts/source-import/extract-page-content.php [slug ...]

$base = 'https://goswisstours.com/';
$out = __DIR__.'/../../database/seeders/data/source/page-content.json';
$slugs = array_slice($argv, 1) ?: [
    'about-us', 'contact-us', 'frequently-asked-questions', 'terms-and-conditions', 'privacy-policy', 'testimonial', 'guest-reviews-ratings',
    'travel-agents', 'england', 'wales', 'england-chauffeur-driven', 'wales-chauffeur-driven', 'private-escorted', 'large-group', 'small-group',
    'discover-scotland', 'best-of-scotland-at-leisure-chauffeur-driven', 'best-of-scotland-chauffeur-driven', 'signature-scotland',
    'signature-scotland-at-leisure-chauffeur-driven', 'signature-scotland-chauffeur-driven', 'signature-scotland-the-orkney-islands',
    'scottish-clans-castles', 'scottish-dream', 'scottish-isles-glens', 'scottish-supreme', 'the-outlander-scotland',
    'scottish-highlands-and-skye-private-chauffeur-driven', 'haunted-ireland-chauffuer-driven', 'solo-tours', 'tours-for-senior', 'tours-for-women',
    'the-best-all-inclusive-scotland-deals-unbeatable-value-zero-hassle', 'the-ultimate-scotland-group-adventure-limited-spots-available',
    'go-irish-golf', 'golf-courses', 'group-trips', 'things-to-do',
];

function fetchPage(string $url): string
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_USERAGENT => 'Mozilla/5.0', CURLOPT_TIMEOUT => 60]);
    $html = (string) curl_exec($ch);
    curl_close($ch);

    return $html;
}

function txt(DOMNode $n): string
{
    return trim(preg_replace('/\s+/u', ' ', html_entity_decode($n->textContent, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
}

function srcPath(string $src): ?string
{
    if (! preg_match('~wp-content/uploads/(.+\.(?:jpe?g|png|webp|gif))~i', $src, $m)) {
        return null;
    }

    return 'src:'.preg_replace('/-\d+x\d+(\.\w+)$/', '$1', $m[1]);
}

function localHref(string $href): ?string
{
    $href = trim($href);
    if ($href === '' || str_starts_with($href, '#') || str_contains($href, 'elementor-action') || str_contains($href, 'email-protection')) {
        return null;
    }
    $href = preg_replace('~^https?://(www\.)?goswisstours\.com~i', '', $href);

    return preg_match('~^(/|https?://|mailto:|tel:)~i', $href) ? $href : null;
}

/** Serialise a DOM subtree into simple, allowed HTML (block level). */
function blocks(DOMNode $node): string
{
    $out = '';
    foreach ($node->childNodes as $c) {
        if ($c instanceof DOMText) {
            $t = trim(preg_replace('/\s+/u', ' ', $c->nodeValue));
            if ($t !== '') {
                $out .= '<p>'.htmlspecialchars(html_entity_decode($t, ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES).'</p>';
            }

            continue;
        }
        if (! $c instanceof DOMElement) {
            continue;
        }
        $tag = strtolower($c->tagName);
        if (preg_match('/^h([1-6])$/', $tag, $m)) {
            $t = inline($c);
            if (trim(strip_tags($t)) !== '') {
                $out .= ($m[1] <= 2 ? '<h2>'.$t.'</h2>' : '<h3>'.$t.'</h3>');
            }
        } elseif ($tag === 'p') {
            foreach ($c->getElementsByTagName('img') as $img) {
                if ($p = srcPath($img->getAttribute('data-src') ?: $img->getAttribute('src'))) {
                    $out .= '<figure><img src="'.$p.'" alt="'.htmlspecialchars($img->getAttribute('alt'), ENT_QUOTES).'"></figure>';
                }
            }
            $t = inline($c);
            if (trim(strip_tags($t)) !== '') {
                $out .= '<p>'.$t.'</p>';
            }
        } elseif ($tag === 'ul' || $tag === 'ol') {
            $items = '';
            foreach ($c->childNodes as $li) {
                if ($li instanceof DOMElement && strtolower($li->tagName) === 'li') {
                    $t = inline($li);
                    if (trim(strip_tags($t)) !== '') {
                        $items .= '<li>'.$t.'</li>';
                    }
                }
            }
            $out .= $items ? "<$tag>$items</$tag>" : '';
        } elseif ($tag === 'img') {
            if ($p = srcPath($c->getAttribute('data-src') ?: $c->getAttribute('src'))) {
                $out .= '<figure><img src="'.$p.'" alt="'.htmlspecialchars($c->getAttribute('alt'), ENT_QUOTES).'"></figure>';
            }
        } elseif ($tag === 'details') {
            $sum = $c->getElementsByTagName('summary')->item(0);
            if ($sum) {
                $out .= '<h3>'.htmlspecialchars(txt($sum), ENT_QUOTES).'</h3>';
                $sum->parentNode->removeChild($sum);
            }
            $out .= blocks($c);
        } elseif ($tag === 'blockquote') {
            $out .= '<blockquote>'.blocks($c).'</blockquote>';
        } elseif ($tag === 'table') {
            foreach ($c->getElementsByTagName('tr') as $tr) {
                $cells = [];
                foreach ($tr->childNodes as $td) {
                    if ($td instanceof DOMElement && txt($td) !== '') {
                        $cells[] = htmlspecialchars(txt($td), ENT_QUOTES);
                    }
                }
                if ($cells) {
                    $out .= '<p>'.implode(' — ', $cells).'</p>';
                }
            }
        } elseif ($tag === 'a' && ! $c->getElementsByTagName('img')->length && ! preg_match('/<(p|h\d|ul|div)\b/i', $c->ownerDocument->saveHTML($c))) {
            $t = inline($c->parentNode === null ? $c : $c, true);
            if (trim(strip_tags($t)) !== '') {
                $out .= '<p>'.$t.'</p>';
            }
        } else {
            $out .= blocks($c);
        }
    }

    return $out;
}

/** Inline content: text, strong, em, links, line breaks. */
function inline(DOMNode $node, bool $self = false): string
{
    if ($self && $node instanceof DOMElement) {
        $wrap = new DOMDocument();
        $holder = $wrap->appendChild($wrap->createElement('x'));
        $holder->appendChild($wrap->importNode($node, true));
        $node = $holder;
    }
    $out = '';
    foreach ($node->childNodes as $c) {
        if ($c instanceof DOMText) {
            $out .= htmlspecialchars(html_entity_decode(preg_replace('/\s+/u', ' ', $c->nodeValue), ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES);
        } elseif ($c instanceof DOMElement) {
            $tag = strtolower($c->tagName);
            $inner = inline($c);
            if ($tag === 'br') {
                $out .= '<br>';
            } elseif (in_array($tag, ['strong', 'b'], true)) {
                $out .= trim($inner) !== '' ? '<strong>'.$inner.'</strong>' : $inner;
            } elseif (in_array($tag, ['em', 'i'], true)) {
                $out .= trim($inner) !== '' ? '<em>'.$inner.'</em>' : $inner;
            } elseif ($tag === 'a') {
                $href = localHref($c->getAttribute('href'));
                $out .= ($href && trim(strip_tags($inner)) !== '') ? '<a href="'.htmlspecialchars($href, ENT_QUOTES).'">'.$inner.'</a>' : $inner;
            } else {
                $out .= $inner;
            }
        }
    }

    return preg_replace('/\s+/u', ' ', $out);
}

function removeAll(DOMXPath $xp, string $query, DOMNode $ctx): void
{
    foreach (iterator_to_array($xp->query($query, $ctx)) as $n) {
        $n->parentNode?->removeChild($n);
    }
}

/** The smallest Elementor container holding all the given texts. */
function containerWith(DOMXPath $xp, DOMNode $ctx, array $needles): ?DOMElement
{
    // start from the deepest element containing the first needle (no child element contains it too)
    $q = '"'.str_replace('"', '', $needles[0]).'"';
    $start = $xp->query('.//*[contains(normalize-space(.), '.$q.')][not(*[contains(normalize-space(.), '.$q.')])]', $ctx)->item(0);
    for ($n = $start; $n instanceof DOMElement; $n = $n->parentNode) {
        if (! str_contains(' '.$n->getAttribute('class').' ', ' e-con ')) {
            continue;
        }
        $t = txt($n);
        $all = true;
        foreach ($needles as $s) {
            $all = $all && stripos($t, $s) !== false;
        }
        if ($all) {
            return $n;
        }
    }

    return null;
}

$result = [];
$testimonials = [];
$team = [];
foreach ($slugs as $slug) {
    $html = fetchPage($base.$slug.'/');
    $title = preg_match('~<title>(.*?)</title>~s', $html, $tm) ? $tm[1] : $slug;
    $title = trim(html_entity_decode(preg_replace('/\s*[–|-]\s*GoScottishTours.*$/u', '', $title), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    // libxml closes Elementor's page wrapper early on this markup, so parse only the slice between the page marker and the
    // footer (popups, used for the team bios, come after the footer and are appended).
    $start = strrpos(substr($html, 0, (int) strpos($html, 'data-elementor-type="wp-page"')), '<div');
    $end = strpos($html, 'data-elementor-type="footer"');
    $end = $end ? strrpos(substr($html, 0, $end), '<') : strlen($html);
    if ($start === false) {
        fwrite(STDERR, "no main: $slug\n");
        continue;
    }
    preg_match_all('~<div[^>]+data-elementor-type="popup"[\s\S]*?(?=<div[^>]+data-elementor-type="popup"|</body>)~', $html, $pm);
    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="utf-8"?><body>'.substr($html, $start, $end - $start).'</body>', LIBXML_PARSEHUGE);
    $popDoc = new DOMDocument();
    $popDoc->loadHTML('<?xml encoding="utf-8"?><body>'.implode('', $pm[0]).'</body>', LIBXML_PARSEHUGE);
    libxml_clear_errors();
    $xp = new DOMXPath($doc);
    $popXp = new DOMXPath($popDoc);
    $main = $doc->getElementsByTagName('body')->item(0);

    // Testimonial cards (ElementsKit): photo, name, date, text. Read from the raw HTML (the markup is regular).
    $mainHtml = substr($html, $start, $end - $start);
    preg_match_all('~elementskit-commentor-image[\s\S]*?<img[^>]+src="([^"]+)"[\s\S]*?elementskit-author-name">([^<]+)<[\s\S]*?elementskit-author-des">([^<]*)<[\s\S]*?elementskit-commentor-content">[\s\S]*?</ul>\s*([\s\S]*?)</div>~', $mainHtml, $tm, PREG_SET_ORDER);
    foreach ($tm as [, $src, $name, $date, $text]) {
        $name = trim(html_entity_decode($name, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        if ($name !== '' && $text !== '') {
            $testimonials[$name.'|'.$text] = ['name' => $name, 'date' => trim($date), 'text' => $text, 'photo' => srcPath($src), 'page' => $slug];
        }
    }

    // Travel consultants (Meet The Team page): photo, name, short intro, full bio from the "See More" popup, email
    if ($slug === 'travel-agents') {
        $pops = [];
        foreach ($popXp->query('//*[@data-elementor-type="popup"]') as $p) {
            removeAll($popXp, './/script|.//style|.//svg|.//button', $p);
            $pops[$p->getAttribute('data-elementor-id')] = blocks($p);
        }
        preg_match_all('~<img[^>]+src="https://goswisstours\.com/wp-content/uploads/(20\d\d/\d\d/[^"/]+\.(?:webp|jpe?g|png))"[\s\S]{0,1500}?<h2[^>]*>([^<]+)</h2>([\s\S]{0,2500}?)popup%3Aopen%26settings%3D([A-Za-z0-9%]+)"[\s\S]{0,1500}?email-protection#([0-9a-f]+)"~', $mainHtml, $cards, PREG_SET_ORDER);
        foreach ($cards as [, $src, $name, $intro, $set, $hex]) {
            $id = json_decode(base64_decode(urldecode($set)), true)['id'] ?? null;
            $key = hexdec(substr($hex, 0, 2));   // Cloudflare email obfuscation: first byte is the XOR key
            $mail = implode('', array_map(fn ($h) => chr(hexdec($h) ^ $key), str_split(substr($hex, 2), 2)));
            $team[] = ['name' => trim(html_entity_decode($name, ENT_QUOTES | ENT_HTML5, 'UTF-8')),
                'intro' => trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(preg_replace('~</p>~', ' </p>', $intro)), ENT_QUOTES | ENT_HTML5, 'UTF-8'))),
                'bio' => $pops[$id] ?? '', 'email' => $mail, 'photo' => srcPath('wp-content/uploads/'.$src)];
        }
    }

    // Packages the page links to, in order
    $packages = [];
    foreach ($xp->query('.//a[contains(@href,"/package/")]', $main) as $a) {
        if (preg_match('~/package/([^/?#]+)~', $a->getAttribute('href'), $m)) {
            $packages[$m[1]] = true;
        }
    }

    // Hero: the headings above "Complete the Survey Below"
    $hero = [];
    // the smallest container around "Complete the Survey Below" that also holds a real heading (the hero title)
    $heroBox = null;
    $n = $xp->query('.//*[contains(normalize-space(.), "Complete the Survey")][not(*[contains(normalize-space(.), "Complete the Survey")])]', $main)->item(0);
    for (; $n instanceof DOMElement; $n = $n->parentNode) {
        if (str_contains(' '.$n->getAttribute('class').' ', ' e-con ') && strlen(txt($n)) < 4000) {
            foreach ($xp->query('.//h1|.//h2|.//h3', $n) as $h) {
                if (stripos(txt($h), 'Complete the Survey') === false && txt($h) !== '') {
                    $heroBox = $n;
                    break 2;
                }
            }
        }
    }
    if ($heroBox) {
        foreach ($xp->query('.//h1|.//h2|.//h3', $heroBox) as $h) {
            if (stripos(txt($h), 'Complete the Survey') !== false) {
                break;
            }
            foreach (preg_split('~<br\s*/?>~i', $doc->saveHTML($h)) as $line) {
                $line = trim(html_entity_decode(strip_tags($line), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                if ($line !== '' && ! preg_match('/^(excellent|search 100s|\d+ reviews)/i', $line)) {
                    $hero[] = $line;
                }
            }
        }
        $heroBox->parentNode->removeChild($heroBox);
    }

    // Accordion toggles are <button>s (removed below): keep their title as a heading
    foreach (iterator_to_array($xp->query('.//button[.//*[contains(@class,"title")]]', $main)) as $b) {
        $t = txt($xp->query('.//*[contains(@class,"title-text")]|.//*[contains(@class,"acc-title")]|.//*[contains(@class,"title")]', $b)->item(0));
        if ($t !== '') {
            $b->parentNode->replaceChild($doc->createElement('h3', htmlspecialchars($t, ENT_QUOTES)), $b);
        }
    }

    // Boilerplate blocks the site renders itself
    foreach ([['MORE REASONS TO CHOOSE US', 'TALK TO US NOW'], ['Contact Us', 'Today', 'Get Free Quote'], ['See what people are saying'], ['Trustindex'], ['Sometimes it', 'Scottish Experience']] as $needles) {
        while ($box = containerWith($xp, $main, $needles)) {
            $box->parentNode->removeChild($box);
        }
    }
    removeAll($xp, './/script|.//style|.//svg|.//noscript|.//form|.//iframe|.//button|.//select|.//input|.//textarea'
        .'|.//*[starts-with(@data-widget_type,"template.")]|.//*[starts-with(@data-widget_type,"elementskit-testimonial")]'
        .'|.//*[starts-with(@data-widget_type,"button.")]|.//*[starts-with(@data-widget_type,"social-icons")]|.//*[starts-with(@data-widget_type,"divider")]'
        .'|.//*[starts-with(@data-widget_type,"star-rating")]|.//*[starts-with(@data-widget_type,"loop-grid")]|.//*[starts-with(@data-widget_type,"loop-carousel")]'
        .'|.//*[starts-with(@data-widget_type,"shortcode.")]|.//*[starts-with(@data-widget_type,"nested-carousel")]|.//*[starts-with(@data-widget_type,"image-carousel")]'
        .'|.//*[@data-elementor-type="loop-item"]|.//*[contains(@class,"ti-widget")]', $main);

    $body = blocks($main);
    $body = preg_replace('~<p>(\s|&nbsp;)*</p>~', '', $body);
    // leftovers of the hero trust row, review badges and card counters the site renders itself
    $body = preg_replace('~<(li|p|h2|h3)>\s*(5\.0 · 1,200\+ reviews|Fully protected|Local Scottish experts|Excellent|\d+ reviews on|Search 100s of deals now|\d+ people booked today|\d+ customer reviews|Get Free Quote|See More|More info\.*)\s*</\1>~i', '', $body);
    $body = preg_replace('~<figure><img src="src:2025/04/(frame-51208|6293828e30fb)[^"]*"[^>]*></figure>~', '', $body);   // Google badge images
    $body = preg_replace('~<(ul|ol)>\s*</\1>~', '', $body);
    // hero headings the container search missed: "Find the best value vacation" + "Trip To England" etc.
    if (! $hero && preg_match('~^\s*<h2>(Find the best value vacation\s*)</h2>\s*<h2>([^<]+)</h2>~i', $body, $hm)) {
        $hero = [trim($hm[1]), trim(html_entity_decode($hm[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'))];
        $body = substr($body, strlen($hm[0]));
    }
    $body = preg_replace('~<h[23]>\s*Complete the Survey Below[^<]*</h[23]>~i', '', $body);
    $body = preg_replace('~<p>\s*\d\.\d\s*⭐?\s*\d+ customer reviews\s*</p>~u', '', $body);
    $result[] = ['slug' => $slug, 'url' => $base.$slug.'/', 'title' => $title, 'hero' => array_values(array_unique($hero)), 'packages' => array_keys($packages), 'body' => $body,
        'words' => str_word_count(strip_tags($body))];
    printf("%-66s %5d words  %2d pkgs  hero: %s\n", $slug, end($result)['words'], count($packages), implode(' / ', $hero));
}

$data = ['pages' => $result, 'testimonials' => array_values($testimonials), 'team' => $team];
file_put_contents($out, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
printf("%d testimonials, %d team members -> %s\n", count($testimonials), count($team), realpath($out));
