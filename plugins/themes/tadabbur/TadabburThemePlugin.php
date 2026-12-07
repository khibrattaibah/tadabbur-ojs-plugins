<?php
/**
 * Copyright (c) 2026 Moustafa Mahmoud Mahmoud (مصطفى محمود محمود)
 *                    and Khibrat Taibah for Research and Studies (مكتب خبرات طيبة للبحوث والدراسات)
 * Developer: Moustafa Mahmoud — https://github.com/mostafamr2011 · ORCID 0009-0008-0991-3443
 * Publisher: Khibrat Taibah — https://khibrattaibah.com
 * Distributed under the GNU General Public License v3 or later. See LICENSE and AUTHORS.md.
 */
/**
 * @file plugins/themes/tadabbur/TadabburThemePlugin.php
 *
 * قالب «تدبر» لنظام OJS 3.5 — قالب فرعي من القالب الافتراضي (Default) بهوية مجلة تدبر ومكتب خبرات طيبة.
 *  - الواجهة العامة: ترويسة بشعارَي المجلة والناشر وISSN، صفحة رئيسة بمعلومات الفهرسة والسياسات،
 *    صفحة بحث مع الملخص باللغة الأخرى وتاريخ البحث (الاستلام/القبول/النشر) ونسخ DOI، تذييل بالسياسات والفهارس.
 *  - بيانات منظَّمة JSON-LD (Periodical / ScholarlyArticle) لمحركات البحث.
 *  - لوحة التحكم (الإدارة/المحرر/المحكّم/المؤلف): ألوان الهوية وخط IBM Plex Sans Arabic، تُولَّد آليًا من
 *    ملف أنماط OJS المثبت لديكم فتبقى متوافقة مع تحديثاته الصغرى.
 */
namespace APP\plugins\themes\tadabbur;

use APP\core\Application;
use APP\facades\Repo;
use APP\template\TemplateManager;
use Illuminate\Support\Facades\DB;
use PKP\config\Config;
use PKP\core\Core;
use PKP\core\PKPApplication;
use PKP\facades\Locale;
use PKP\plugins\Hook;
use PKP\plugins\ThemePlugin;

class TadabburThemePlugin extends ThemePlugin
{
    public const DEFAULTS = [
        'primaryColour' => '#43260f',
        'accentColour' => '#c5a158',
        'secondaryColour' => '#3d4170',
    ];

    public function getDisplayName() { return 'قالب تدبر — Tadabbur Theme'; }

    public function getDescription()
    {
        return 'قالب بهوية مجلة تدبر ومكتب خبرات طيبة للواجهة العامة ولوحة التحكم، متجاوب ومهيأ لمتطلبات الفهارس الدولية (Scopus/WoS/DOAJ). — تطوير: مصطفى محمود — مكتب خبرات طيبة للبحوث والدراسات (Moustafa Mahmoud · github.com/mostafamr2011 · khibrattaibah.com)';
    }

    public function isActive()
    {
        if (\PKP\core\PKPSessionGuard::isSessionDisable()) return false;
        return parent::isActive();
    }

