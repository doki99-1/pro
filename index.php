<?php
// آموزش ساده PHP - تمام کدها در همین فایل قرار دارند.
//فقط نیاز هست همین فایل رو اجرا کنید 
$lessons = [
    'start' => [
        'title' => 'شروع آموزش PHP',
        'desc' => 'در این جزوه ابتدا محیط اجرای PHP با XAMPP معرفی می‌شود و سپس با ساختار و دستورهای پایه PHP آشنا می‌شویم.',
        'points' => [
            'PHP یک زبان برنامه‌نویسی سمت سرور است؛ یعنی کدهای PHP روی سرور اجرا می‌شوند و نتیجه برای مرورگر فرستاده می‌شود.',
            'برای تمرین روی ویندوز می‌توان از XAMPP استفاده کرد. طبق جزوه، هنگام نصب اجزای لازم مانند Apache و MySQL و PHP انتخاب می‌شوند.',
            'پس از نصب، Apache را از کنترل پنل XAMPP اجرا کنید. فایل‌های پروژه را در پوشه htdocs قرار دهید.',
            'برای اجرای فایل، آدرس آن را در مرورگر وارد کنید؛ برای مثال http://localhost/myproject/index.php'
        ],
        'code' => <<<'CODE'
<?php\necho \"سلام دنیا!\";\n?>
CODE,
        'output' => 'سلام دنیا!'
    ],
    'syntax' => [
        'title' => 'ساختار و دستورهای PHP',
        'desc' => 'کد PHP معمولاً بین تگ بازکننده <?php و تگ بسته‌شونده ?> نوشته می‌شود. دستورها معمولاً با نقطه‌ویرگول پایان می‌یابند.',
        'points' => [
            'برای نوشتن کد PHP از تگ <?php استفاده می‌کنیم.',
            'هر دستور مستقل را با ; تمام می‌کنیم.',
            'PHP به بزرگی و کوچکی حروف در نام متغیرها حساس است؛ بنابراین $name و $Name دو متغیر متفاوت‌اند.',
            'می‌توان کد PHP را درون یک صفحه HTML قرار داد.'
        ],
        'code' => <<<'CODE'
<!DOCTYPE html>\n<html>\n<body>\n<?php\necho \"Hello World!\";\n?>\n</body>\n</html>
CODE,
        'output' => 'Hello World!'
    ],
    'comments' => [
        'title' => 'توضیحات یا Comment',
        'desc' => 'کامنت‌ها برای توضیح کد نوشته می‌شوند و هنگام اجرای برنامه نادیده گرفته می‌شوند.',
        'points' => [
            '// برای نوشتن توضیح یک‌خطی استفاده می‌شود.',
            '# نیز می‌تواند برای توضیح یک‌خطی استفاده شود.',
            'برای توضیح چندخطی از /* و */ استفاده می‌کنیم.',
            'کامنت باعث می‌شود خواندن و نگهداری برنامه آسان‌تر شود.'
        ],
        'code' => <<<'CODE'
<?php\n// این یک توضیح یک خطی است\n# این هم یک توضیح یک خطی است\n/* این توضیح\n   چند خط دارد */\necho \"PHP\";\n?>
CODE,
        'output' => 'PHP'
    ],
    'variables' => [
        'title' => 'متغیرها',
        'desc' => 'متغیر برای نگهداری اطلاعات استفاده می‌شود. در PHP نام متغیر با علامت $ شروع می‌شود.',
        'points' => [
            'نام متغیر باید با $ آغاز شود؛ مانند $name.',
            'نام متغیر با حرف یا زیرخط شروع می‌شود و نمی‌تواند با عدد شروع شود.',
            'برای مقداردهی از علامت = استفاده می‌کنیم.',
            'مقدار متغیر می‌تواند تغییر کند و با echo چاپ شود.'
        ],
        'code' => <<<'CODE'
<?php\n$name = \"Ali\";\n$age = 21;\necho $name;\necho \"<br>\";\necho $age;\n?>
CODE,
        'output' => "Ali\n21"
    ],
    'echo' => [
        'title' => 'دستورهای echo و print',
        'desc' => 'در PHP برای نمایش اطلاعات از دو دستور پرکاربرد echo و print استفاده می‌شود. طبق نکته جزوه، هر دو را می‌توان با پرانتز یا بدون پرانتز نوشت.',
        'points' => [
            'echo برای نمایش یک یا چند رشته به کار می‌رود.',
            'print نیز برای نمایش خروجی استفاده می‌شود.',
            'برای رفتن به خط بعد در خروجی HTML می‌توان از <br> استفاده کرد.',
            'رشته‌ها را می‌توان با ویرگول در echo کنار هم قرار داد.'
        ],
        'code' => <<<'CODE'
<?php\necho \"PHP is Fun!<br>\";\nprint \"Hello world!<br>\";\necho \"Learn \", \"PHP\";\n?>
CODE,
        'output' => "PHP is Fun!\nHello world!\nLearn PHP"
    ],
    'datatypes' => [
        'title' => 'انواع داده‌ها',
        'desc' => 'متغیرها می‌توانند مقادیر با نوع‌های مختلف نگهداری کنند. نوع داده مشخص می‌کند با چه نوع مقداری سروکار داریم.',
        'points' => [
            'String: داده متنی مانند \"Hello\".',
            'Integer: عدد صحیح مانند 25.',
            'Float: عدد اعشاری مانند 12.5.',
            'Boolean: یکی از دو مقدار true یا false.',
            'Array: مجموعه‌ای از چند مقدار.',
            'NULL: متغیری که مقدار ندارد؛ طبق جزوه NULL تنها یک مقدار ویژه است و متغیر بدون مقدار به‌طور خودکار NULL می‌شود.'
        ],
        'code' => <<<'CODE'
<?php\n$name = \"Sara\";\n$age = 20;\n$price = 12.5;\n$isStudent = true;\n$value = null;\nvar_dump($name, $age, $price, $isStudent, $value);\n?>
CODE,
        'output' => 'var_dump نوع و مقدار هر متغیر را نمایش می‌دهد.'
    ],
    'strings' => [
        'title' => 'رشته‌ها و ادغام رشته‌ها',
        'desc' => 'رشته یا String مجموعه‌ای از کاراکترهاست و معمولاً داخل کوتیشن تکی یا دوتایی قرار می‌گیرد.',
        'points' => [
            'برای تعریف رشته می‌توان از کوتیشن تکی یا دوتایی استفاده کرد.',
            'برای چسباندن رشته‌ها در PHP از عملگر نقطه (.) استفاده می‌شود.',
            'می‌توان متن و مقدار یک متغیر را با هم ترکیب کرد.',
            'برای نمایش فاصله یا خط جدید در خروجی HTML می‌توان از متن مناسب یا تگ <br> استفاده کرد.'
        ],
        'code' => <<<'CODE'
<?php\n$first = \"Hello\";\n$second = \"PHP\";\n$result = $first . \" \" . $second;\necho $result;\n?>
CODE,
        'output' => 'Hello PHP'
    ],
    'numbers' => [
        'title' => 'اعداد و عملیات ریاضی',
        'desc' => 'PHP از اعداد صحیح و اعشاری پشتیبانی می‌کند و می‌توان عملیات ریاضی را روی آن‌ها انجام داد.',
        'points' => [
            'جمع با + انجام می‌شود.',
            'تفریق با - انجام می‌شود.',
            'ضرب با * و تقسیم با / انجام می‌شود.',
            'باقی‌مانده تقسیم با % به دست می‌آید.',
            'تقسیم بر صفر می‌تواند خطا یا هشدار ایجاد کند؛ بنابراین مقدار مقسوم‌علیه را بررسی کنید.'
        ],
        'code' => <<<'CODE'
<?php\n$a = 10;\n$b = 3;\necho $a + $b . \"<br>\";\necho $a - $b . \"<br>\";\necho $a * $b . \"<br>\";\necho $a / $b . \"<br>\";\necho $a % $b;\n?>
CODE,
        'output' => "13\n7\n30\n3.333...\n1"
    ],
    'constants' => [
        'title' => 'ثابت‌ها',
        'desc' => 'ثابت برای نگهداری مقداری استفاده می‌شود که قرار نیست در ادامه برنامه تغییر کند.',
        'points' => [
            'ثابت پس از تعریف، مقدار ثابتی دارد.',
            'برای تعریف ثابت می‌توان از تابع define استفاده کرد.',
            'هنگام استفاده از ثابت، علامت $ نوشته نمی‌شود.'
        ],
        'code' => <<<'CODE'
<?php\ndefine(\"SITE_NAME\", \"My Website\");\necho SITE_NAME;\n?>
CODE,
        'output' => 'My Website'
    ],
    'operators' => [
        'title' => 'عملگرها',
        'desc' => 'عملگرها روی مقادیر و متغیرها عملیات انجام می‌دهند.',
        'points' => [
            'عملگرهای ریاضی: +، -، *، / و %.',
            'عملگر انتساب = برای قرار دادن مقدار در متغیر استفاده می‌شود.',
            'عملگرهای مقایسه‌ای مانند ==، ===، !=، > و < دو مقدار را مقایسه می‌کنند.',
            'عملگرهای منطقی مانند && و || برای ترکیب شرط‌ها به کار می‌روند.',
            'عملگر نقطه (.) برای ادغام رشته‌ها استفاده می‌شود.'
        ],
        'code' => <<<'CODE'
<?php\n$x = 5;\n$y = 4;\necho $x + $y . \"<br>\";\nvar_dump($x > $y);\n?>
CODE,
        'output' => "9\nbool(true)"
    ],
    'conditions' => [
        'title' => 'شرط‌ها',
        'desc' => 'با شرط‌ها می‌توان تعیین کرد که کدام قسمت برنامه، با توجه به درست یا نادرست بودن یک عبارت، اجرا شود.',
        'points' => [
            'if زمانی اجرا می‌شود که شرط درست باشد.',
            'else برای حالتی است که شرط if برقرار نباشد.',
            'elseif برای بررسی شرط دیگری در ادامه استفاده می‌شود.',
            'برای انتخاب میان چند حالت مشخص می‌توان از switch استفاده کرد.'
        ],
        'code' => <<<'CODE'
<?php\n$score = 17;\nif ($score >= 10) {\n    echo \"قبول\";\n} else {\n    echo \"مردود\";\n}\n?>
CODE,
        'output' => 'قبول'
    ],
    'loops' => [
        'title' => 'حلقه‌ها',
        'desc' => 'حلقه‌ها برای تکرار اجرای یک دستور یا مجموعه‌ای از دستورها استفاده می‌شوند.',
        'points' => [
            'while تا زمانی که شرط درست باشد تکرار می‌شود.',
            'do...while ابتدا دستورات را یک بار اجرا می‌کند و سپس شرط را بررسی می‌کند.',
            'for برای تکرارهایی که تعداد یا شمارنده مشخص دارند مناسب است.',
            'foreach برای پیمایش اعضای آرایه کاربرد دارد.'
        ],
        'code' => <<<'CODE'
<?php\nfor ($i = 1; $i <= 5; $i++) {\n    echo $i . \" \";\n}\n?>
CODE,
        'output' => '1 2 3 4 5'
    ],
    'functions' => [
        'title' => 'توابع',
        'desc' => 'تابع مجموعه‌ای از دستورهاست که می‌توان آن را با فراخوانی نامش دوباره اجرا کرد.',
        'points' => [
            'تابع با کلمه function تعریف می‌شود.',
            'تابع می‌تواند ورودی یا پارامتر دریافت کند.',
            'با return می‌توان نتیجه را از تابع برگرداند.',
            'پس از تعریف تابع، با نوشتن نام آن و پرانتز تابع را فراخوانی می‌کنیم.'
        ],
        'code' => <<<'CODE'
<?php\nfunction greeting($name) {\n    return \"سلام \" . $name;\n}\necho greeting(\"علی\");\n?>
CODE,
        'output' => 'سلام علی'
    ],
    'arrays' => [
        'title' => 'آرایه‌ها',
        'desc' => 'آرایه برای نگهداری چند مقدار در یک متغیر استفاده می‌شود. در تمرین پایانی جزوه نیز ساخت آرایه پنج‌عضوی، چاپ اعضای اندیس صفر و سه و چاپ همه مقادیر مطرح شده است.',
        'points' => [
            'آرایه با تابع array یا با کروشه [] ساخته می‌شود.',
            'در آرایه اندیسی، شماره‌گذاری معمولاً از صفر آغاز می‌شود.',
            'برای دسترسی به عضو مشخص، نام آرایه و اندیس آن را می‌نویسیم.',
            'برای نمایش نوع و مقدار اعضا می‌توان از var_dump استفاده کرد.',
            'برای پیمایش همه اعضا می‌توان از حلقه foreach استفاده کرد.'
        ],
        'code' => <<<'CODE'
<?php\n$flowers = [\"رز\", \"لاله\", \"یاس\", \"نرگس\", \"مریم\"];\necho $flowers[0] . \"<br>\";\necho $flowers[3] . \"<br>\";\nforeach ($flowers as $flower) {\n    echo $flower . \" \";\n}\n?>
CODE,
        'output' => "رز\nنرگس\nرز لاله یاس نرگس مریم"
    ],
    'errors' => [
        'title' => 'خطاها و هشدارها',
        'desc' => 'هنگام اجرای برنامه ممکن است خطا یا هشدار رخ دهد. در صفحات تمرینی جزوه از دانشجو خواسته شده خروجی کدها و وجود Warning را تشخیص دهد.',
        'points' => [
            'خطای نحوی (Parse Error) معمولاً به دلیل رعایت نکردن قواعد نوشتن کد رخ می‌دهد.',
            'خطای زمان اجرا یا خطاهای اجرایی هنگام اجرای برنامه نمایان می‌شوند.',
            'Warning هشدار است و ممکن است اجرای برنامه با وجود آن ادامه پیدا کند.',
            'مقداردهی اولیه‌نشده و تقسیم بر صفر از نمونه موضوعات تمرینی جزوه هستند.',
            'برای رفع خطا، متن پیام، شماره خط و متغیر یا دستور مشکل‌دار را بررسی کنید.'
        ],
        'code' => <<<'CODE'
<?php\n$number = 10;\n$divisor = 2;\nif ($divisor != 0) {\n    echo $number / $divisor;\n} else {\n    echo \"تقسیم بر صفر مجاز نیست\";\n}\n?>
CODE,
        'output' => '5'
    ],
    'practice' => [
        'title' => 'تمرین‌های پایانی جزوه',
        'desc' => 'در انتهای جزوه تمرین‌هایی برای مرور ثابت‌ها، آرایه‌ها، var_dump و تشخیص خطاها آمده است.',
        'points' => [
            'یک متغیر ثابت مثال بزنید و سپس آن را چاپ کنید.',
            'یک آرایه مثال بزنید و با استفاده از var_dump آن را چاپ کنید.',
            'انواع خطاها را نام ببرید و برای هر یک مثال بزنید.',
            'آرایه‌ای شامل نام پنج گل ایجاد کنید.',
            'اعضای آرایه با اندیس صفر و سه را چاپ کنید.',
            'تمام مقادیر آرایه را چاپ کنید.'
        ],
        'code' => <<<'CODE'
<?php\n$flowers = [\"رز\", \"لاله\", \"یاس\", \"نرگس\", \"مریم\"];\necho $flowers[0] . \"<br>\";\necho $flowers[3] . \"<br>\";\nvar_dump($flowers);\n?>
CODE,
        'output' => "رز\nنرگس\nنمایش اطلاعات آرایه با var_dump"
    ]
];

$current = isset($_GET['lesson'], $lessons[$_GET['lesson']]) ? $_GET['lesson'] : 'start';
$keys = array_keys($lessons);
$index = array_search($current, $keys, true);
$previous = $index > 0 ? $keys[$index - 1] : null;
$next = $index < count($keys) - 1 ? $keys[$index + 1] : null;
$lesson = $lessons[$current];
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>آموزش مقدماتی PHP</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f4f6fa;color:#202938;font-family:Tahoma,Arial,sans-serif;line-height:2}
header{background:#172554;color:#fff;padding:18px 26px;display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap}
header h1{font-size:21px;margin:0}header span{font-size:13px;color:#cbd5e1}
.layout{display:flex;max-width:1250px;margin:24px auto;gap:22px;padding:0 16px}
aside{width:260px;flex-shrink:0;background:#fff;border-radius:14px;padding:15px;height:fit-content;box-shadow:0 5px 22px #0f172a0d;position:sticky;top:15px}
.menu-title{font-weight:bold;padding:5px 10px 12px;color:#64748b;font-size:13px}
nav a{display:block;text-decoration:none;color:#334155;padding:9px 11px;border-radius:9px;font-size:14px;margin:3px 0;transition:.2s}
nav a:hover,nav a.active{background:#e0f2fe;color:#0369a1;font-weight:bold}
main{flex:1;min-width:0;background:#fff;border-radius:14px;padding:30px;box-shadow:0 5px 22px #0f172a0d}
.eyebrow{color:#0284c7;font-size:13px;font-weight:bold}.lesson-title{font-size:27px;margin:5px 0 12px}
.desc{background:#f8fafc;border-right:4px solid #0ea5e9;padding:14px 17px;border-radius:8px;margin:18px 0 25px}
h3{font-size:18px;margin:25px 0 10px}
.points{padding-right:22px}.points li{padding:3px 0}
pre{direction:ltr;text-align:left;background:#0f172a;color:#e2e8f0;padding:19px;border-radius:10px;overflow:auto;font:14px/1.8 Consolas,monospace;white-space:pre}
.output{background:#f0fdf4;border:1px solid #bbf7d0;padding:12px 16px;border-radius:9px;white-space:pre-wrap}
.actions{display:flex;justify-content:space-between;gap:12px;margin-top:30px}
.btn{display:inline-block;text-decoration:none;padding:9px 17px;border-radius:8px;background:#0369a1;color:#fff}
.btn.secondary{background:#e2e8f0;color:#334155}.muted{color:#94a3b8}
footer{text-align:center;color:#94a3b8;font-size:12px;padding:10px 20px 25px}
@media(max-width:760px){.layout{display:block;margin:12px auto}aside{width:100%;position:static;margin-bottom:15px}nav{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:3px}main{padding:20px}.lesson-title{font-size:23px}}
</style>
</head>
<body>
<header>
  <h1>آموزش مقدماتی برنامه‌نویسی PHP</h1>
  <span>جزوه آموزشی وب | آموزش قدم‌به‌قدم</span>
</header>
<div class="layout">
<aside>
  <div class="menu-title">فهرست آموزش‌ها</div>
  <nav>
  <?php foreach ($lessons as $key => $item): ?>
    <a class="<?= $key === $current ? 'active' : '' ?>" href="?lesson=<?= e($key) ?>"><?= e($item['title']) ?></a>
  <?php endforeach; ?>
  </nav>
</aside>
<main>
  <div class="eyebrow">درس <?= $index + 1 ?> از <?= count($lessons) ?></div>
  <h2 class="lesson-title"><?= e($lesson['title']) ?></h2>
  <div class="desc"><?= e($lesson['desc']) ?></div>

  <h3>توضیحات درس</h3>
  <ul class="points">
    <?php foreach ($lesson['points'] as $point): ?>
      <li><?= e($point) ?></li>
    <?php endforeach; ?>
  </ul>

  <h3>مثال کد</h3>
  <pre><code><?= e($lesson['code']) ?></code></pre>

  <h3>خروجی یا نتیجه مورد انتظار</h3>
  <div class="output"><?= e($lesson['output']) ?></div>

  <div class="actions">
    <?php if ($previous): ?><a class="btn secondary" href="?lesson=<?= e($previous) ?>">← درس قبلی</a><?php else: ?><span></span><?php endif; ?>
    <?php if ($next): ?><a class="btn" href="?lesson=<?= e($next) ?>">درس بعدی →</a><?php endif; ?>
  </div>
</main>
</div>
<footer>طراحی و تهیه: علی شاه زمانی<br>این وب‌سایت آموزشی است و برای اجرا به PHP و وب‌سرور محلی مانند XAMPP نیاز دارد.</footer>
</body>
</html>
