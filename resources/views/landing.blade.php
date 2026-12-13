@php
    $wa = 'https://wa.me/212633220047';
    $waDemo = $wa . '?text=' . rawurlencode('السلام عليكم، أريد طلب عرض نظام Nadif');
    $waBasic = $wa . '?text=' . rawurlencode('أريد الاشتراك في Nadif فقط');
    $waPlus = $wa . '?text=' . rawurlencode('أريد الاشتراك في Nadif مع التجهيز');

    // Icônes SVG intégrées (aucune bibliothèque externe).
    $paths = [
        'check'     => '<path d="M20 6 9 17l-5-5"/>',
        'x'         => '<path d="M18 6 6 18M6 6l12 12"/>',
        'chat'      => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
        'phone'     => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'mail'      => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
        'login'     => '<path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/>',
        'arrow'     => '<path d="M19 12H5m7 7-7-7 7-7"/>',
        'clipboard' => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4.5V3h6v1.5M8 9h8M8 13h8M8 17h5"/>',
        'search'    => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/>',
        'wallet'    => '<path d="M4 6.5A2.5 2.5 0 0 1 6.5 4H19a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H6.5A2.5 2.5 0 0 1 4 17.5z"/><path d="M4 7h15M16 13h4"/>',
        'users'     => '<circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1M16 5.5a3 3 0 0 1 0 5.8M18 14a5 5 0 0 1 3 4.5V20"/>',
        'message'   => '<path d="M4 5h16v11H7l-3 3z"/><path d="M8 9h8M8 12h5"/>',
        'refresh'   => '<path d="M21 12a9 9 0 0 1-15.5 6.2L3 16M3 12a9 9 0 0 1 15.5-6.2L21 8M21 3v5h-5M3 21v-5h5"/>',
        'package'   => '<path d="M21 8 12 3 3 8v8l9 5 9-5z"/><path d="m3 8 9 5 9-5M12 13v8"/>',
        'tablet'    => '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M11 18h2"/>',
        'laptop'    => '<rect x="4" y="5" width="16" height="11" rx="1.5"/><path d="M2 19h20"/>',
        'monitor'   => '<rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/>',
        'wifi'      => '<path d="M12 20h.01M2 8.8a15 15 0 0 1 20 0M5 12.9a10 10 0 0 1 14 0M8.5 16.4a5 5 0 0 1 7 0"/>',
        'cloud'     => '<path d="M17.5 19H9a7 7 0 1 1 6.7-9h1.8a4.5 4.5 0 1 1 0 9Z"/>',
        'devices'   => '<rect x="3" y="4" width="13" height="10" rx="1.5"/><rect x="15" y="9" width="6" height="11" rx="1.5"/><path d="M6 18h6"/>',
        'chevron'   => '<path d="m6 9 6 6 6-6"/>',
        'facebook'  => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
        'instagram' => '<rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/>',
        'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
    ];
    $icon = fn (string $name, string $class = 'i') =>
        '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[$name] . '</svg>';

    $problems = [
        ['p' => 'حوايج ديال الناس كايتلفو', 'c' => 'طلبات بزاف وصعيب تعقل على كلشي', 's' => 'تتبع رقمي'],
        ['p' => 'صعيب تعرف الحوايج ديال كل كليان', 'c' => 'الورقة كاضيع، معلومات غير كافية', 's' => 'نظام رقمي'],
        ['p' => 'الكليان كايجي يسول واش حوايجو واجدين', 'c' => 'التواصل مع الزبون منعدم', 's' => 'التواصل الدائم مع الزبون'],
        ['p' => 'صعوبة حساب المصارف والمداخل والأرباح الصافية', 'c' => 'ماتقدرش تعرف شنو باقي فالدمة وشنو لي خالص', 's' => 'تقرير يومي دقيق'],
    ];
    $before = ['الوراق، دفتار، الصبون، المصلوح، الكليان...', 'الحوايج تلفو الكليان كايجي غير يسول', 'كلشي خصك تعقل عليه نتا', 'مايقدر حتى واحد يخدم فبلاصتك'];
    $after = ['كلشي مسجل الكليان حوايجهوم وفين كاينين', 'الكليان كايتبع الطلب من تيليفونو', 'كلشي كاين فالنظام ماتعقل على والو', 'يقدر أي واحد يخدم معاك'];
    $features = [
        ['t' => 'تسجيل الطلبات سريع', 'd' => 'واجهة سهلة، وسريعة، سجل (جلابة، سروال، جاكيط...) بالألوان والثمن فثواني.', 'i' => 'clipboard'],
        ['t' => 'تتبع الحالة (لوحة التحكم)', 'd' => 'عرف كل طلب واش (تم الاستلام، قيد التنفيذ، أو جاهز).', 'i' => 'search'],
        ['t' => 'التقرير المالي اليومي', 'd' => 'عرف شحال دخلتي، شحال دخلتي كاش، وشحال باقي كيتسال (فالذمة).', 'i' => 'wallet'],
        ['t' => 'إدارة الزبناء', 'd' => 'نظم معلومات الزبناء مع رابط التتبع باش يبقاو ديما راضيين.', 'i' => 'users'],
        ['t' => 'تواصل إحترافي', 'd' => 'علم الزبناء ملي يوجدو حوايجهم باش ياخدوهم.', 'i' => 'message'],
    ];
    $steps = [
        ['t' => 'سجل الطلب', 'd' => 'غير كايجي الكليان، سجل الطلب ديالو فثواني.', 'i' => 'clipboard'],
        ['t' => 'تتبع الخدمة', 'd' => 'تفعيل حالة الطلب (تم الإستلام، في الغسيل، جاهز...)', 'i' => 'refresh'],
        ['t' => 'تسليم الطلب', 'd' => 'غير توجد الخدمة، علم الكليان عبر رسالة تلقائية من النظام.', 'i' => 'package'],
    ];
    $devices = [['t' => 'تابليت', 'i' => 'tablet'], ['t' => 'لابتوب', 'i' => 'laptop'], ['t' => 'بيسي', 'i' => 'monitor']];
    $budgets = [
        ['t' => 'ميزانية اقتصادية', 'd' => 'جهاز مناسب للبداية بأقل تكلفة ممكنة.'],
        ['t' => 'ميزانية متوسطة', 'd' => 'تجهيز عملي وقوي للاستعمال اليومي المكثف.'],
        ['t' => 'تجهيز كامل', 'd' => 'Tablet + Printer + التجهيز المناسب للمصبنة ديالك.'],
    ];
    $faq = [
        ['q' => 'واش ضروري يكون عندي إنترنت قوي؟', 'a' => 'Nadif مصمم باش يخدم بأقل صبيب إنترنت (حتى 3G أو 4G كافية).'],
        ['q' => 'واش نقدر نخدم به من التليفون؟', 'a' => 'ماتستعملوش فالكونتوار، Nadif كيخدم من أي جهاز فيه متصفح (تليفون، تابلت، حاسوب).'],
        ['q' => 'إلا ضاع ليا الجهاز، واش المعلومات كيمشيو؟', 'a' => 'جميع المعلومات ديالك مسجلة بأمان فالسحاب (Cloud)، غير كتدخل من جهاز آخر كتلقى كلشي كيف خليتيه.'],
        ['q' => 'واش كاين دعم فني إلا وقع ليا مشكل؟', 'a' => 'فريق Nadif متاح دائماً عبر الواتساب وبالمكالمات باش يواكبك ويحل أي مشكل تقني.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nadif - سيّر مصبنتك بنظام واحد</title>
    <meta name="description" content="Nadif كيساعدك تنظم الطلبات، تتبع الخدمة، وتبقى قريب من زبنائك — من أي جهاز وعبر الإنترنت.">
    <meta name="theme-color" content="#0b3dff">
    <link rel="canonical" href="{{ url('/') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="ar_MA">
    <meta property="og:site_name" content="Nadif">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:title" content="Nadif - نظام تسيير المصابن">
    <meta property="og:description" content="نظام عملي لتنظيم وتسيير وتتبع العمل اليومي للمصابن ومحلات التنظيف في المغرب.">
    <meta property="og:image" content="{{ asset('images/nadif-hero-1600.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="{{ asset('images/nadif-hero-1600.webp') }}" imagesrcset="{{ asset('images/nadif-hero-900.webp') }} 900w, {{ asset('images/nadif-hero-1600.webp') }} 1600w" imagesizes="(max-width: 960px) 100vw, 50vw">

    <style>
        :root {
            color-scheme: light;
            --blue: #0b3dff; --blue-d: #062fd1; --blue-50: #eef2ff; --blue-100: #dde5ff;
            --ink: #0b1a2e; --ink-2: #3c4a5e; --muted: #6b7789;
            --line: #e4e8f0; --soft: #f5f7fb; --white: #fff;
            --red: #d42a2a; --red-50: #fdf0f0; --wa: #1fa855;
            --radius: 18px; --shadow: 0 1px 2px rgb(11 26 46 / .05), 0 8px 24px rgb(11 26 46 / .06);
            --wrap: 1200px; --gutter: max(20px, 5vw);
        }
        *, *::before, *::after { box-sizing: border-box; }
        * { min-width: 0; margin: 0; }
        html { scroll-behavior: smooth; scroll-padding-top: 84px; -webkit-text-size-adjust: 100%; }
        body {
            font: 400 17px/1.7 'IBM Plex Sans Arabic', 'Segoe UI', Tahoma, Arial, sans-serif;
            color: var(--ink); background: var(--white); overflow-x: clip;
            -webkit-font-smoothing: antialiased;
        }
        img { max-width: 100%; height: auto; display: block; }
        a { color: inherit; text-decoration: none; }
        ul { list-style: none; padding: 0; }
        h1, h2, h3, h4 { line-height: 1.25; font-weight: 700; letter-spacing: 0; }
        :focus-visible { outline: 3px solid var(--blue); outline-offset: 3px; border-radius: 8px; }
        .i { width: 22px; height: 22px; flex: none; }
        .wrap { width: 100%; max-width: calc(var(--wrap) + 2 * var(--gutter)); margin-inline: auto; padding-inline: var(--gutter); }
        .band { padding-block: clamp(64px, 9vw, 112px); }
        .soft { background: var(--soft); }
        .head { max-width: 720px; margin: 0 auto clamp(36px, 5vw, 56px); text-align: center; }
        .head h2 { font-size: clamp(28px, 3.6vw, 42px); }
        .head p { margin-top: 14px; color: var(--ink-2); font-size: clamp(17px, 1.6vw, 19px); }
        .grid { display: grid; gap: 20px; }

        /* Boutons */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            min-height: 52px; padding: 12px 26px; border-radius: 12px;
            font: inherit; font-weight: 600; font-size: 17px; line-height: 1.3; cursor: pointer;
            border: 1.5px solid transparent; transition: background .2s, border-color .2s, transform .2s, box-shadow .2s;
        }
        .btn:hover { transform: translateY(-1px); }
        .btn-primary { background: var(--blue); color: #fff; box-shadow: 0 6px 18px rgb(11 61 255 / .28); }
        .btn-primary:hover { background: var(--blue-d); }
        .btn-ghost { background: #fff; color: var(--ink); border-color: var(--line); }
        .btn-ghost:hover { border-color: var(--blue); color: var(--blue); }
        .btn-white { background: #fff; color: var(--blue); }
        .btn-white:hover { background: var(--blue-50); }
        .btn-outline-white { color: #fff; border-color: rgb(255 255 255 / .45); }
        .btn-outline-white:hover { border-color: #fff; background: rgb(255 255 255 / .08); }
        .btn .i { width: 20px; height: 20px; }

        /* En-tête */
        .top { position: sticky; top: 0; z-index: 40; background: rgb(255 255 255 / .9); backdrop-filter: saturate(1.6) blur(12px); -webkit-backdrop-filter: saturate(1.6) blur(12px); border-bottom: 1px solid var(--line); }
        .top .wrap { display: flex; align-items: center; justify-content: space-between; gap: 24px; height: 72px; }
        .logo img { width: 128px; }
        .nav { display: flex; gap: 30px; font-weight: 500; color: var(--ink-2); font-size: 16px; }
        .nav a:hover { color: var(--blue); }
        .top-cta { display: flex; gap: 10px; align-items: center; }
        .top-cta .btn { min-height: 44px; padding: 8px 18px; font-size: 15px; }
        .login-link { display: inline-flex; align-items: center; gap: 8px; font-weight: 600; font-size: 15px; color: var(--ink-2); padding: 10px 12px; border-radius: 10px; }
        .login-link:hover { color: var(--blue); background: var(--blue-50); }
        .menu { display: none; }
        .menu summary { list-style: none; display: grid; place-items: center; width: 44px; height: 44px; border-radius: 12px; border: 1.5px solid var(--line); color: var(--ink); cursor: pointer; }
        .menu summary::-webkit-details-marker { display: none; }
        .menu summary .i { width: 22px; height: 22px; }
        .menu summary .i-close { display: none; }
        .menu[open] summary { border-color: var(--blue); color: var(--blue); background: var(--blue-50); }
        .menu[open] summary .i-open { display: none; }
        .menu[open] summary .i-close { display: block; }
        .menu-panel { position: absolute; inset-inline: 0; top: 100%; background: #fff; border-bottom: 1px solid var(--line); box-shadow: 0 18px 30px rgb(15 23 42 / .10); padding: 8px 20px 20px; }
        .menu-panel a { display: flex; align-items: center; min-height: 52px; font-weight: 600; font-size: 17px; color: var(--ink); border-bottom: 1px solid var(--line); }
        .menu-panel a:last-child { border-bottom: 0; }
        .menu-panel a:hover { color: var(--blue); }
        .menu-panel .login { gap: 10px; color: var(--blue); }
        .menu-panel .login .i { width: 20px; height: 20px; }

        /* Hero */
        .hero { position: relative; overflow: hidden; background: linear-gradient(180deg, #f3f6ff 0%, #fff 78%); }
        .hero::before { content: ""; position: absolute; inset: -40% -20% auto auto; width: 70vw; height: 70vw; background: radial-gradient(closest-side, rgb(11 61 255 / .10), transparent); pointer-events: none; }
        .hero .wrap { position: relative; display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.08fr); align-items: center; gap: clamp(32px, 5vw, 72px); padding-block: clamp(48px, 7vw, 96px) clamp(56px, 8vw, 104px); }
        .pill { display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 999px; background: #fff; border: 1px solid var(--blue-100); color: var(--blue); font-weight: 600; font-size: 14px; box-shadow: var(--shadow); }
        .pill .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--blue); }
        .hero h1 { margin-top: 22px; font-size: clamp(38px, 5.4vw, 64px); line-height: 1.15; }
        .hero h1 span { color: var(--blue); }
        .hero .lead { margin-top: 20px; max-width: 34em; color: var(--ink-2); font-size: clamp(17px, 1.7vw, 20px); }
        .hero .actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 32px; }
        .trust { display: flex; flex-wrap: wrap; gap: 10px 22px; margin-top: 30px; color: var(--ink-2); font-size: 15px; font-weight: 500; }
        .trust li { display: inline-flex; align-items: center; gap: 8px; }
        .trust .i { width: 18px; height: 18px; color: var(--blue); }
        .shot { position: relative; }
        .shot picture img { width: 100%; aspect-ratio: 1670 / 942; object-fit: cover; border-radius: 22px; box-shadow: 0 30px 70px -20px rgb(11 26 46 / .35), 0 0 0 1px rgb(11 26 46 / .06); }
        .shot .chip { position: absolute; inset-inline-start: clamp(-24px, -2vw, -8px); bottom: clamp(-22px, -2vw, -12px); display: flex; align-items: center; gap: 10px; padding: 12px 16px; background: #fff; border-radius: 14px; box-shadow: 0 12px 32px rgb(11 26 46 / .16); font-weight: 600; font-size: 15px; max-width: 88%; }
        .shot .chip b { display: grid; place-items: center; width: 34px; height: 34px; border-radius: 10px; background: var(--blue-50); color: var(--blue); flex: none; }
        .shot .chip .i { width: 18px; height: 18px; }

        /* Problèmes */
        .problems { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .problem { display: flex; flex-direction: column; padding: 26px; border-radius: var(--radius); background: #fff; border: 1px solid var(--line); box-shadow: var(--shadow); }
        .problem .ico { display: grid; place-items: center; width: 40px; height: 40px; border-radius: 12px; background: var(--red-50); color: var(--red); margin-bottom: 18px; }
        .problem .ico .i { width: 20px; height: 20px; }
        .problem h3 { font-size: 18px; margin-bottom: 14px; }
        .label { display: block; font-size: 13px; font-weight: 600; color: var(--muted); margin-bottom: 4px; }
        .problem p { color: var(--ink-2); font-size: 15px; line-height: 1.6; }
        .problem .fix { margin-top: auto; padding-top: 16px; border-top: 1px solid var(--line); }
        .problem > div:first-of-type { margin-bottom: 16px; }
        .fix .tag { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 999px; background: var(--blue-50); color: var(--blue); font-weight: 600; font-size: 15px; }
        .fix .tag .i { width: 16px; height: 16px; }
        .accent-red { color: var(--red); }
        .nowrap { display: inline-block; }

        /* Avant / après */
        .compare { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; max-width: 1040px; margin-inline: auto; }
        .side { padding: clamp(26px, 3.4vw, 40px); border-radius: 22px; }
        .side h3 { display: flex; align-items: center; gap: 12px; font-size: 24px; margin-bottom: 24px; }
        .side h3 b { display: grid; place-items: center; width: 40px; height: 40px; border-radius: 12px; }
        .side li { display: flex; align-items: flex-start; gap: 12px; padding-block: 12px; font-size: 17px; }
        .side li + li { border-top: 1px solid var(--line); }
        .side li .i { width: 20px; height: 20px; margin-top: 4px; }
        .side.bad { background: #fff; border: 1px solid var(--line); color: var(--ink-2); }
        .side.bad h3 { color: var(--ink); } .side.bad h3 b { background: var(--red-50); color: var(--red); } .side.bad li .i { color: var(--red); }
        .side.good { background: var(--blue); color: #fff; box-shadow: 0 24px 60px -20px rgb(11 61 255 / .55); }
        .side.good h3 b { background: rgb(255 255 255 / .16); }
        .side.good li + li { border-color: rgb(255 255 255 / .18); }
        .side.good li .i { color: #b9c8ff; }

        /* Fonctionnalités */
        .features { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .feature { padding: 30px; border-radius: var(--radius); border: 1px solid var(--line); background: #fff; transition: border-color .2s, box-shadow .2s; }
        .feature:hover { border-color: var(--blue-100); box-shadow: var(--shadow); }
        .feature .ico { display: grid; place-items: center; width: 48px; height: 48px; border-radius: 14px; background: var(--blue-50); color: var(--blue); margin-bottom: 20px; }
        .feature h3 { font-size: 20px; margin-bottom: 8px; }
        .feature p { color: var(--ink-2); font-size: 16px; }
        .feature.cta { background: var(--ink); color: #fff; border-color: var(--ink); display: flex; flex-direction: column; justify-content: space-between; gap: 22px; }
        .feature.cta p { color: #c3cbd8; }

        /* Étapes */
        .steps { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; counter-reset: step; position: relative; }
        .step { position: relative; padding: 30px; border-radius: var(--radius); background: #fff; border: 1px solid var(--line); }
        .step .num { position: absolute; inset-block-start: 26px; inset-inline-end: 28px; font-size: 44px; font-weight: 700; line-height: 1; color: var(--blue-100); }
        .step .ico { display: grid; place-items: center; width: 56px; height: 56px; border-radius: 16px; background: var(--blue); color: #fff; margin-bottom: 22px; box-shadow: 0 10px 24px rgb(11 61 255 / .3); }
        .step .ico .i { width: 26px; height: 26px; }
        .step h3 { font-size: 20px; margin-bottom: 8px; }
        .step p { color: var(--ink-2); font-size: 16px; }

        /* Appareils */
        .dark { background: var(--ink); color: #fff; }
        .devices-wrap { display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr); gap: clamp(32px, 5vw, 72px); align-items: center; }
        .dark h2 { font-size: clamp(28px, 3.6vw, 42px); }
        .dark .lead { margin-top: 14px; color: #c3cbd8; font-size: 18px; }
        .advice { margin-top: 28px; padding: 22px 24px; border-radius: 16px; background: rgb(11 61 255 / .16); border: 1px solid rgb(120 150 255 / .3); }
        .advice strong { display: block; color: #9db3ff; font-size: 18px; margin-bottom: 6px; }
        .advice p { color: #d5dbe6; }
        .devices { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        .device { display: flex; flex-direction: column; align-items: center; gap: 14px; padding: 30px 12px; border-radius: 18px; background: rgb(255 255 255 / .05); border: 1px solid rgb(255 255 255 / .1); font-weight: 600; font-size: 17px; }
        .device .i { width: 40px; height: 40px; color: #9db3ff; stroke-width: 1.5; }

        /* Offres */
        .plans { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; max-width: 920px; margin-inline: auto; align-items: stretch; }
        .plan { position: relative; display: flex; flex-direction: column; padding: clamp(28px, 3.4vw, 40px); border-radius: 24px; background: #fff; border: 1px solid var(--line); box-shadow: var(--shadow); }
        .plan h3 { font-size: 30px; }
        .plan .for { margin-top: 6px; color: var(--muted); font-size: 16px; }
        .plan ul { margin-block: 26px; display: grid; gap: 14px; }
        .plan li { display: flex; align-items: center; gap: 12px; font-size: 17px; }
        .plan li .i { width: 20px; height: 20px; color: var(--wa); }
        .price { margin-top: auto; padding-top: 22px; border-top: 1px solid var(--line); }
        .price .from { font-size: 14px; color: var(--muted); }
        .price .amount { font-size: 44px; font-weight: 700; line-height: 1.2; }
        .price .amount small { font-size: 18px; font-weight: 500; }
        .price .sub { margin-top: 4px; color: var(--muted); font-size: 15px; }
        .plan .btn { margin-top: 24px; width: 100%; }
        .plan.featured { background: var(--blue); color: #fff; border-color: var(--blue); box-shadow: 0 30px 70px -24px rgb(11 61 255 / .6); }
        .plan.featured .for, .plan.featured .price .from, .plan.featured .price .sub { color: #c9d5ff; }
        .plan.featured li .i { color: #fff; }
        .plan.featured .price { border-color: rgb(255 255 255 / .2); }
        .badge { position: absolute; top: -14px; inset-inline-start: 28px; padding: 4px 14px; border-radius: 999px; background: var(--ink); color: #fff; font-size: 14px; font-weight: 600; }
        .equip { margin-top: clamp(48px, 6vw, 72px); padding: clamp(26px, 4vw, 44px); border-radius: 24px; background: var(--soft); border: 1px solid var(--line); }
        .equip-head { display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 16px 32px; margin-bottom: 28px; }
        .equip-head h3 { font-size: clamp(22px, 2.6vw, 28px); }
        .equip-head p { margin-top: 8px; color: var(--ink-2); max-width: 42em; }
        .budgets { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        .budget { padding: 22px 24px; border-radius: 16px; background: #fff; border: 1px solid var(--line); }
        .budget h4 { font-size: 18px; margin-bottom: 6px; }
        .budget p { color: var(--ink-2); font-size: 16px; }

        /* FAQ */
        .faq { max-width: 820px; margin-inline: auto; display: grid; gap: 12px; }
        .faq details { border-radius: 16px; background: #fff; border: 1px solid var(--line); transition: border-color .2s, box-shadow .2s; }
        .faq details[open] { border-color: var(--blue-100); box-shadow: var(--shadow); }
        .faq summary { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 20px 24px; min-height: 64px; font-weight: 600; font-size: 18px; cursor: pointer; list-style: none; }
        .faq summary::-webkit-details-marker { display: none; }
        .faq summary .i { color: var(--blue); transition: transform .2s; }
        .faq details[open] summary .i { transform: rotate(180deg); }
        .faq details p { padding: 0 24px 22px; color: var(--ink-2); }

        /* Appel final */
        .final { background: var(--blue); color: #fff; position: relative; overflow: hidden; }
        .final::after { content: ""; position: absolute; inset: auto auto -50% -10%; width: 60vw; height: 60vw; background: radial-gradient(closest-side, rgb(255 255 255 / .14), transparent); pointer-events: none; }
        .final .wrap { position: relative; z-index: 1; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 28px; padding-block: clamp(52px, 7vw, 84px); }
        .final h2 { font-size: clamp(28px, 3.6vw, 40px); }
        .final p { margin-top: 10px; color: #d6dfff; font-size: 18px; }
        .final .actions { display: flex; flex-wrap: wrap; gap: 12px; }

        /* Pied de page */
        footer { background: #07101e; color: #c3cbd8; }
        .foot { display: grid; grid-template-columns: minmax(0, 1.4fr) repeat(2, minmax(0, 1fr)); gap: 40px; padding-block: 64px 40px; }
        .foot img { width: 128px; margin-bottom: 18px; }
        .foot h4 { color: #fff; font-size: 16px; margin-bottom: 16px; }
        .foot li + li { margin-top: 2px; }
        .foot ul a { display: inline-flex; align-items: center; min-height: 40px; }
        .foot a:hover { color: #fff; }
        .contact a { display: inline-flex; align-items: center; gap: 10px; }
        .contact .i { width: 18px; height: 18px; color: #7d96ff; }
        .socials { display: flex; gap: 10px; margin-top: 22px; }
        .socials a { display: grid; place-items: center; width: 44px; height: 44px; border-radius: 12px; background: rgb(255 255 255 / .06); color: #fff; transition: background .2s; }
        .socials a:hover { background: var(--blue); }
        .socials .i { width: 20px; height: 20px; }
        .copy { border-top: 1px solid rgb(255 255 255 / .08); padding-block: 22px; font-size: 14px; color: #7f8aa0; text-align: center; }

        /* Bouton WhatsApp flottant */
        .float-wa { position: fixed; z-index: 50; inset-inline-start: auto; inset-inline-end: 20px; bottom: 20px; display: inline-flex; align-items: center; gap: 10px; padding: 14px 20px; border-radius: 999px; background: var(--wa); color: #fff; font-weight: 600; box-shadow: 0 12px 30px rgb(31 168 85 / .4); transition: transform .2s; }
        .float-wa:hover { transform: translateY(-2px); }
        .float-wa .i { width: 22px; height: 22px; }

        /* Responsive */
        @media (max-width: 1080px) {
            .problems { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 960px) {
            .nav { display: none; }
            .menu { display: block; }
            .hero .wrap { grid-template-columns: minmax(0, 1fr); }
            .shot { max-width: 680px; }
            .devices-wrap, .foot { grid-template-columns: minmax(0, 1fr); }
            .features, .steps, .budgets { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 680px) {
            body { font-size: 16px; }
            .top .wrap { height: 64px; }
            .logo img { width: 108px; }
            .top .wrap { gap: 12px; }
            .top-cta { gap: 8px; }
            .login-link { display: none; }
            .top-cta .btn { padding: 8px 12px; }
            .problems, .compare, .features, .steps, .plans, .budgets { grid-template-columns: minmax(0, 1fr); }
            .hero .actions .btn { flex: 1 1 100%; }
            .shot .chip { position: static; margin-top: 14px; max-width: none; box-shadow: var(--shadow); }
            .plan { margin-top: 6px; }
            .float-wa { padding: 14px; } .float-wa span { display: none; }
            .final .actions, .final .actions .btn { width: 100%; }
            .copy { padding-bottom: 96px; }
        }
        @media (max-width: 350px) {
            .top-cta .btn { display: none; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; scroll-behavior: auto !important; }
        }
    </style>
</head>
<body>

<header class="top">
    <div class="wrap">
        <a href="{{ url('/') }}" class="logo" aria-label="Nadif — الصفحة الرئيسية">
            <img src="{{ asset('images/nadif-logo.png') }}" alt="Nadif" width="480" height="110">
        </a>
        <nav class="nav" aria-label="القائمة الرئيسية">
            <a href="#features">المميزات</a>
            <a href="#how">كيفاش كيخدم</a>
            <a href="#pricing">الأثمنة</a>
            <a href="#faq">أسئلة متكررة</a>
        </nav>
        <div class="top-cta">
            <a href="{{ route('laundry.login') }}" class="login-link" aria-label="الدخول إلى لوحة التحكم">{!! $icon('login') !!}<span>الدخول</span></a>
            <a href="{{ $waDemo }}" target="_blank" rel="noopener" class="btn btn-primary">أطلب عرض النظام</a>
            <details class="menu">
                <summary aria-label="القائمة">{!! $icon('menu', 'i i-open') !!}{!! $icon('x', 'i i-close') !!}</summary>
                <nav class="menu-panel" aria-label="القائمة">
                    <a href="#features">المميزات</a>
                    <a href="#how">كيفاش كيخدم</a>
                    <a href="#pricing">الأثمنة</a>
                    <a href="#faq">أسئلة متكررة</a>
                    <a href="{{ route('laundry.login') }}" class="login">{!! $icon('login') !!}الدخول إلى لوحة التحكم</a>
                </nav>
            </details>
        </div>
    </div>
</header>

<main>
    {{-- Hero --}}
    <section class="hero">
        <div class="wrap">
            <div>
                <span class="pill"><span class="dot"></span>مشروع مصبنة مربح فقط إلى عرفتي كفاش تسيير</span>
                <h1>سيّر مصبنة ديالك<br><span>بـ 0 أخطاء.</span></h1>
                <p class="lead">Nadif هو نظام رقمي ذكي لي كايتكلف بالتنظيم ديال الخدمة ديالك، وتقدر تتبع كلشي عن بعد عبر الإنترنت وفي أي وقت — من تليفون أو حاسوب.</p>
                <div class="actions">
                    <a href="{{ $waDemo }}" target="_blank" rel="noopener" class="btn btn-primary">{!! $icon('chat') !!}أطلب عرض النظام</a>
                    <a href="{{ route('laundry.login') }}" class="btn btn-ghost">الدخول إلى لوحة التحكم{!! $icon('arrow') !!}</a>
                </div>
                <ul class="trust">
                    <li>{!! $icon('devices') !!}تليفون، تابلت أو حاسوب</li>
                    <li>{!! $icon('wifi') !!}حتى 3G أو 4G كافية</li>
                    <li>{!! $icon('cloud') !!}معلوماتك محفوظة فالسحاب</li>
                </ul>
            </div>
            <div class="shot">
                <picture>
                    <source type="image/webp" srcset="{{ asset('images/nadif-hero-900.webp') }} 900w, {{ asset('images/nadif-hero-1600.webp') }} 1600w" sizes="(max-width: 960px) 100vw, 50vw">
                    <img src="{{ asset('images/nadif-hero-1600.jpg') }}" srcset="{{ asset('images/nadif-hero-900.jpg') }} 900w, {{ asset('images/nadif-hero-1600.jpg') }} 1600w" sizes="(max-width: 960px) 100vw, 50vw" width="1600" height="903" alt="لوحة تحكم Nadif على تابليت فوق كونتوار مصبنة" fetchpriority="high">
                </picture>
                <div class="chip"><b>{!! $icon('check') !!}</b>الكليان كايتبع الطلب من تيليفونو</div>
            </div>
        </div>
    </section>

    {{-- Problèmes --}}
    <section class="band">
        <div class="wrap">
            <div class="head">
                <h2><span class="nowrap">المشكل ماشي فالخدمة ديالك…</span> <span class="accent-red nowrap">المشكل فالتنظيم.</span></h2>
            </div>
            <div class="grid problems">
                @foreach ($problems as $item)
                    <article class="problem">
                        <span class="ico">{!! $icon('x') !!}</span>
                        <h3>{{ $item['p'] }}</h3>
                        <div>
                            <span class="label">السبب</span>
                            <p>{{ $item['c'] }}</p>
                        </div>
                        <div class="fix">
                            <span class="label">الحل</span>
                            <span class="tag">{!! $icon('check') !!}{{ $item['s'] }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Avant / après --}}
    <section class="band soft">
        <div class="wrap">
            <div class="head"><h2>الحل هو Nadif</h2></div>
            <div class="grid compare">
                <div class="side bad">
                    <h3><b>{!! $icon('x') !!}</b>قبل Nadif</h3>
                    <ul>
                        @foreach ($before as $line)
                            <li>{!! $icon('x') !!}<span>{{ $line }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="side good">
                    <h3><b>{!! $icon('check') !!}</b>مع Nadif</h3>
                    <ul>
                        @foreach ($after as $line)
                            <li>{!! $icon('check') !!}<span>{{ $line }}</span></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Fonctionnalités --}}
    <section class="band" id="features">
        <div class="wrap">
            <div class="head">
                <h2>شنو هو Nadif؟</h2>
                <p>Nadif هو نظام رقمي مخصص للمصابن، كيساعدك تنظم وتتابع الخدمة اليومية ديالك من استقبال الطلب حتى تسليمه للزبون.</p>
            </div>
            <div class="grid features">
                @foreach ($features as $f)
                    <article class="feature">
                        <span class="ico">{!! $icon($f['i']) !!}</span>
                        <h3>{{ $f['t'] }}</h3>
                        <p>{{ $f['d'] }}</p>
                    </article>
                @endforeach
                <article class="feature cta">
                    <div>
                        <h3>بغيتي تشوف Nadif خدام؟</h3>
                        <p>تواصل معانا فالواتساب ونوريوك النظام.</p>
                    </div>
                    <a href="{{ $waDemo }}" target="_blank" rel="noopener" class="btn btn-primary">{!! $icon('chat') !!}أطلب عرض النظام</a>
                </article>
            </div>
        </div>
    </section>

    {{-- Étapes --}}
    <section class="band soft" id="how">
        <div class="wrap">
            <div class="head">
                <h2>كيفاش كيخدم Nadif؟</h2>
                <p>طريقة بسيطة وعملية باش تسير خدمتك اليومية.</p>
            </div>
            <div class="grid steps">
                @foreach ($steps as $s)
                    <article class="step">
                        <span class="num" aria-hidden="true">{{ $loop->iteration }}</span>
                        <span class="ico">{!! $icon($s['i']) !!}</span>
                        <h3>{{ $s['t'] }}</h3>
                        <p>{{ $s['d'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Appareils --}}
    <section class="band dark">
        <div class="wrap devices-wrap">
            <div>
                <h2>ما محتاجش تبدل الأجهزة ديالك.</h2>
                <p class="lead">Nadif خدام عبر الإنترنت، وتقدر تستعملو من الجهاز المناسب ليك.</p>
                <div class="advice">
                    <strong>عندك جهاز مناسب؟ بدا به مباشرة.</strong>
                    <p>ماعرفتيش أشمن جهاز مناسب لك؟ فريق Nadif يقدرو يوصيوك بالأجهزة المناسبة حسب طريقة خدمتك والميزانية ديالك.</p>
                </div>
            </div>
            <div class="grid devices">
                @foreach ($devices as $d)
                    <div class="device">{!! $icon($d['i']) !!}{{ $d['t'] }}</div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Offres --}}
    <section class="band" id="pricing">
        <div class="wrap">
            <div class="head">
                <h2>اختار الباقة لي مناسبة ليك</h2>
            </div>
            <div class="grid plans">
                <article class="plan">
                    <h3>Nadif</h3>
                    <p class="for">عندك الأجهزة؟ بدا مباشرة.</p>
                    <ul>
                        <li>{!! $icon('check') !!}نظام رقمي كامل</li>
                        <li>{!! $icon('check') !!}الإستعمال عبر الإنترنت</li>
                        <li>{!! $icon('check') !!}التحديثات الدورية</li>
                        <li>{!! $icon('check') !!}المواكبة حسب الباقة</li>
                    </ul>
                    <div class="price">
                        <div class="amount">500 <small>درهم</small></div>
                        <p class="sub">+ إشتراك شهري أو سنوي (50 درهم / 500 درهم)</p>
                    </div>
                    <a href="{{ $waBasic }}" target="_blank" rel="noopener" class="btn btn-ghost">أريد Nadif فقط</a>
                </article>
                <article class="plan featured">
                    <span class="badge">مع التجهيز</span>
                    <h3>Nadif+</h3>
                    <p class="for">النظام والأجهزة والمواكبة.</p>
                    <ul>
                        <li>{!! $icon('check') !!}Nadif</li>
                        <li>{!! $icon('check') !!}إعداد وتجهيز</li>
                        <li>{!! $icon('check') !!}مواكبة مباشرة</li>
                        <li>{!! $icon('check') !!}تعليم الموظفين</li>
                    </ul>
                    <div class="price">
                        <span class="from">إبتداءً من</span>
                        <div class="amount">5000 <small>درهم</small></div>
                        <p class="sub">+ إشتراك شهري أو سنوي (50 درهم / 500 درهم)</p>
                    </div>
                    <a href="{{ $waPlus }}" target="_blank" rel="noopener" class="btn btn-white">أريد Nadif + التجهيز</a>
                </article>
            </div>

            <div class="equip">
                <div class="equip-head">
                    <div>
                        <h3>ما عندكش الأجهزة؟ ماشي مشكل.</h3>
                        <p>عطينا الميزانية ديالك وطريقة الخدمة، ونوصيوك بالتجهيز المناسب بدون ما تشري حاجة ما محتاجهاش.</p>
                    </div>
                </div>
                <div class="grid budgets">
                    @foreach ($budgets as $b)
                        <div class="budget">
                            <h4>{{ $b['t'] }}</h4>
                            <p>{{ $b['d'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="band soft" id="faq">
        <div class="wrap">
            <div class="head"><h2>أسئلة متكررة</h2></div>
            <div class="faq">
                @foreach ($faq as $item)
                    <details @if ($loop->first) open @endif>
                        <summary>{{ $item['q'] }}{!! $icon('chevron') !!}</summary>
                        <p>{{ $item['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Appel final --}}
    <section class="final">
        <div class="wrap">
            <div>
                <h2>جاهز تنظم المصبنة ديالك؟</h2>
                <p>تواصل مع فريق Nadif عبر الواتساب أو بالهاتف.</p>
            </div>
            <div class="actions">
                <a href="{{ $waDemo }}" target="_blank" rel="noopener" class="btn btn-white">{!! $icon('chat') !!}أطلب عرض النظام</a>
                <a href="tel:+212633220047" class="btn btn-outline-white" dir="ltr">{!! $icon('phone') !!}+212 633 220 047</a>
            </div>
        </div>
    </section>
</main>

<footer id="contact">
    <div class="wrap foot">
        <div>
            <img src="{{ asset('images/nadif-logo-white.png') }}" alt="Nadif" width="480" height="110" loading="lazy">
            <p>مطوَّر تحت إشراف حرفيين قبل التقنيين</p>
            <div class="socials">
                <a href="https://www.facebook.com/e.nadif" target="_blank" rel="noopener noreferrer" aria-label="Facebook">{!! $icon('facebook') !!}</a>
                <a href="https://www.instagram.com/nadif_express?stkn=MXg0aHI4ZWxkbDZz" target="_blank" rel="noopener noreferrer" aria-label="Instagram">{!! $icon('instagram') !!}</a>
                <a href="{{ $wa }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">{!! $icon('chat') !!}</a>
            </div>
        </div>
        <div>
            <h4>روابط</h4>
            <ul>
                <li><a href="#features">المميزات</a></li>
                <li><a href="#how">كيفاش كيخدم</a></li>
                <li><a href="#pricing">الأثمنة</a></li>
                <li><a href="{{ route('laundry.login') }}">الدخول إلى لوحة التحكم</a></li>
            </ul>
        </div>
        <div>
            <h4>تواصل معنا</h4>
            <ul class="contact">
                <li><a href="tel:+212633220047">{!! $icon('phone') !!}<span dir="ltr">+212633220047</span></a></li>
                <li><a href="mailto:e.nadif.contact@gmail.com">{!! $icon('mail') !!}<span>e.nadif.contact@gmail.com</span></a></li>
                <li><a href="{{ $wa }}" target="_blank" rel="noopener">{!! $icon('chat') !!}<span>واتساب</span></a></li>
            </ul>
        </div>
    </div>
    <div class="wrap copy">© {{ date('Y') }} Nadifexpress — جميع الحقوق محفوظة.</div>
</footer>

<script>
    (function () {
        var menu = document.querySelector('.menu');
        if (!menu) return;
        menu.addEventListener('click', function (e) { if (e.target.closest('.menu-panel a')) menu.open = false; });
        document.addEventListener('click', function (e) { if (menu.open && !menu.contains(e.target)) menu.open = false; });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') menu.open = false; });
    })();
</script>

<a href="{{ $wa }}" target="_blank" rel="noopener noreferrer" class="float-wa" aria-label="تواصل معنا عبر الواتساب">{!! $icon('chat') !!}<span>تواصل معنا</span></a>

</body>
</html>