    public function init()
    {
        $this->setParent('defaultthemeplugin');
        // خيارات القالب الأب التي يحل محلها هذا القالب (الخط واللون وملخص الصفحة الرئيسة)
        foreach (['typography', 'baseColour', 'showDescriptionInJournalIndex', 'useHomepageImageAsHeader'] as $o) $this->removeOption($o);

        // ---------- خيارات القالب (الإعدادات ← الموقع ← المظهر) ----------
        $this->addOption('primaryColour', 'FieldColor', ['label' => 'اللون الأساسي (بني تدبر)', 'default' => self::DEFAULTS['primaryColour']]);
        $this->addOption('accentColour', 'FieldColor', ['label' => 'لون التمييز (ذهبي)', 'default' => self::DEFAULTS['accentColour']]);
        $this->addOption('secondaryColour', 'FieldColor', ['label' => 'اللون الثانوي (كحلي خبرات طيبة)', 'default' => self::DEFAULTS['secondaryColour']]);
        $this->addOption('tagline', 'FieldText', ['label' => 'سطر تعريفي تحت اسم المجلة', 'isMultilingual' => true,
            'description' => 'مثال: مجلة علمية محكّمة في الدراسات القرآنية']);
        $this->addOption('publisherName', 'FieldText', ['label' => 'اسم الناشر', 'isMultilingual' => true]);
        $this->addOption('publisherUrl', 'FieldText', ['label' => 'رابط موقع الناشر', 'default' => 'https://khibrattaibah.com']);
        $this->addOption('frequency', 'FieldText', ['label' => 'دورية الصدور', 'isMultilingual' => true, 'description' => 'مثال: نصف سنوية (يونيو وديسمبر)']);
        $this->addOption('reviewType', 'FieldText', ['label' => 'نوع التحكيم', 'isMultilingual' => true, 'description' => 'مثال: تحكيم مزدوج التعمية (Double-blind)']);
        $this->addOption('apc', 'FieldText', ['label' => 'رسوم النشر (APC)', 'isMultilingual' => true, 'description' => 'اتركه فارغًا لإخفائه. مثال: لا توجد رسوم تقديم أو نشر']);
        $this->addOption('foundedYear', 'FieldText', ['label' => 'سنة التأسيس']);
        $this->addOption('policyLinks', 'FieldTextarea', ['label' => 'روابط السياسات (سطر لكل رابط: المفتاح|الرابط)',
            'description' => 'المفاتيح: aims, board, review, ethics, openaccess, guidelines, apc, archiving, privacy. الرابط الفارغ يُحوَّل لصفحات OJS المناسبة.']);
        $this->addOption('indexing', 'FieldTextarea', ['label' => 'قواعد البيانات والفهارس (سطر لكل جهة: الاسم|الرابط|رابط الشعار)',
            'description' => 'تظهر في «مستطيل التصنيف والفهرسة» في الواجهة وفي التذييل. رابط الشعار اختياري (صورة مرفوعة على الموقع). لا تُدرج إلا جهة مفهرسة فعلًا، فالادعاء غير الصحيح يضر بتقييم المجلة. مثال: DOAJ|https://doaj.org/toc/1658-9718']);
        $this->addOption('indexingBadge', 'FieldText', ['label' => 'شارة التصنيف المعتمد (تظهر بارزة في مستطيل الفهرسة)', 'isMultilingual' => true,
            'description' => 'مثال: معامل أرسيف Arcif · الفئة Q2 · 2025. اتركه فارغًا لإخفائه.']);
        $this->addOption('indexingNote', 'FieldText', ['label' => 'سطر توضيحي تحت الشارة', 'isMultilingual' => true,
            'description' => 'مثال: حاصلة على معايير اعتماد معامل التأثير والاستشهاد العربي (أرسيف) للفئة Q2 لعام 2025.']);
        $this->addOption('crossmark', 'FieldOptions', ['label' => 'Crossmark', 'options' => [['value' => true, 'label' => 'إظهار زر Crossmark في صفحة كل بحث له DOI']], 'default' => true,
            'description' => 'المجلة مشتركة في Crossmark عبر OJT، والزر لا يظهر مع هذا القالب إلا بهذا الخيار (جولة OJT الثانية، 2 ديسمبر 2026).']);
        $this->addOption('editorialStats', 'FieldOptions', ['label' => 'مؤشرات التحرير في الواجهة', 'options' => [['value' => true, 'label' => 'إظهار «نسبة القبول» و«أيام القرار الأول» (بالتعريف الموثّق في docs/ar/METRICS.md) مع سطر المنهجية']], 'default' => false,
            'description' => 'معطّل افتراضيًا حتى تعتمد هيئة التحرير التعريف وتراجع الأرقام.']);
        $this->addOption('slideshow', 'FieldOptions', ['label' => 'عرض الشرائح (سلايد شو)', 'options' => [['value' => true, 'label' => 'عرض الشرائح في الصفحة الرئيسة: العدد الحالي + الإعلانات ذات الصور + الشرائح المضافة يدويًا']], 'default' => true]);
        $this->addOption('slides', 'FieldTextarea', ['label' => 'شرائح إضافية (سطر لكل شريحة: رابط الصورة أو الفيديو|العنوان|الرابط|وصف قصير)',
            'description' => 'الصورة: رابط ملف مرفوع على الموقع. الفيديو: رابط YouTube أو ملف mp4. مثال: /public/journals/1/slide-conf.jpg|مؤتمر تدبر 2026|/tadabburmag/announcement/view/40|التسجيل مفتوح']);
        $this->addOption('policyHubPath', 'FieldText', ['label' => 'مسار صفحة «السياسات» الجامعة', 'default' => 'policies',
            'description' => 'أنشئ صفحة ثابتة (Static Page) بهذا المسار، وسيعرض القالب تحتها كل السياسات مجمّعة مع بحث فوري. ثم استبدل القائمة المنسدلة للسياسات برابط واحد إليها.']);
        $this->addOption('policyHub', 'FieldTextarea', ['label' => 'محتوى صفحة السياسات (سطر لكل صفحة ثابتة، وسطر يبدأ بـ # لعنوان مجموعة)',
            'description' => 'مثال: «# النشر والوصول المفتوح | Publishing & Open Access» ثم سطر لكل مسار: openaccess. يمكن إضافة عنوان بديل أو رابط: about/privacy|بيان الخصوصية|Privacy Statement. اتركه فارغًا لعرض كل الصفحات الثابتة.']);
        $this->addOption('newsTicker', 'FieldOptions', ['label' => 'شريط الأخبار', 'options' => [['value' => true, 'label' => 'شريط متحرك بآخر الإعلانات أعلى الصفحة الرئيسة']], 'default' => true]);
        $this->addOption('whatsapp', 'FieldText', ['label' => 'زر واتساب العائم (رقم دولي بدون +)', 'description' => 'مثال: 966503072333. اتركه فارغًا لإخفاء الزر.']);
        $this->addOption('bilingualAbstract', 'FieldOptions', ['label' => 'صفحة البحث', 'options' => [['value' => true, 'label' => 'عرض العنوان والملخص والكلمات المفتاحية باللغة الأخرى']], 'default' => true]);
        $this->addOption('backendBranding', 'FieldOptions', ['label' => 'لوحة التحكم', 'options' => [['value' => true, 'label' => 'تطبيق ألوان الهوية وخطها على لوحة التحكم']], 'default' => true]);

        // ---------- الأنماط ----------
        $p = $this->colour('primaryColour'); $a = $this->colour('accentColour'); $s = $this->colour('secondaryColour');
        $this->modifyStyle('stylesheet', [
            'addLess' => ['styles/tadabbur.less'],
            'addLessVariables' => "@tdb-primary: $p;\n@tdb-accent: $a;\n@tdb-secondary: $s;\n@bg-base: $p;\n@primary: mix($p, $s, 70%);\n"
                . "@font: \"IBM Plex Sans Arabic\", -apple-system, BlinkMacSystemFont, \"Segoe UI\", Tahoma, sans-serif;\n@font-heading: @font;\n@radius: 6px;\n@rem: 15px;",
        ]);
        $this->removeStyle('font');
        $this->addStyle('tdbFont', 'styles/fonts.less');
        $this->addScript('tdb', 'js/tadabbur.js');

        // ---------- الخطافات ----------
        Hook::add('TemplateManager::display', $this->onDisplay(...));
        Hook::add('Templates::Article::Main', $this->articleMain(...));
        Hook::add('Templates::Article::Details', $this->articleDetails(...));
        Hook::add('TemplateManager::setupBackendPage', $this->onBackendPage(...));
    }

