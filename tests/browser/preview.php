<?php

/**
 * balafama wearing Zenith, to look at while building. From the theme's folder:
 *   php -S 127.0.0.1:8196 tests/browser/preview.php   (with TEME_ROOT set to the Teme site's folder)
 * Read-only and GET only: the active theme, the menus and the example regions are set in this process's memory, never
 * saved, and the page cache is off. ?bare leaves the regions out, ?picture=wide tries the
 * featured_image_style setting, ?bio gives writers a bio, and /_try/password, wrong, refused, thread and error draw the
 * rare pages. ?demo swaps every story for a made-up one with a picture, for the screenshots. It uses Teme's own classes, so a Teme update may break it. It never ships.
 *
 * @package krafty-sprouts/zenith
 * @since   0.4.0
 * @license MIT
 */
$root = getenv('TEME_ROOT') ?: throw new RuntimeException('Set TEME_ROOT to the Teme site.');
$theme = dirname(__DIR__, 2);
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if ($_SERVER['REQUEST_METHOD'] !== 'GET' || str_contains($path, '..')) {
    http_response_code(405);

    return;
}
$file = match (true) {
    str_starts_with($path, '/themes/zenith/') => $theme.'/public/'.substr($path, 15),
    str_starts_with($path, '/storage/') => $root.'/storage/app/public/'.substr($path, 9),
    default => $root.'/public'.$path,
};
if ($path !== '/' && is_file($file) && ! str_ends_with($file, '.php')) {
    $types = ['css' => 'text/css', 'js' => 'text/javascript', 'woff2' => 'font/woff2', 'webp' => 'image/webp', 'avif' => 'image/avif', 'svg' => 'image/svg+xml', 'png' => 'image/png', 'jpg' => 'image/jpeg'];
    header('Content-Type: '.($types[pathinfo($file, PATHINFO_EXTENSION)] ?? 'application/octet-stream'));
    readfile($file);

    return;
}
foreach (['TEME_THEME_PATHS' => $theme, 'PAGE_CACHE_ENABLED' => 'false', 'APP_URL' => 'http://'.$_SERVER['HTTP_HOST']] as $key => $value) {
    putenv("$key=$value");
    $_ENV[$key] = $_SERVER[$key] = $value;
}
chdir($root.'/public');
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = $root.'/public/index.php';
define('LARAVEL_START', microtime(true));
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->booted(function ($app): void {
    $app->resolving(App\Domain\Themes\ActiveTheme::class, function ($active) use ($app): void {
        $zenith = $app->make(App\Domain\Themes\ThemeRegistry::class)->find('zenith');
        (fn () => [$this->read, $this->theme] = [true, $zenith])->call($active);
        (fn () => $this->point())->call($active);
    });
    if (isset($_GET['lang'])) {
        $app->setLocale($_GET['lang']);
    }
    $link = fn (string $label, string $url, array $children = [], bool $heading = false): array => ['label' => $label, 'url' => $heading ? null : $url, 'current' => $url === rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)), 'opensNewTab' => false, 'heading' => $heading, 'network' => null, 'description' => null, 'children' => $children];
    $slots = [
        'primary' => ['label' => 'Header', 'tree' => [$link('Home & Garden', '/category/news/'), $link('Pets', '/category/food/', [$link('Dogs', '/a/'), $link('Cats', '/b/')]), $link('Technology', '/category/lifestyle/'), $link('More', '', [$link('About', '/about/'), $link('Contact', '/contact/')], true)]],
        'footer' => ['label' => 'Footer', 'tree' => [$link('About', '/about/'), $link('Contact', '/contact/'), $link('Privacy policy', '/privacy/')]],
    ];
    // Core gives a template its page after creating it, so a composer, which runs as it is drawn, is the first to see it.
    if (isset($_GET['demo'])) {
        Illuminate\Support\Facades\View::composer('theme::templates.*', fn ($view) => $view->with('page', demo($view->getData()['page'])));
    }
    Illuminate\Support\Facades\View::creator('theme::*', function ($view) use ($app, $slots): void {
        (fn () => $this->slots ??= $slots)->call($app->make(App\Domain\Menus\SlotMenus::class));
        $tried = array_filter(['featured_image_style' => $_GET['picture'] ?? null]);
        if ($tried !== []) {
            $design = $app->make(App\Domain\Design\SiteDesign::class);
            $design->themeSettings();
            (fn () => $this->themeSettings = $tried + $this->themeSettings)->call($design);
        }
        if (isset($_GET['bio']) && $view->name() === 'theme::partials.author-box') {
            $view->with('authors', [new App\Domain\Site\ViewModels\Person('Mara Linden', '/author/mara/', 'Mara writes about houseplants, small gardens and the quiet corners of a home.')]);
        }
        if (isset($_GET['bare'])) {
            return;
        }
        $region = fn (string $html, ?int $min = null): array => ['html' => $html, 'before' => '', 'after' => '', 'start' => '', 'end' => '', 'undeclared' => false, 'minWidth' => $min];
        $box = fn (int $w, int $h): string => '<span style="display:inline-grid;place-items:center;width:min('.$w.'px,100%);aspect-ratio:'.$w.'/'.$h.';background:#8884">'.$w.' × '.$h.'</span>';
        $made = ['ad-top' => $region($box(728, 90)), 'ad-beside' => $region($box(300, 600)), 'sidebar' => $region('<div class="card-callout"><p><strong>The weekly letter</strong></p><p>One good story every Sunday.</p></div>')];
        (fn () => $this->drawn = $made + $this->drawn)->call($app->make(App\Domain\Regions\Regions::class));
    });
    $app->make('router')->middleware('web')->get('/_try/{what}', function (string $what) {
        $draw = fn (string $kind, object $model, int $status) => App\Http\Site\PublicPage::render(new App\Domain\Themes\ViewIntent($kind), $model, $status);
        $views = 'App\\Domain\\Site\\ViewModels\\';
        $locked = new ($views.'ProtectedView')('Notes for subscribers', 'post', '/_try/password', null);
        $form = new ($views.'CommentFormView')(action: '#', path: '/x/', parentId: null, parentName: null, askWebsite: true, signedInOnly: false, keepIpDays: 90, standalone: true, values: ['text' => 'My words are kept.', 'name' => '', 'email' => 'not an address', 'url' => ''], errors: [['field' => 'name', 'target' => 'c-name', 'message' => 'Write your name.'], ['field' => 'email', 'target' => 'c-email', 'message' => 'Write an email address like name@example.com.']]);
        $say = fn (string $id, string $name, array $replies = [], bool $reply = false) => new ($views.'CommentView')(id: $id, kind: 'comment', removed: false, name: $name, url: null, byAuthor: $reply, initials: mb_substr($name, 0, 1), hue: 1, iso: '2026-12-01T10:00:00+00:00', dateText: 'December 1, 2026', permalink: '#', replyUrl: '#', legacyId: null, bodyHtml: '<p>Moved mine nearer the window and it has doubled in a month.</p>', isReply: $reply, parentName: $reply ? 'Ada' : null, pending: false, replies: $replies);

        return match ($what) {
            'refused' => $draw('respond', new ($views.'RespondView')(title: 'Your comment wasn’t posted', heading: 'Your comment wasn’t posted', lead: ['Fix what is marked below, then post it again.'], context: null, hint: null, echoHtml: null, keep: null, form: $form, links: [['href' => '/', 'text' => 'Back to the story']]), 422),
            'thread' => $draw('comments', new ($views.'CommentsPageView')(title: 'Ten Plants for a Dark Room', url: '/', kicker: null, comments: new ($views.'CommentsView')(count: 58, open: false, current: 2, total: 3, depth: 3, items: [$say('a', 'Ada', [$say('b', 'Mara', [], true)]), $say('c', 'Tunde')], pagination: new ($views.'Pagination')(2, 3, '#1', '#3', '/x/'), form: null)), 200),
            'password' => $draw('protected', $locked, 200),
            'wrong' => $draw('protected', $locked->withError('That isn’t the password. Check it and try again.'), 422),
            default => $draw('error', new ($views.'ErrorView')(503), 503),
        };
    });
});
/** The page with made-up stories in place of the site's own. Their pictures are drawn by screenshots.mjs. */
function demo(object $page): object
{
    $v = 'App\\Domain\\Site\\ViewModels\\';
    $picture = Illuminate\Support\Facades\DB::table('media')->whereIn('mime_type', ['image/jpeg', 'image/png', 'image/webp'])->orderBy('id')->value('id');
    $image = $picture === null ? null : new ($v.'ImageRef')(id: $picture, alt: 'A drawing', decorative: false, caption: 'A north-facing corner, in spring.', credit: 'Drawing: Zenith');
    $stories = array_map(fn (array $s) => new ($v.'ListingItem')(title: $s[0], url: '/how-to-waterproof-hiking-boots-leather-gore-tex-and-synthetic-methods-that-work/', standfirst: $s[2], kicker: new ($v.'TermLink')($s[1], '/category/features/', 'category'), authors: [new ($v.'Person')($s[3], '/author/balafama/', 'Writes about small homes and the green things in them.')], published: new DateTimeImmutable('2026-12-'.$s[4]), publishedText: 'December '.$s[4].', 2026', image: $image, type: 'post', readingMinutes: $s[5]), [
        ['Ten Plants That Thrive in a Dark Room', 'Houseplants', 'No south-facing window? These ten put up with shade, dry air and the odd missed watering.', 'Mara Linden', 18, 8],
        ['How to Change an Old Dog’s Food Without the Upset', 'Pet care', 'Go slowly, mix the old with the new, and watch the bowl. A two-week plan that is easy to keep.', 'Tunde Ajayi', 16, 6],
        ['Wi-Fi in Every Room: Where to Put the Router', 'Smart home', 'Higher, more central and away from the microwave. Small moves that beat a new box.', 'Ines Rocha', 14, 5],
        ['A Quieter Bedroom in One Weekend', 'Sleep', 'Curtains, a rug and a draught strip do more than you would think.', 'Ada Bello', 12, 4],
        ['The Small Garden That Waters Itself', 'Garden', 'Clay pots, mulch and plants that like it dry: a bed you can leave for a fortnight.', 'Mara Linden', 11, 7],
        ['Coffee at Home, Without the Fuss', 'Kitchen', 'One grinder, one filter and the ratio worth remembering.', 'Tunde Ajayi', 10, 3],
    ]);
    $with = fn (object $from, array $new): object => new ($from::class)(...[...array_filter(get_object_vars($from), fn (string $k): bool => ! in_array($k, ['siblings', 'previous', 'next', 'blocks'], true), ARRAY_FILTER_USE_KEY), ...$new]);
    $body = '<p>Most houseplants come from the forest floor, where the light is thin and the air is still. A dim room is closer to home for them than a bright sill, as long as you water less than you think you should.</p><p>Start with one or two. Give each a month in its place before you decide it is unhappy, and turn the pot a little every week.</p><h2>Start with the easy ones</h2><p>The snake plant and the cast-iron plant ask for almost nothing. Let the soil dry out, wipe the leaves now and then, and leave them be.</p><blockquote><p>A plant in a dark room is not thirsty. It is resting.</p></blockquote><h2>What to look for</h2><ul><li>Broad, dark leaves, which catch more of the light there is</li><li>Slow growers, which need less of everything</li><li>A pot with a hole, so the roots never sit in water</li></ul><p>If a stem grows long and pale, it is reaching for light. Move it a step nearer the window.</p>';

    return match (true) {
        $page instanceof App\Domain\Site\ViewModels\LatestView => new ($page::class)($stories[0], [], $with($page->feed, ['items' => array_slice($stories, 1)]), $page->breadcrumbs),
        $page instanceof App\Domain\Site\ViewModels\ArticleView => $with($page, ['title' => $stories[0]->title, 'standfirst' => $stories[0]->standfirst, 'kicker' => $stories[0]->kicker, 'authors' => $stories[0]->authors, 'published' => $stories[0]->published, 'publishedText' => $stories[0]->publishedText, 'readingMinutes' => 8, 'lead' => $image, 'leadIsFeatured' => true, 'bodyHtml' => $body, 'tags' => [new ($v.'TermLink')('Shade', '/t/', 'tag'), new ($v.'TermLink')('Beginners', '/t/', 'tag')], 'breadcrumbs' => [new ($v.'Crumb')('Home', '/'), new ($v.'Crumb')('Houseplants', '/c/'), new ($v.'Crumb')($stories[0]->title, '/x/')], 'related' => array_map(fn ($s): array => ['item' => $s, 'reason' => ''], array_slice($stories, 3, 3))]),
        $page instanceof App\Domain\Site\ViewModels\ListingView && $page->search === null => $with($page, ['subject' => new ($v.'Subject')('term', 'Houseplants', 'Green things for every room, and how to keep them alive.', url: '/c/', taxonomy: 'category', children: array_map(fn (string $n) => new ($v.'TermLink')($n, '/c/', 'category'), ['Low light', 'Pet-safe', 'Watering'])), 'items' => array_map(fn ($s) => new ($s::class)($s->title, $s->url, $s->standfirst, $stories[0]->kicker, $s->authors, $s->published, $s->publishedText, $s->image, $s->type, [], $s->readingMinutes), [$stories[0], $stories[4], $stories[3], $stories[5]]), 'breadcrumbs' => null, 'introHtml' => null]),
        default => $page,
    };
}
$app->handleRequest(Illuminate\Http\Request::capture());
