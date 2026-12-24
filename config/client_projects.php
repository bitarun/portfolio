<?php

/*
| محتوای صفحهٔ کارفرما (/sites)
|
| - کلید هر پروژه همان slug پروژه در دیتابیس است (عکس‌ها، ویدیو و گیت‌هاب از همان‌جا می‌آیند).
| - price = قیمت پایه به «میلیون تومان». برای عوض کردن قیمت فقط همین عدد را تغییر بده.
| - addons = امکاناتی که مشتری می‌تواند اضافه کند (بدون قیمت؛ قیمتشان بعد از گفتگو مشخص می‌شود).
*/

return [

    'contact' => [
        'telegram' => 'bitabadrkhani',
        'phone' => '09043954610',          // برای دکمهٔ تماس مستقیم
        'phone_label' => '0904 395 4610',  // متنی که روی دکمه نمایش داده می‌شود
        'whatsapp' => '989043954610',      // همین شماره در واتساپ (فقط به‌صورت لینک کوچک)
        'email' => 'bita.badrkhani99@gmail.com',
    ],

    // عکس شخصی (PNG با پس‌زمینهٔ شفاف) را در این مسیر بگذار: public/images/me-client.png
    'photo' => 'images/me-client.png',

    // کارت‌های قیمت بر اساس «نوع سایت». open = نام پروژهٔ نمونه که با کلیک باز می‌شود (بدون open به بخش تماس می‌رود)
    'pricing' => [
        ['price' => 12, 'open' => 'shoppino',
         'label' => ['fa' => 'فروشگاه اینترنتی', 'en' => 'Online store'],
         'desc' => ['fa' => 'محصول، سبد خرید، پرداخت آنلاین و پنل مدیریت', 'en' => 'Products, cart, online payment and admin panel']],
        ['price' => 10, 'open' => null,
         'label' => ['fa' => 'سایت شرکتی و معرفی کسب‌وکار', 'en' => 'Company / business website'],
         'desc' => ['fa' => 'معرفی خدمات، نمونه‌کار و راه‌های تماس با شما', 'en' => 'Your services, portfolio and contact details']],
        ['price' => 10, 'open' => 'blogzine',
         'label' => ['fa' => 'وبلاگ و سایت محتوایی', 'en' => 'Blog & content site'],
         'desc' => ['fa' => 'مقاله، دسته‌بندی، کامنت و آمار بازدید', 'en' => 'Articles, categories, comments and visitor stats']],
        ['price' => 15, 'open' => 'videoshare',
         'label' => ['fa' => 'پلتفرم ویژه (ویدیو، چت و…)', 'en' => 'Special platform (video, chat…)'],
         'desc' => ['fa' => 'پروژه‌های بزرگ‌تر با امکانات اختصاصی', 'en' => 'Bigger projects with custom features']],
    ],

    'projects' => [

        'shoppino' => [
            'price' => 12,
            'layout' => 'grid',
            'tag' => ['fa' => 'فروشگاه اینترنتی', 'en' => 'Online store'],
            'summary' => [
                'fa' => 'فروشگاه کامل با جستجوی سریع محصولات، سبد خرید، علاقه‌مندی‌ها و پرسش‌وپاسخ زیر هر محصول.',
                'en' => 'A complete store with fast product search, cart, wishlists and Q&A under each product.',
            ],
            'features' => [
                'fa' => ['جستجوی سریع و هوشمند محصولات', 'سبد خرید، کد تخفیف و پرداخت آنلاین', 'پنل مدیریت: محصول، کاربر و سطح دسترسی'],
                'en' => ['Fast, smart product search', 'Cart, discount codes and online payment', 'Admin panel: products, users and access levels'],
            ],
            'details' => [
                'fa' => 'این یه فروشگاه اینترنتی کامله. مشتری محصولات رو می‌بینه، جستجو می‌کنه، به سبد خرید اضافه می‌کنه، کد تخفیف می‌زنه و آنلاین پرداخت می‌کنه. می‌تونه محصولات رو به لیست علاقه‌مندی‌هاش اضافه کنه و زیر هر محصول سؤال بپرسه. شما هم از یه پنل مدیریت ساده، محصولات، دسته‌بندی‌ها، سفارش‌ها و کاربرها رو کنترل می‌کنید و می‌تونید برای همکارهاتون سطح دسترسی جدا تعریف کنید.',
                'en' => 'A complete online store. Customers browse, search, add to cart, apply discount codes and pay online. They can save products to a wishlist and ask questions under each product. From a simple admin panel you manage products, categories, orders and users, and you can give your staff separate access levels.',
            ],
            'included' => [
                'fa' => ['طراحی اختصاصی و سازگار با موبایل', 'صفحهٔ محصول، دسته‌بندی و جستجو', 'سبد خرید و کد تخفیف', 'اتصال به درگاه پرداخت', 'پنل مدیریت محصولات، سفارش‌ها و کاربرها', 'راه‌اندازی روی هاست و آموزش کار با پنل'],
                'en' => ['Custom, mobile-friendly design', 'Product pages, categories and search', 'Cart and discount codes', 'Payment gateway connection', 'Admin panel for products, orders and users', 'Launch on your hosting and panel training'],
            ],
            'addons' => [
                'fa' => ['ورود با گوگل', 'پرسش‌وپاسخ و نظرات محصولات', 'پیامک یا ایمیل خودکار برای سفارش'],
                'en' => ['Google sign-in', 'Product Q&A and reviews', 'Automatic order SMS / email'],
            ],
        ],

        'eduport' => [
            'price' => 12,
            'layout' => 'split',
            'tag' => ['fa' => 'فروش دورهٔ آموزشی', 'en' => 'Course platform'],
            'summary' => [
                'fa' => 'پلتفرم فروش و مدیریت دوره‌های آنلاین، با درگاه پرداخت و پنل جدا برای مدیر.',
                'en' => 'A platform for selling and managing online courses, with payment and a separate admin panel.',
            ],
            'features' => [
                'fa' => ['معرفی دوره، فصل‌ها و درس‌ها', 'پرداخت آنلاین با درگاه زیبال', 'بخش کاربری و پنل ادمین جدا'],
                'en' => ['Course pages with chapters and lessons', 'Online payment via the Zibal gateway', 'Separate user area and admin panel'],
            ],
            'details' => [
                'fa' => 'اگه دوره یا کلاس آموزشی دارید، این سایت بهتون اجازه می‌ده آنلاین بفروشیدش. هر دوره صفحهٔ معرفی، فصل‌ها، درس‌ها و سؤال‌های متداول داره. دانشجو ثبت‌نام می‌کنه، آنلاین پرداخت می‌کنه و دوره‌هاش رو توی پنل شخصی خودش می‌بینه. شما هم از پنل مدیریت، دوره‌ها، سفارش‌ها و نظرها رو کنترل می‌کنید.',
                'en' => 'If you teach courses or classes, this site lets you sell them online. Each course has an intro page, chapters, lessons and FAQs. Students sign up, pay online and find their courses in a personal panel. In the admin panel you control courses, orders and reviews.',
            ],
            'included' => [
                'fa' => ['صفحهٔ معرفی هر دوره با فصل و درس', 'ثبت‌نام و پنل شخصی دانشجو', 'پرداخت آنلاین', 'پنل مدیریت دوره‌ها، سفارش‌ها و نظرها', 'طراحی سازگار با موبایل', 'راه‌اندازی و آموزش کار با پنل'],
                'en' => ['Course page with chapters and lessons', 'Sign-up and personal student panel', 'Online payment', 'Admin panel for courses, orders and reviews', 'Mobile-friendly design', 'Launch and panel training'],
            ],
            'addons' => [
                'fa' => ['بخش نظرات و امتیاز دوره', 'کد تخفیف و کمپین فروش', 'وبلاگ برای جذب مخاطب'],
                'en' => ['Course reviews and ratings', 'Discount codes and campaigns', 'Blog to attract visitors'],
            ],
        ],

        'videoshare' => [
            'price' => 15,
            'layout' => 'side',
            'tag' => ['fa' => 'اشتراک ویدیو', 'en' => 'Video sharing'],
            'summary' => [
                'fa' => 'پلتفرمی شبیه سرویس‌های اشتراک ویدیو؛ با چت زنده بین کاربرها و پرداخت آنلاین.',
                'en' => 'A video-sharing platform with live chat between users and online payment.',
            ],
            'features' => [
                'fa' => ['آپلود ویدیو و ساخت خودکار تصویر پیش‌نمایش', 'چت لحظه‌ای بین کاربرها', 'ورود بدون رمز، تأیید دومرحله‌ای و ورود با گوگل'],
                'en' => ['Video upload with automatic thumbnails', 'Real-time chat between users', 'Passwordless login, two-step verification and Google sign-in'],
            ],
            'details' => [
                'fa' => 'یه پروژهٔ بزرگ‌تر و پیچیده‌تر: کاربرها ویدیو آپلود می‌کنن، بقیه تماشا می‌کنن و بین هم چت زنده دارن. سیستم امتیاز و نشان، سبد خرید و پرداخت آنلاین و روش‌های ورود امن (بدون رمز، دومرحله‌ای و گوگل) هم داره. مناسب کسیه که یه پلتفرم محتوایی یا اجتماعی می‌خواد.',
                'en' => 'A bigger, more complex project: users upload videos, others watch them and chat live. It also has a points and badges system, a cart with online payment, and secure login options (passwordless, two-step and Google). Suited to anyone who wants a content or community platform.',
            ],
            'included' => [
                'fa' => ['آپلود و نمایش ویدیو', 'چت لحظه‌ای', 'ثبت‌نام و ورود امن', 'پرداخت آنلاین', 'پنل مدیریت', 'راه‌اندازی و آموزش'],
                'en' => ['Video upload and playback', 'Real-time chat', 'Secure sign-up and login', 'Online payment', 'Admin panel', 'Launch and training'],
            ],
            'addons' => [
                'fa' => ['سیستم امتیاز و نشان کاربرها', 'اتصال به آپارات برای ذخیرهٔ ویدیوها'],
                'en' => ['User points and badges', 'Aparat integration for video storage'],
            ],
        ],

        'blogzine' => [
            'price' => 10,
            'layout' => 'list',
            'tag' => ['fa' => 'وبلاگ و محتوا', 'en' => 'Blog & content'],
            'summary' => [
                'fa' => 'وبلاگ کامل با ورود از شبکه‌های اجتماعی، کامنت‌گذاری و آمار بازدید روزانه.',
                'en' => 'A full blog with social login, comments and daily visitor statistics.',
            ],
            'features' => [
                'fa' => ['مقاله، دسته‌بندی و کامنت‌های تودرتو', 'ارسال خودکار ایمیل خوش‌آمدگویی', 'آمار بازدید روزانه برای مدیر سایت'],
                'en' => ['Articles, categories and nested comments', 'Automatic welcome emails', 'Daily traffic stats for the site owner'],
            ],
            'details' => [
                'fa' => 'مناسب شرکت‌ها، مشاورها و هر کسی که می‌خواد محتوا منتشر کنه و دیده بشه. مقاله می‌نویسید و منتشر می‌کنید، خواننده‌ها ثبت‌نام می‌کنن (حتی با حساب شبکه‌های اجتماعی) و نظر می‌دن. به هر کاربر جدید یه ایمیل خوش‌آمدگویی خودکار می‌رسه و توی پنل می‌بینید هر روز چند نفر از سایت بازدید کردن.',
                'en' => 'Ideal for companies, consultants and anyone who wants to publish content and be found. You write and publish articles; readers sign up (even with a social account) and comment. Every new user gets an automatic welcome email, and your panel shows how many people visited each day.',
            ],
            'included' => [
                'fa' => ['طراحی اختصاصی و سازگار با موبایل', 'مقاله و دسته‌بندی', 'ثبت‌نام و کامنت', 'آمار بازدید روزانه', 'پنل مدیریت', 'راه‌اندازی و آموزش'],
                'en' => ['Custom, mobile-friendly design', 'Articles and categories', 'Sign-up and comments', 'Daily visitor stats', 'Admin panel', 'Launch and training'],
            ],
            'addons' => [
                'fa' => ['ورود با گوگل و شبکه‌های اجتماعی', 'صفحه‌های شرکتی (دربارهٔ ما، خدمات، تماس)'],
                'en' => ['Google / social sign-in', 'Company pages (about, services, contact)'],
            ],
        ],
    ],
];