    // ------------------------------------------------------------------ أدوات
    private function colour(string $name): string
    {
        $v = (string) $this->getOption($name);
        return preg_match('/^#[0-9a-fA-F]{6}$/', $v) ? strtolower($v) : self::DEFAULTS[$name];
    }

    /** قيمة خيار متعدد اللغات باللغة الحالية، ثم العربية، ثم أول قيمة */
    public function localized(string $name): string
    {
        $v = $this->getOption($name);
        if (!is_array($v)) return trim((string) $v);
        $l = Locale::getLocale();
        foreach ([$l, 'ar', 'en'] as $k) if (!empty($v[$k])) return trim((string) $v[$k]);
        foreach ($v as $x) if (trim((string) $x) !== '') return trim((string) $x);
        return '';
    }

    /** الكلمات المفتاحية في 3.5 مصفوفات ['name' => ...] */
    public static function kwNames(array $kw): array
    {
        return array_values(array_filter(array_map(fn ($k) => trim(strip_tags(is_array($k) ? (string) ($k['name'] ?? reset($k)) : (string) $k)), $kw)));
    }

    private function lines(string $name): array
    {
        $out = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) $this->getOption($name)) as $line) {
            $parts = array_map('trim', explode('|', $line, 3));
            if ($parts[0] === '') continue;
            $out[] = ['key' => $parts[0], 'url' => $parts[1] ?? '', 'logo' => $parts[2] ?? ''];
        }
        return $out;
    }

    private function policyLinks($request): array
    {
        $u = fn ($page, $op = null, $path = null) => $request->getDispatcher()->url($request, PKPApplication::ROUTE_PAGE, null, $page, $op, $path);
        $ar = Locale::getLocale() === 'ar';
        $links = [
            'aims' => [$ar ? 'الأهداف والنطاق' : 'Aims & Scope', $u('about'), 'target'],
            'board' => [$ar ? 'هيئة التحرير' : 'Editorial Board', $u('about', 'editorialMasthead'), 'users'],
            'review' => [$ar ? 'سياسة التحكيم' : 'Peer Review Policy', $u('about') . '#peerReview', 'review'],
            'ethics' => [$ar ? 'أخلاقيات النشر' : 'Publication Ethics', $u('about') . '#ethics', 'shield'],
            'openaccess' => [$ar ? 'الوصول المفتوح والترخيص' : 'Open Access & Licensing', $u('about') . '#openAccess', 'unlock'],
            'guidelines' => [$ar ? 'دليل المؤلفين' : 'Author Guidelines', $u('about', 'submissions'), 'pen'],
            'apc' => [$ar ? 'رسوم النشر' : 'Publication Fees', $u('about', 'submissions') . '#authorFees', 'coin'],
            'archiving' => [$ar ? 'الأرشفة والحفظ' : 'Archiving', $u('about') . '#archiving', 'archive'],
            'privacy' => [$ar ? 'بيان الخصوصية' : 'Privacy Statement', $u('about', 'privacy'), 'lock'],
        ];
        foreach ($this->lines('policyLinks') as $l) {
            if (isset($links[$l['key']]) && $l['url'] !== '') $links[$l['key']][1] = $l['url'];
        }
        return $links;
    }

    // ------------------------------------------------------------------ الواجهة العامة
    public function onDisplay(string $hookName, array $args): bool
    {
        $tm = $args[0];
        $request = Application::get()->getRequest();
        $context = $request->getContext();
        $tm->assign([
            'tdbTheme' => $this,
            'tdbTagline' => $this->localized('tagline'),
            'tdbPublisher' => $this->localized('publisherName') ?: ($context ? (string) $context->getData('publisherInstitution') : ''),
            'tdbPublisherUrl' => (string) $this->getOption('publisherUrl'),
            'tdbFrequency' => $this->localized('frequency'),
            'tdbReviewType' => $this->localized('reviewType'),
            'tdbApc' => $this->localized('apc'),
            'tdbFounded' => (string) $this->getOption('foundedYear'),
            'tdbIndexing' => array_map(fn ($l) => ['name' => $l['key'], 'url' => self::safeUrl($l['url']), 'logo' => self::safeUrl($l['logo'])], $this->lines('indexing')),
            'tdbIndexBadge' => $this->localized('indexingBadge'),
            'tdbIndexNote' => $this->localized('indexingNote'),
            'tdbTicker' => (bool) $this->getOption('newsTicker'),
            'tdbStatsNote' => (bool) $this->getOption('editorialStats'),
            'tdbIssnPortal' => 'https://portal.issn.org/resource/ISSN/',
            'tdbPolicies' => $this->policyLinks($request),
            'tdbLogo' => $request->getBaseUrl() . '/' . $this->getPluginPath() . '/images/logo-tadabbur.png',
            'tdbPublisherLogo' => $request->getBaseUrl() . '/' . $this->getPluginPath() . '/images/logo-khibrat.png',
            'tdbIssnOnline' => $context ? (string) $context->getData('onlineIssn') : '',
            'tdbIssnPrint' => $context ? (string) $context->getData('printIssn') : '',
            'tdbWhatsapp' => preg_replace('/\D+/', '', (string) $this->getOption('whatsapp')),
            'tdbLicenseUrl' => $context ? (string) $context->getData('licenseUrl') : '',
        ]);
        if ($context) {
            $tm->assign('tdbLocales', Locale::getFormattedDisplayNames($context->getSupportedLocales(), Locale::getLocales(), \PKP\i18n\LocaleMetadata::LANGUAGE_LOCALE_ONLY));
            $this->jsonLd($tm, $request, $context);
            $this->crossmarkHead($tm, $request);
            $this->seoHead($tm, $request, $context);
            if (in_array($request->getRequestedPage(), [null, '', 'index'], true)) {
                $tm->assign('tdbStats', $this->homeStats((int) $context->getId()));
                if ($this->getOption('slideshow')) $tm->assign('tdbSlides', $this->slides($tm, $request));
            }
            $this->policyHub($tm, $request, $context, (string) ($args[1] ?? ''));
        }
        return false;
    }

    /** شرائح الصفحة الرئيسة: اليدوية أولًا، ثم العدد الحالي، ثم الإعلانات ذات الصور (حتى 8) */
    private function slides($tm, $request): array
    {
        $out = [];
        foreach ($this->lines('slides') as $l) {
            $parts = array_map('trim', explode('|', $l['key'] . '|' . $l['url'] . '|' . $l['logo']));
            [$media, $title, $link, $caption] = array_pad($parts, 4, '');
            $media = self::safeUrl($media);
            if ($media === '') continue;
            $out[] = ['media' => $media, 'title' => $title, 'link' => self::safeUrl($link), 'caption' => $caption] + self::mediaKind($media);
        }
        try {
            $issue = $tm->getTemplateVars('issue');
            if ($issue && ($cover = (string) $issue->getLocalizedCoverImageUrl()) !== '') {
                $out[] = ['media' => $cover, 'kind' => 'image', 'cover' => true, 'title' => (string) $issue->getIssueIdentification(),
                    'caption' => __('journal.currentIssue'), 'link' => $request->getDispatcher()->url($request, PKPApplication::ROUTE_PAGE, null, 'issue', 'view', [$issue->getBestIssueId()])];
            }
            foreach ($tm->getTemplateVars('announcements') ?? [] as $an) {
                $img = (string) ($an->imageUrl ?? '');
                if ($img === '' || empty($an->image)) continue;
                $out[] = ['media' => $img, 'kind' => 'image', 'poster' => true, 'title' => (string) $an->getLocalizedData('title'), 'caption' => __('announcement.announcements'),
                    'link' => $request->getDispatcher()->url($request, PKPApplication::ROUTE_PAGE, null, 'announcement', 'view', [$an->id])];
            }
        } catch (\Throwable $e) {
            error_log('[tadabburTheme] slides: ' . $e->getMessage());
        }
        return array_slice($out, 0, 8);
    }

    /** نوع الوسيط: صورة، أو YouTube (بمعرّفه)، أو ملف فيديو */
    public static function mediaKind(string $u): array
    {
        if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $u, $m)) return ['kind' => 'youtube', 'yt' => $m[1]];
        if (preg_match('~\.(mp4|webm)(\?.*)?$~i', $u)) return ['kind' => 'video'];
        return ['kind' => 'image'];
    }

    /**
     * صفحة «السياسات» الجامعة: عند عرض الصفحة (ثابتة أو مخصصة) ذات المسار المحدد، تُلحق بها السياسات مجمّعة.
     * النص يُقرأ من الصفحات المخصصة في قوائم التنقل (navigation_menu_items، النوع NMI_TYPE_CUSTOM) ومن static_pages؛
     * كل سياسة تبقى على رابطها الأصلي.
     */
    private function policyHub($tm, $request, $context, string $template): void
    {
        $path = trim((string) $this->getOption('policyHubPath')) ?: 'policies';
        // الصفحة الجامعة نفسها قد تكون «صفحة ثابتة» (Static Pages) أو «صفحة مخصصة» من قوائم التنقل؛ كلتاهما تُسند title وcontent
        if ((!str_contains($template, 'staticPages') && !str_contains($template, 'navigationMenuItemViewContent')) || $request->getRequestedPage() !== $path) return;
        try {
            $cid = (int) $context->getId(); $loc = Locale::getLocale();
            $pages = [];
            // 1) الصفحات المخصصة في قوائم التنقل (NMI_TYPE_CUSTOM) — وهي أغلب سياسات المجلة (29 من 30 في جولة OJT الثانية)
            $nmi = DB::table('navigation_menu_items as i')->join('navigation_menu_item_settings as s', 's.navigation_menu_item_id', '=', 'i.navigation_menu_item_id')
                ->where('i.context_id', $cid)->where('i.type', 'NMI_TYPE_CUSTOM')->whereNotNull('i.path')->where('i.path', '!=', '')
                ->whereIn('s.setting_name', ['title', 'content'])->select('i.path', 's.locale', 's.setting_name', 's.setting_value')->get();
            foreach ($nmi as $r) $pages[(string) $r->path][$r->setting_name][$r->locale] = (string) $r->setting_value;
            // 2) صفحات إضافة Static Pages إن كانت مفعّلة (جدولها قد لا يوجد)
            try {
                $rows = DB::table('static_pages as p')->join('static_page_settings as s', 's.static_page_id', '=', 'p.static_page_id')
                    ->where('p.context_id', $cid)->whereIn('s.setting_name', ['title', 'content'])
                    ->select('p.path', 's.locale', 's.setting_name', 's.setting_value')->get();
                foreach ($rows as $r) $pages[(string) $r->path][$r->setting_name][$r->locale] ??= (string) $r->setting_value;
            } catch (\Throwable $e) {
            }
            $pick = function (array $v) use ($loc) { foreach ([$loc, 'ar', 'en'] as $k) if (trim(strip_tags($v[$k] ?? '')) !== '') return $v[$k]; foreach ($v as $x) if (trim(strip_tags($x)) !== '') return $x; return ''; };
            $u = fn ($p) => $request->getDispatcher()->url($request, PKPApplication::ROUTE_PAGE, null, $p);
            $groups = []; $g = null;
            $cfg = preg_split('/\r\n|\r|\n/', (string) $this->getOption('policyHub'));
            if (!array_filter($cfg, fn ($l) => trim($l) !== '')) $cfg = array_merge(['#'], array_keys(array_diff_key($pages, [$path => 1])));
            foreach ($cfg as $line) {
                $line = trim($line);
                if ($line === '') continue;
                if ($line[0] === '#') { $t = array_map('trim', explode('|', ltrim($line, '# '), 2)); $groups[] = ['title' => ($loc === 'en' && !empty($t[1])) ? $t[1] : ($t[0] ?? ''), 'items' => []]; continue; }
                if (!$groups) $groups[] = ['title' => '', 'items' => []];
                $f = array_map('trim', explode('|', $line, 3));
                $key = trim($f[0], '/');
                $label = ($loc === 'en' && !empty($f[2])) ? $f[2] : ($f[1] ?? '');
                if (isset($pages[$key])) {
                    $groups[count($groups) - 1]['items'][] = ['id' => 'p-' . preg_replace('/[^A-Za-z0-9_-]/', '', $key), 'title' => $label ?: strip_tags($pick($pages[$key]['title'] ?? [])) ?: $key,
                        'content' => $pick($pages[$key]['content'] ?? []), 'url' => $u($key)];
                } else {
                    $href = preg_match('~^https?://~', $key) ? $key : $request->getDispatcher()->url($request, PKPApplication::ROUTE_PAGE, null, ...array_pad(explode('/', $key, 2), 2, null));
                    $groups[count($groups) - 1]['items'][] = ['id' => 'p-' . substr(md5($key), 0, 8), 'title' => $label ?: $key, 'content' => '', 'url' => $href];
                }
            }
            $groups = array_values(array_filter($groups, fn ($x) => $x['items']));
            if (!$groups) return;
            $tm->assign('tdbPolicyGroups', $groups);
            $tm->assign('content', (string) $tm->getTemplateVars('content') . $tm->fetch($this->getTemplateResource('tdb/policy_hub.tpl')));
        } catch (\Throwable $e) {
            error_log('[tadabburTheme] policy hub: ' . $e->getMessage());
        }
    }

    /** يقبل روابط http(s) والمسارات النسبية فقط (يمنع javascript: وما شابهه) */
    public static function safeUrl(string $u): string
    {
        $u = trim($u);
        return ($u === '' || preg_match('~^(https?://|/)~i', $u)) ? $u : '';
    }

    /**
     * Crossmark (Crossref): الوسم dc.identifier بصيغة doi: والسكربت الرسمي، في صفحة البحث فقط وعند وجود DOI.
     * المرجع: https://www.crossref.org/documentation/crossmark/crossmark-button/
     */
    private function crossmarkHead($tm, $request): void
    {
        if (!$this->getOption('crossmark') || $request->getRequestedPage() !== 'article') return;
        $publication = $tm->getTemplateVars('publication');
        $doi = $publication ? (string) $publication->getDoi() : '';
        if ($doi === '') return;
        $tm->addHeader('tdbDcIdentifier', '<meta name="dc.identifier" content="doi:' . htmlspecialchars($doi, ENT_QUOTES) . '">', ['contexts' => 'frontend']);
        $tm->addJavaScript('tdbCrossmark', 'https://crossmark-cdn.crossref.org/widget/v2.0/widget.js', ['contexts' => 'frontend', 'inline' => false]);
    }

    /**
     * وسوم SEO الناقصة في OJS 3.5 (تحقق 2 ديسمبر على الإنتاج): canonical ذاتي، ووصف لكل بحث/عدد/إعلان،
     * وOpen Graph وTwitter. لا يكرر ما يكتبه OJS نفسه: hreflang (لكل الصفحات) ووصف الرئيسة (searchDescription).
     * لا يُكتب canonical لصفحات البحث الداخلي أو ذات المعاملات أو عرض الملفات (galley)، ولا لصفحات الدخول والحساب.
     */
    private function seoHead($tm, $request, $context): void
    {
        $page = (string) $request->getRequestedPage(); $op = (string) $request->getRequestedOp();
        $args = $request->getRequestedArgs();
        $isHome = in_array($page, ['', 'index'], true);
        $publication = $tm->getTemplateVars('publication'); $article = $tm->getTemplateVars('article');
        $issue = $tm->getTemplateVars('issue'); $announcement = $tm->getTemplateVars('announcement');
        $isArticle = $page === 'article' && $op === 'view' && $publication && $article && count($args) === 1;
        $isIssue = $page === 'issue' && $op === 'view' && $issue && count($args) <= 1;
        $isAnn = $page === 'announcement' && $op === 'view' && $announcement;
        $isPage = $isHome || $isArticle || $isIssue || $isAnn || ($page === 'issue' && $op === 'archive')
            || ($page === 'about' && in_array($op, ['', 'index', 'submissions', 'editorialMasthead', 'contact', 'privacy'], true))
            || ($page === 'announcement' && in_array($op, ['', 'index'], true))
            || (!in_array($page, ['search', 'login', 'user', 'notification', 'gateway', 'oai', 'api', 'payment', 'submission', 'dashboard', 'management', 'workflow', 'reviewer', 'author', 'stats', 'sitemap', 'catalog'], true) && $op === 'index' && !$args);
        if (!$isPage || $request->getQueryString() !== '') return;

        $e = fn ($v) => htmlspecialchars(trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode((string) $v, ENT_QUOTES | ENT_HTML5, 'UTF-8')))), ENT_QUOTES, 'UTF-8');
        $cut = function (string $t, int $n = 200): string {
            $t = trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode($t, ENT_QUOTES | ENT_HTML5, 'UTF-8'))));
            if (mb_strlen($t) <= $n) return $t;
            $t = mb_substr($t, 0, $n); $sp = mb_strrpos($t, ' ');
            return rtrim($sp > $n * 0.6 ? mb_substr($t, 0, $sp) : $t, " ،,.;:-") . '…';
        };
        $url = $request->getRequestUrl();
        $site = (string) $context->getLocalizedName();
        $loc = Locale::getLocale();
        $title = ''; $desc = ''; $img = ''; $type = 'website'; $extra = [];
        try {
            if ($isArticle) {
                $type = 'article';
                $title = strip_tags((string) $publication->getLocalizedFullTitle());
                $abs = (string) ($publication->getLocalizedData('abstract') ?: (array_values(array_filter((array) $publication->getData('abstract')))[0] ?? ''));
                $desc = $cut($abs);
                $img = (string) $publication->getLocalizedCoverImageUrl((int) $context->getId());
                if (!$img && $issue) $img = (string) $issue->getLocalizedCoverImageUrl();
                if ($d = $publication->getData('datePublished')) $extra[] = '<meta property="article:published_time" content="' . $e(date('Y-m-d', strtotime((string) $d))) . '">';
            } elseif ($isIssue) {
                $title = (string) $issue->getIssueIdentification();
                $desc = $cut((string) $issue->getLocalizedDescription()) ?: $cut($title . ' — ' . $site);
                $img = (string) $issue->getLocalizedCoverImageUrl();
            } elseif ($isAnn) {
                $title = (string) $announcement->getLocalizedData('title');
                $desc = $cut((string) ($announcement->getLocalizedData('descriptionShort') ?: $announcement->getLocalizedData('description')));
            } else {
                $title = (string) ($tm->getTemplateVars('pageTitleTranslated') ?: $tm->getTemplateVars('title') ?: $site);
                $desc = $cut((string) ($context->getLocalizedData('searchDescription') ?: $context->getLocalizedData('description')));
            }
        } catch (\Throwable $e2) {
            error_log('[tadabburTheme] seo: ' . $e2->getMessage());
        }
        if (!$img) {
            $thumb = $context->getLocalizedData('journalThumbnail');
            $img = $thumb && !empty($thumb['uploadName']) ? $request->getBaseUrl() . '/' . (new \APP\file\PublicFileManager())->getContextFilesPath((int) $context->getId()) . '/' . $thumb['uploadName'] : $request->getBaseUrl() . '/' . $this->getPluginPath() . '/images/logo-tadabbur.png';
        }
        if ($img && !preg_match('~^https?://~', $img)) $img = $request->getBaseUrl() . '/' . ltrim($img, '/');
        $h = ['<link rel="canonical" href="' . $e($url) . '">'];
        if ($desc !== '' && !$isHome) $h[] = '<meta name="description" content="' . $e($desc) . '">';
        $og = ['og:type' => $type, 'og:site_name' => $site, 'og:title' => $title ?: $site, 'og:url' => $url,
            'og:locale' => str_starts_with($loc, 'ar') ? 'ar_AR' : (str_starts_with($loc, 'en') ? 'en_US' : $loc)];
        if ($desc !== '') $og['og:description'] = $desc;
        if ($img) $og['og:image'] = $img;
        foreach ($og as $k => $v) $h[] = '<meta property="' . $k . '" content="' . $e($v) . '">';
        $h = array_merge($h, $extra);
        $h[] = '<meta name="twitter:card" content="' . ($img ? 'summary_large_image' : 'summary') . '">';
        $h[] = '<meta name="twitter:title" content="' . $e($title ?: $site) . '">';
        if ($desc !== '') $h[] = '<meta name="twitter:description" content="' . $e($desc) . '">';
        if ($img) $h[] = '<meta name="twitter:image" content="' . $e($img) . '">';
        $tm->addHeader('tdbSeo', implode("\n", $h), ['contexts' => 'frontend']);
    }

    /**
     * مؤشرات الصفحة الرئيسة (تُحسب من بيانات OJS وتُخزَّن ساعة).
     * التعريفات (2.2.0، بعد مراجعة 28 نوفمبر):
     *  - «بحث محكّم منشور»: بحوث منشورة (status=3) نسختها الحالية في قسم محكَّم (sections.meta_reviewed=1).
     *  - «نسبة القبول»: من البحوث المقدَّمة في آخر 3 سنوات في الأقسام المحكّمة والتي صدر فيها قرار نهائي:
     *      مقبول = Decision::ACCEPT فقط (لا يُحسب SKIP_EXTERNAL_REVIEW)، مرفوض = DECLINE أو INITIAL_DECLINE
     *      ما لم يُلغَ بـ REVERT_DECLINE / REVERT_INITIAL_DECLINE لاحقًا.
     *  - «أيام حتى القرار الأول (الوسيط)»: من تاريخ التقديم إلى أول قرار تحريري جوهري
     *      (ACCEPT, PENDING_REVISIONS, RESUBMIT, DECLINE, INITIAL_DECLINE)؛ لا يُحسب الإرسال للتحكيم ولا التوصيات.
     *  - المؤشران الأخيران لا يظهران إلا إذا فعّل المدير الخيار editorialStats، ومعهما سطر المنهجية.
     */
    private function homeStats(int $cid): array
    {
        $key = 'homeStats2_' . $cid;
        $cached = json_decode((string) $this->getSetting($cid, $key), true);
        if (is_array($cached) && ($cached['t'] ?? 0) > time() - 3600) $s = $cached['s'];
        else {
            $s = self::computeStats($cid);
            $this->updateSetting($cid, $key, json_encode(['t' => time(), 's' => $s]), 'string');
        }
        $out = [];
        if (!empty($s['articles'])) $out[] = ['value' => (string) $s['articles'], 'label' => __('plugins.themes.tadabbur.stArticles')];
        if (!empty($s['issues'])) $out[] = ['value' => (string) $s['issues'], 'label' => __('plugins.themes.tadabbur.stIssues')];
        if ($this->getOption('editorialStats')) {
            if (isset($s['acceptance']) && $s['acceptance'] !== null) $out[] = ['value' => $s['acceptance'] . '%', 'label' => __('plugins.themes.tadabbur.stAcceptance')];
            if (isset($s['decision']) && $s['decision'] !== null) $out[] = ['value' => (string) $s['decision'], 'label' => __('plugins.themes.tadabbur.stDecision')];
        }
        return $out;
    }

    /** @return array{articles:?int,issues:?int,acceptance:?int,decision:?int,n:int} */
    public static function computeStats(int $cid): array
    {
        $D = \PKP\decision\Decision::class;
        $s = ['articles' => null, 'issues' => null, 'acceptance' => null, 'decision' => null, 'n' => 0];
        try {
            $reviewed = fn ($q) => $q->join('publications as p', 'p.publication_id', '=', 's.current_publication_id')
                ->join('sections as sec', 'sec.section_id', '=', 'p.section_id')->where('sec.meta_reviewed', 1);
            $s['articles'] = $reviewed(DB::table('submissions as s'))->where('s.context_id', $cid)->where('s.status', 3)->count();
            $s['issues'] = DB::table('issues')->where('journal_id', $cid)->where('published', 1)->count();
            $since = date('Y-m-d', strtotime('-3 years'));
            $rows = $reviewed(DB::table('edit_decisions as d')->join('submissions as s', 's.submission_id', '=', 'd.submission_id'))
                ->where('s.context_id', $cid)->where('s.date_submitted', '>=', $since)
                ->select('d.submission_id', 'd.decision', 'd.date_decided', 's.date_submitted')->orderBy('d.date_decided')->get();
            $final = []; $first = [];
            $substantive = [$D::ACCEPT, $D::PENDING_REVISIONS, $D::RESUBMIT, $D::DECLINE, $D::INITIAL_DECLINE];
            foreach ($rows as $r) {
                $sid = (int) $r->submission_id; $dec = (int) $r->decision;
                if ($dec === $D::ACCEPT) $final[$sid] = 'acc';
                elseif (in_array($dec, [$D::DECLINE, $D::INITIAL_DECLINE], true)) $final[$sid] = 'rej';
                elseif (in_array($dec, [$D::REVERT_DECLINE, $D::REVERT_INITIAL_DECLINE], true) && ($final[$sid] ?? '') === 'rej') unset($final[$sid]);
                if (!isset($first[$sid]) && in_array($dec, $substantive, true) && $r->date_submitted) {
                    $first[$sid] = max(0, (int) round((strtotime((string) $r->date_decided) - strtotime((string) $r->date_submitted)) / 86400));
                }
            }
            $acc = count(array_filter($final, fn ($v) => $v === 'acc'));
            $s['n'] = count($final);
            $s['acceptance'] = $s['n'] >= 10 ? (int) round(100 * $acc / $s['n']) : null;
            $f = array_values($first); sort($f); $n = count($f);
            $s['decision'] = $n >= 10 ? (int) round($n % 2 ? $f[intdiv($n, 2)] : ($f[$n / 2 - 1] + $f[$n / 2]) / 2) : null;
        } catch (\Throwable $e) { error_log('[tadabbur theme] stats: ' . $e->getMessage()); }
        return $s;
    }

    private function jsonLd($tm, $request, $context): void
    {
        $journalUrl = $request->getDispatcher()->url($request, PKPApplication::ROUTE_PAGE, null, 'index');
        $periodical = array_filter([
            '@type' => 'Periodical', 'name' => (string) $context->getLocalizedName(), 'url' => $journalUrl,
            'issn' => array_values(array_filter([(string) $context->getData('onlineIssn'), (string) $context->getData('printIssn')])) ?: null,
            'publisher' => ($pub = $this->localized('publisherName') ?: (string) $context->getData('publisherInstitution')) ? ['@type' => 'Organization', 'name' => $pub] : null,
            'inLanguage' => $context->getSupportedLocales(),
        ]);
        $data = ['@context' => 'https://schema.org'] + $periodical;
        $publication = $tm->getTemplateVars('publication');
        $article = $tm->getTemplateVars('article');
        if ($request->getRequestedPage() === 'article' && $publication && $article) {
            $authors = [];
            foreach ($publication->getData('authors') ?? [] as $au) {
                $authors[] = array_filter(['@type' => 'Person', 'name' => $au->getFullName(), 'sameAs' => $au->getData('orcid') ?: null]);
            }
            $doi = $publication->getDoi();
            $data = array_filter([
                '@context' => 'https://schema.org', '@type' => 'ScholarlyArticle',
                'headline' => strip_tags((string) $publication->getLocalizedFullTitle()),
                'name' => strip_tags((string) $publication->getLocalizedFullTitle()),
                'author' => $authors ?: null,
                'datePublished' => $publication->getData('datePublished') ?: null,
                'inLanguage' => $publication->getData('locale') ?: null,
                'identifier' => $doi ? 'https://doi.org/' . $doi : null,
                'sameAs' => $doi ? 'https://doi.org/' . $doi : null,
                'license' => $publication->getData('licenseUrl') ?: null,
                'keywords' => ($kw = self::kwNames((array) $publication->getLocalizedData('keywords'))) ? implode(', ', $kw) : null,
                'pagination' => $publication->getData('pages') ?: null,
                'url' => $request->getDispatcher()->url($request, PKPApplication::ROUTE_PAGE, null, 'article', 'view', [$article->getBestId()]),
                'isPartOf' => $periodical,
            ]);
        } elseif (!in_array($request->getRequestedPage(), [null, '', 'index'], true)) {
            return;
        }
        $tm->addHeader('tdbJsonLd', '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . '</script>', ['contexts' => 'frontend']);
    }

    /** ملخص البحث باللغات الأخرى (متطلب Scopus/WoS: عنوان وملخص إنجليزيان) */
    public function articleMain(string $hookName, array $args): bool
    {
        if (!$this->getOption('bilingualAbstract')) return false;
        $smarty = $args[1]; $output = &$args[2];
        $publication = $smarty->getTemplateVars('publication');
        if (!$publication) return false;
        $current = Locale::getLocale();
        $blocks = [];
        foreach ((array) $publication->getData('title') as $locale => $title) {
            if ($locale === $current || trim(strip_tags((string) $title)) === '') continue;
            $abstract = (string) ($publication->getData('abstract')[$locale] ?? '');
            $keywords = self::kwNames((array) ($publication->getData('keywords')[$locale] ?? []));
            $blocks[] = [
                'locale' => $locale, 'dir' => Locale::getMetadata($locale)?->isRightToLeft() ? 'rtl' : 'ltr',
                'langName' => Locale::getMetadata($locale)?->getDisplayName($current) ?? $locale,
                'title' => $publication->getLocalizedFullTitle($locale), 'abstract' => $abstract, 'keywords' => $keywords,
            ];
        }
        if (!$blocks) return false;
        $smarty->assign('tdbOtherLangs', $blocks);
        $output .= $smarty->fetch($this->getTemplateResource('tdb/article_other_languages.tpl'));
        return false;
    }

    /** تاريخ البحث + نسخ DOI في عمود التفاصيل */
    public function articleDetails(string $hookName, array $args): bool
    {
        $smarty = $args[1]; $output = &$args[2];
        $article = $smarty->getTemplateVars('article');
        $publication = $smarty->getTemplateVars('publication');
        if (!$article || !$publication) return false;
        $accepted = null;
        try {
            $accepted = DB::table('edit_decisions')->where('submission_id', $article->getId())
                ->where('decision', \PKP\decision\Decision::ACCEPT)->max('date_decided');
        } catch (\Throwable $e) {
        }
        $smarty->assign([
            'tdbReceived' => $article->getData('dateSubmitted'),
            'tdbAccepted' => $accepted,
            'tdbPublished' => $publication->getData('datePublished'),
            'tdbDoi' => $publication->getDoi(),
            'tdbCrossmark' => (bool) $this->getOption('crossmark') && (string) $publication->getDoi() !== '',
            'tdbShareTitle' => strip_tags((string) $publication->getLocalizedFullTitle()),
        ]);
        $output .= $smarty->fetch($this->getTemplateResource('tdb/article_history.tpl'));
        return false;
    }

    // ------------------------------------------------------------------ لوحة التحكم
    public function onBackendPage(string $hookName, array $args = []): bool
    {
        // 2.1: طبقة تجاوب للوحة التحكم على الجوال والجهاز اللوحي (مستقلة عن خيار الألوان)
        try {
            $request = Application::get()->getRequest();
            $tm = TemplateManager::getManager($request);
            $base = $request->getBaseUrl() . '/' . $this->getPluginPath();
            $ver = '?v=' . substr(md5((string) @filemtime(__DIR__ . '/styles/backend-responsive.css') . (string) @filemtime(__DIR__ . '/js/backend.js')), 0, 8);
            $tm->addStyleSheet('tdbBackendResponsive', $base . '/styles/backend-responsive.css' . $ver, ['contexts' => 'backend', 'priority' => TemplateManager::STYLE_SEQUENCE_LAST]);
            $tm->addJavaScript('tdbBackendJs', $base . '/js/backend.js' . $ver, ['contexts' => 'backend', 'priority' => TemplateManager::STYLE_SEQUENCE_LAST]);
        } catch (\Throwable $e) {
            error_log('[tadabburTheme] backend responsive: ' . $e->getMessage());
        }
        if (!$this->getOption('backendBranding')) return false;
        try {
            $request = Application::get()->getRequest();
            // ملف لكل مجلة: لا يحذف تحديثُ مجلةٍ نسخةَ مجلةٍ أخرى (F28)
            $cid = (int) ($request->getContext()?->getId() ?? 0);
            $prefix = 'tdb-backend-c' . $cid . '-';
            $name = $prefix . $this->backendVersion($request) . '.css';
            $file = Core::getBaseDir() . '/cache/' . $name;
            if (!is_file($file)) {
                foreach (glob(Core::getBaseDir() . '/cache/' . $prefix . '*.css') ?: [] as $old) @unlink($old);
                $css = (new classes\BackendStyleBuilder(Core::getBaseDir() . '/styles/build.css',
                    $this->colour('primaryColour'), $this->colour('accentColour'), $this->colour('secondaryColour'),
                    $request->getBaseUrl() . '/' . $this->getPluginPath(), $request->getBaseUrl() . '/styles'))->build();
                // كتابة ذرّية: ملف مؤقت ثم rename حتى لا يُخدَم ملف نصف مكتوب
                $tmp = $file . '.' . bin2hex(random_bytes(4)) . '.tmp';
                if (@file_put_contents($tmp, $css) === false || !@rename($tmp, $file)) { @unlink($tmp); return false; }
            }
            // يحل محل styles/build.css (الاسم build والأولوية نفسها) فيبقى ترتيب القواعد كما هو
            TemplateManager::getManager($request)->addStyleSheet('build', $request->getBaseUrl() . '/cache/' . $name,
                ['contexts' => 'backend', 'priority' => TemplateManager::STYLE_SEQUENCE_CORE]);
        } catch (\Throwable $e) {
            error_log('[tadabburTheme] backend css: ' . $e->getMessage());
        }
        return false;
    }

    private function backendVersion($request): string
    {
        $css = Core::getBaseDir() . '/styles/build.css';
        return substr(md5(implode('|', [is_file($css) ? filemtime($css) : 0, $request->getBaseUrl(), $this->colour('primaryColour'),
            $this->colour('accentColour'), $this->colour('secondaryColour'), (string) @filemtime(__DIR__ . '/classes/BackendStyleBuilder.php')])), 0, 12);
    }
}
