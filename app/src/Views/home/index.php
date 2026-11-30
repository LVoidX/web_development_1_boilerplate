<?php
use Contentful\RichText\Renderer;

/** @var \App\ViewModels\HomeViewModel $vm */

/*
 * Polderpit Hot Sauce Co. landing page
 * ------------------------------------
 * $vm->content is the Contentful "landingPage" entry (or null if it was not found).
 *
 * Fields used (field IDs as set up in Contentful):
 *   name     Short text    required   company name
 *   bio      Rich text     required   the story
 *   photo    Media/image   required   hero image
 *   tagline  Short text    optional   one-liner under the name
 *   sauces   References    optional   many entries of type "sauce":
 *                                     name (Short text), heatLevel (Integer 1-5),
 *                                     description (Long text), image (Media)
 *
 * The SDK throws if you ask for a field that is not in the content model, so
 * optional fields are read through $field(), which returns null instead.
 * If the entry is missing, the page shows built-in fallback content so the
 * QR code on the convention banner never leads to an error page.
 */

/** Read a field without throwing when it is missing from the content model or a link can't be resolved. */
$field = function ($entry, string $id) {
    try {
        return $entry->get($id);
    } catch (\Throwable $e) {
        return null;
    }
};

/** [url, alt] for an asset, resized through the Contentful Images API to keep mobile downloads small. */
$image = function ($asset, int $width): ?array {
    if ($asset === null || $asset->getFile() === null) {
        return null;
    }
    $file = $asset->getFile();
    $url = 'https:' . $file->getUrl();
    if (str_starts_with((string) $file->getContentType(), 'image/')) {
        $url .= '?' . http_build_query(['w' => $width, 'fm' => 'webp', 'q' => 75]);
    }
    return [$url, $asset->getDescription() ?: ($asset->getTitle() ?? '')];
};

$e = fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

// ------------------------------------------------- fallback content ---
$page = [
    'name'    => 'Polderpit Hot Sauce Co.',
    'tagline' => 'Small-batch heat from a shared kitchen in Haarlem.',
    'bioHtml' => '<p>Polderpit started when two Inholland alumni decided the Netherlands deserved better than mayo. '
               . 'From a shared kitchen around the corner from the Haarlem campus they cook tiny batches of sauce '
               . 'with Dutch ingredients and far too many peppers.</p>',
    'photo'   => null,
    'sauces'  => [
        ['name' => 'Dijkbreuk', 'heat' => 1, 'image' => null,
         'description' => 'Mild. Smoked paprika and stroopwafel syrup. Goes on everything, including breakfast.'],
        ['name' => 'Spaarne Inferno', 'heat' => 3, 'image' => null,
         'description' => 'Medium. Habanero and Dutch apple: fruity first, fire second.'],
        ['name' => 'Code Red', 'heat' => 5, 'image' => null,
         'description' => 'Extra hot. Carolina Reaper. Not tested on students.'],
    ],
];

// ------------------------------------------- content from Contentful ---
if ($vm->content !== null) {
    $entry = $vm->content;

    $renderer = new Renderer();
    // Without this, images placed inside the rich text render as "<div>Asset#id</div>".
    $renderer->enableEmbeddedImageRenderer(true);

    $bio = $field($entry, 'bio');

    $page['name']    = $field($entry, 'name') ?? $page['name'];
    $page['tagline'] = $field($entry, 'tagline') ?? '';
    $page['bioHtml'] = $bio !== null ? $renderer->render($bio) : '';
    $page['photo']   = $image($field($entry, 'photo'), 1600);

    $sauces = $field($entry, 'sauces');
    if (is_array($sauces)) {
        $page['sauces'] = [];
        foreach ($sauces as $sauce) {
            $page['sauces'][] = [
                'name'        => $field($sauce, 'name') ?? '',
                'heat'        => max(0, min(5, (int) $field($sauce, 'heatLevel'))),
                'description' => $field($sauce, 'description') ?? '',
                'image'       => $image($field($sauce, 'image'), 700),
            ];
        }
    }
}

$heatLabels = [0 => 'Not rated', 1 => 'Mild', 2 => 'Warm', 3 => 'Medium', 4 => 'Hot', 5 => 'Extra hot'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= $e($page['name']) ?></title>
    <meta name="description" content="<?= $e($page['tagline'] ?: 'Small-batch hot sauce from Haarlem') ?>">
    <meta name="theme-color" content="#1a0d08">
    <?php if ($page['photo']) { ?>
    <link rel="preload" as="image" href="<?= $e($page['photo'][0]) ?>">
    <?php } ?>
    <style>
        :root {
            --ink: #1a0d08;
            --paper: #fff6ea;
            --chili: #d7261e;
            --ember: #ff7a1a;
            --smoke: #6b5448;
            --radius: 18px;
        }
        * { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; scroll-behavior: smooth; }
        body {
            margin: 0;
            font: 17px/1.6 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: var(--ink);
            background: var(--paper);
        }
        img { max-width: 100%; display: block; }
        a { color: var(--chili); }

        /* ---------- hero ---------- */
        .hero {
            position: relative;
            min-height: 88svh;
            display: flex;
            align-items: flex-end;
            color: #fff;
            background: radial-gradient(120% 90% at 80% 0%, var(--ember), var(--chili) 45%, var(--ink) 100%);
            overflow: hidden;
        }
        .hero > img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
        .hero::after {
            content: ""; position: absolute; inset: 0;
            background: linear-gradient(to top, rgba(26,13,8,.92) 0%, rgba(26,13,8,.35) 55%, rgba(26,13,8,0) 100%);
        }
        .hero-inner {
            position: relative; z-index: 1;
            width: 100%; max-width: 960px; margin: 0 auto;
            padding: 2rem 1.25rem calc(2.25rem + env(safe-area-inset-bottom));
        }
        .badge {
            display: inline-block; background: var(--chili); color: #fff;
            font-weight: 800; font-size: .8rem; letter-spacing: .08em; text-transform: uppercase;
            padding: .35rem .7rem; border-radius: 999px; margin-bottom: 1rem;
        }
        h1 {
            margin: 0 0 .5rem;
            font-size: clamp(2.4rem, 10vw, 4.6rem);
            line-height: 1.02; letter-spacing: -.02em; font-weight: 900;
        }
        .tagline { margin: 0 0 1.5rem; font-size: 1.15rem; opacity: .92; max-width: 34ch; }
        .cta {
            display: inline-flex; align-items: center; justify-content: center;
            min-height: 56px; padding: 0 1.75rem; border-radius: 999px;
            background: #fff; color: var(--ink); text-decoration: none;
            font-weight: 800; font-size: 1.05rem;
        }
        .cta:active { transform: scale(.97); }

        /* ---------- sections ---------- */
        main { max-width: 960px; margin: 0 auto; padding: 0 1.25rem; }
        section { padding: 3rem 0 1rem; }
        h2 { font-size: clamp(1.7rem, 6vw, 2.4rem); line-height: 1.1; margin: 0 0 1.25rem; font-weight: 900; }
        .story { font-size: 1.08rem; }
        .story p { margin: 0 0 1rem; }
        .story h1, .story h2, .story h3, .story h4 { font-size: 1.4rem; margin: 1.75rem 0 .5rem; line-height: 1.2; }
        .story blockquote {
            margin: 1.5rem 0; padding: .25rem 0 .25rem 1rem;
            border-left: 4px solid var(--chili); font-style: italic; color: var(--smoke);
        }
        .story img { border-radius: var(--radius); margin: 1.5rem 0; }

        /* ---------- sauces ---------- */
        .sauces { display: grid; gap: 1rem; grid-template-columns: 1fr; }
        @media (min-width: 640px) { .sauces { grid-template-columns: repeat(2, 1fr); } }
        @media (min-width: 900px) { .sauces { grid-template-columns: repeat(3, 1fr); } }
        .sauce {
            background: #fff; border-radius: var(--radius); overflow: hidden;
            box-shadow: 0 1px 0 rgba(0,0,0,.04), 0 8px 24px rgba(26,13,8,.08);
        }
        .sauce-img { aspect-ratio: 4 / 3; object-fit: cover; width: 100%; background: #f1e3d3; }
        .sauce-ph { aspect-ratio: 4 / 3; display: grid; place-items: center; font-size: 4rem; }
        .heat-0 .sauce-ph, .heat-1 .sauce-ph { background: linear-gradient(135deg, #f4b23d, #e0702a); }
        .heat-2 .sauce-ph, .heat-3 .sauce-ph { background: linear-gradient(135deg, #ff7a1a, #d7261e); }
        .heat-4 .sauce-ph, .heat-5 .sauce-ph { background: linear-gradient(135deg, #d7261e, #4a0805); }
        .sauce-body { padding: 1.1rem 1.25rem 1.4rem; }
        .sauce h3 { margin: 0 0 .35rem; font-size: 1.35rem; line-height: 1.2; }
        .heat { display: flex; align-items: center; gap: .5rem; margin-bottom: .6rem; font-size: .9rem; color: var(--smoke); font-weight: 700; }
        .peppers .off { opacity: .2; filter: grayscale(1); }
        .sauce p { margin: 0; }

        /* ---------- visit + footer ---------- */
        .visit {
            margin: 3rem 0 0; padding: 2rem 1.25rem; border-radius: var(--radius);
            background: var(--ink); color: #fff; text-align: center;
        }
        .visit strong { color: var(--ember); font-size: 3rem; display: block; line-height: 1; margin: .25rem 0; }
        footer { text-align: center; color: var(--smoke); font-size: .85rem; padding: 2rem 1.25rem calc(2rem + env(safe-area-inset-bottom)); }
    </style>
</head>

<body>

    <!-- Featured image (hero) + name -->
    <header class="hero">
        <?php if ($page['photo']) { ?>
        <img src="<?= $e($page['photo'][0]) ?>" alt="<?= $e($page['photo'][1]) ?>" fetchpriority="high">
        <?php } ?>
        <div class="hero-inner">
            <span class="badge">Stand 42 · Dutch Hot Sauce Convention</span>
            <h1><?= $e($page['name']) ?></h1>
            <?php if ($page['tagline'] !== '') { ?>
            <p class="tagline"><?= $e($page['tagline']) ?></p>
            <?php } ?>
            <?php if ($page['sauces']) { ?>
            <a class="cta" href="#sauces">See the sauces 🌶️</a>
            <?php } ?>
        </div>
    </header>

    <main>
        <!-- Bio (rich text: the Renderer already escapes text, so no htmlspecialchars here) -->
        <section id="story" aria-labelledby="story-title">
            <h2 id="story-title">Our story</h2>
            <div class="story"><?= $page['bioHtml'] ?></div>
        </section>

        <?php if ($page['sauces']) { ?>
        <section id="sauces" aria-labelledby="sauces-title">
            <h2 id="sauces-title">The sauces</h2>
            <div class="sauces">
                <?php foreach ($page['sauces'] as $s) { ?>
                <article class="sauce heat-<?= (int) $s['heat'] ?>">
                    <?php if ($s['image']) { ?>
                    <img class="sauce-img" src="<?= $e($s['image'][0]) ?>" alt="<?= $e($s['image'][1] ?: $s['name']) ?>" loading="lazy">
                    <?php } else { ?>
                    <div class="sauce-ph" aria-hidden="true">🌶️</div>
                    <?php } ?>
                    <div class="sauce-body">
                        <h3><?= $e($s['name']) ?></h3>
                        <div class="heat" aria-label="Heat level <?= (int) $s['heat'] ?> of 5">
                            <span class="peppers" aria-hidden="true"><?php
                                for ($i = 1; $i <= 5; $i++) {
                                    echo $i <= $s['heat'] ? '🌶️' : '<span class="off">🌶️</span>';
                                }
                            ?></span>
                            <span><?= $e($heatLabels[$s['heat']]) ?></span>
                        </div>
                        <p><?= nl2br($e($s['description'])) ?></p>
                    </div>
                </article>
                <?php } ?>
            </div>
        </section>
        <?php } ?>

        <div class="visit">
            Come taste them at the Dutch Hot Sauce Convention
            <strong>Stand 42</strong>
            Free tastings all weekend.
        </div>
    </main>

    <footer>
        © <?= date('Y') ?> <?= $e($page['name']) ?> · Made in Haarlem
        <?php if ($vm->content === null) { ?><!-- fallback content: Contentful entry not found --><?php } ?>
    </footer>

</body>

</html>
