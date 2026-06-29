# 🏗️ معماری پروژه زعفران جوین - PHP MVC

## 📋 خلاصه فنی

| آیتم | تکنولوژی |
|------|----------|
| **زبان بک‌اند** | PHP 8.3+ |
| **معماری** | MVC سفارشی (بدون فریمورک) |
| **دیتابیس** | MySQL 8.0 / MariaDB 10.6+ |
| **فرانت‌اند** | HTML5, CSS3, Vanilla JS, Bootstrap 5 |
| **تم** | تیره لوکس با اکسنت طلایی |
| **پرداخت** | زرین‌پال REST API |
| **سرور** | Apache + mod_rewrite |
| **سازگاری** | XAMPP, cPanel, DirectAdmin |

---

## 📁 ساختار پوشه‌ها

```
saffron-jovin/
│
├── app/                          # هسته اپلیکیشن
│   ├── Core/                     # کلاس‌های پایه
│   │   ├── App.php              # بوت‌استرپ اصلی
│   │   ├── Router.php           # روتینگ
│   │   ├── Controller.php       # کنترلر پایه
│   │   ├── Model.php            # مدل پایه
│   │   ├── Database.php         # اتصال PDO
│   │   ├── View.php             # موتور View
│   │   ├── Request.php          # مدیریت درخواست
│   │   ├── Response.php         # مدیریت پاسخ
│   │   ├── Session.php          # مدیریت سشن
│   │   ├── CSRF.php             # محافظت CSRF
│   │   ├── Validator.php        # اعتبارسنجی
│   │   └── Auth.php             # احراز هویت
│   │
│   ├── Controllers/              # کنترلرها
│   │   ├── HomeController.php
│   │   ├── ProductController.php
│   │   ├── CategoryController.php
│   │   ├── CartController.php
│   │   ├── CheckoutController.php
│   │   ├── PaymentController.php
│   │   ├── BlogController.php
│   │   ├── FaqController.php
│   │   ├── AuthController.php
│   │   └── Admin/
│   │       ├── DashboardController.php
│   │       ├── ProductController.php
│   │       ├── CategoryController.php
│   │       ├── OrderController.php
│   │       └── BlogController.php
│   │
│   ├── Models/                   # مدل‌ها
│   │   ├── User.php
│   │   ├── Category.php
│   │   ├── Product.php
│   │   ├── ProductImage.php
│   │   ├── Variant.php
│   │   ├── Cart.php
│   │   ├── CartItem.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   ├── Address.php
│   │   ├── Discount.php
│   │   ├── Review.php
│   │   ├── ShippingMethod.php
│   │   ├── BlogPost.php
│   │   └── Faq.php
│   │
│   ├── Views/                    # ویوها
│   │   ├── layouts/
│   │   │   ├── main.php         # لایه اصلی
│   │   │   └── admin.php        # لایه ادمین
│   │   ├── partials/
│   │   │   ├── header.php
│   │   │   ├── footer.php
│   │   │   ├── nav.php
│   │   │   └── product-card.php
│   │   ├── home/
│   │   │   └── index.php
│   │   ├── products/
│   │   │   ├── index.php
│   │   │   └── show.php
│   │   ├── categories/
│   │   │   └── show.php
│   │   ├── cart/
│   │   │   └── index.php
│   │   ├── checkout/
│   │   │   └── index.php
│   │   ├── blog/
│   │   │   ├── index.php
│   │   │   └── show.php
│   │   ├── faq/
│   │   │   └── index.php
│   │   ├── auth/
│   │   │   ├── login.php
│   │   │   └── register.php
│   │   ├── errors/
│   │   │   ├── 404.php
│   │   │   └── 500.php
│   │   └── admin/
│   │       ├── dashboard.php
│   │       ├── products/
│   │       ├── categories/
│   │       ├── orders/
│   │       └── blog/
│   │
│   ├── Services/                 # سرویس‌ها
│   │   ├── PaymentService.php   # زرین‌پال
│   │   ├── ShippingService.php
│   │   ├── EmailService.php
│   │   └── SmsService.php       # آماده برای آینده
│   │
│   ├── Middleware/               # میان‌افزارها
│   │   ├── AuthMiddleware.php
│   │   ├── AdminMiddleware.php
│   │   └── CsrfMiddleware.php
│   │
│   └── Helpers/                  # توابع کمکی
│       ├── functions.php
│       └── persian.php          # تبدیل اعداد فارسی
│
├── config/                       # تنظیمات
│   ├── app.php                  # تنظیمات عمومی
│   ├── database.php             # تنظیمات دیتابیس
│   ├── routes.php               # تعریف روت‌ها
│   └── mail.php                 # تنظیمات ایمیل
│
├── database/                     # دیتابیس
│   ├── schema.sql               # ساختار جداول
│   ├── seed.sql                 # داده اولیه
│   └── migrations/              # مایگریشن‌ها
│
├── public/                       # پوشه عمومی (Document Root)
│   ├── index.php                # نقطه ورود
│   ├── .htaccess                # روتینگ Apache
│   ├── assets/
│   │   ├── css/
│   │   │   ├── style.css       # استایل اصلی
│   │   │   └── admin.css
│   │   ├── js/
│   │   │   ├── app.js          # اسکریپت اصلی
│   │   │   ├── cart.js
│   │   │   ├── scroll-story.js
│   │   │   └── admin.js
│   │   ├── images/
│   │   │   ├── logo.png
│   │   │   └── ...
│   │   └── fonts/
│   │       └── Vazirmatn/
│   └── uploads/                 # آپلودها
│       ├── products/
│       └── blog/
│
├── storage/                      # فایل‌های ذخیره‌شده
│   ├── cache/
│   ├── logs/
│   └── sessions/
│
├── vendor/                       # وابستگی‌های Composer (اختیاری)
│
├── .htaccess                     # ریدایرکت به public
├── composer.json                 # (اختیاری)
└── README.md
```

---

## 🔄 جریان درخواست (Request Flow)

```
┌─────────────────────────────────────────────────────────────────┐
│                         کاربر (Browser)                          │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                    Apache + .htaccess                            │
│         همه درخواست‌ها به public/index.php هدایت می‌شوند         │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                     public/index.php                             │
│                      (Entry Point)                               │
│   - لود autoloader                                              │
│   - لود config                                                  │
│   - ایجاد App instance                                          │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                        App::run()                                │
│   - Session::start()                                            │
│   - Router::dispatch()                                          │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                         Router                                   │
│   - تطبیق URL با روت‌های تعریف‌شده                               │
│   - استخراج پارامترها                                           │
│   - اجرای Middleware                                            │
│   - فراخوانی Controller@method                                  │
└─────────────────────────────────────────────────────────────────┘
                                │
                                ▼
┌─────────────────────────────────────────────────────────────────┐
│                       Controller                                 │
│   - دریافت Request                                              │
│   - اعتبارسنجی داده‌ها                                          │
│   - تعامل با Model                                              │
│   - آماده‌سازی داده برای View                                   │
│   - return View یا JSON                                         │
└─────────────────────────────────────────────────────────────────┘
                                │
                    ┌───────────┴───────────┐
                    ▼                       ▼
┌────────────────────────────┐  ┌────────────────────────────────┐
│          Model             │  │           View                  │
│   - Query دیتابیس          │  │   - رندر HTML                   │
│   - Business Logic         │  │   - استفاده از Layout           │
│   - Relationships          │  │   - Escape داده‌ها              │
└────────────────────────────┘  └────────────────────────────────┘
                                               │
                                               ▼
┌─────────────────────────────────────────────────────────────────┐
│                        Response                                  │
│   - ارسال HTML یا JSON به کاربر                                 │
└─────────────────────────────────────────────────────────────────┘
```

---

## 🗄️ طراحی دیتابیس (ERD)

```
┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐
│     users       │     │   categories    │     │    products     │
├─────────────────┤     ├─────────────────┤     ├─────────────────┤
│ id (PK)         │     │ id (PK)         │     │ id (PK)         │
│ name            │     │ parent_id (FK)  │     │ slug (UNIQUE)   │
│ email (UNIQUE)  │     │ name            │     │ title           │
│ password_hash   │     │ slug (UNIQUE)   │     │ subtitle        │
│ role            │     │ image           │     │ description     │
│ created_at      │     │ sort            │     │ base_price      │
└─────────────────┘     └─────────────────┘     │ status          │
        │                       │               │ created_at      │
        │                       │               └─────────────────┘
        │                       │                       │
        ▼                       ▼                       ▼
┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐
│    addresses    │     │product_category │     │ product_images  │
├─────────────────┤     ├─────────────────┤     ├─────────────────┤
│ id (PK)         │     │ product_id (FK) │     │ id (PK)         │
│ user_id (FK)    │     │ category_id(FK) │     │ product_id (FK) │
│ full_name       │     └─────────────────┘     │ url             │
│ phone           │                             │ alt             │
│ province        │                             │ sort            │
│ city            │                             └─────────────────┘
│ address_line    │
│ postal_code     │     ┌─────────────────┐     ┌─────────────────┐
└─────────────────┘     │    variants     │     │     reviews     │
                        ├─────────────────┤     ├─────────────────┤
                        │ id (PK)         │     │ id (PK)         │
                        │ product_id (FK) │     │ user_id (FK)    │
                        │ sku (UNIQUE)    │     │ product_id (FK) │
                        │ options_json    │     │ rating          │
                        │ price           │     │ title           │
                        │ stock           │     │ body            │
                        │ weight_gr       │     │ approved        │
                        │ status          │     │ created_at      │
                        └─────────────────┘     └─────────────────┘

┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐
│      carts      │     │   cart_items    │     │     orders      │
├─────────────────┤     ├─────────────────┤     ├─────────────────┤
│ id (PK)         │     │ id (PK)         │     │ id (PK)         │
│ user_id (FK)    │◄────│ cart_id (FK)    │     │ user_id (FK)    │
│ session_id      │     │ variant_id (FK) │     │ total           │
│ status          │     │ qty             │     │ discount        │
│ created_at      │     │ unit_price      │     │ shipping_cost   │
└─────────────────┘     └─────────────────┘     │ shipping_method │
                                                │ status          │
┌─────────────────┐     ┌─────────────────┐     │ gateway         │
│   order_items   │     │    discounts    │     │ ref_no          │
├─────────────────┤     ├─────────────────┤     │ created_at      │
│ id (PK)         │     │ id (PK)         │     └─────────────────┘
│ order_id (FK)   │     │ code (UNIQUE)   │
│ variant_id (FK) │     │ type            │     ┌─────────────────┐
│ qty             │     │ value           │     │shipping_methods │
│ unit_price      │     │ max_uses        │     ├─────────────────┤
└─────────────────┘     │ used            │     │ id (PK)         │
                        │ starts_at       │     │ code (UNIQUE)   │
                        │ ends_at         │     │ name            │
                        └─────────────────┘     │ calc_json       │
                                                │ active          │
┌─────────────────┐     ┌─────────────────┐     └─────────────────┘
│   blog_posts    │     │      faqs       │
├─────────────────┤     ├─────────────────┤
│ id (PK)         │     │ id (PK)         │
│ slug (UNIQUE)   │     │ question        │
│ title           │     │ answer          │
│ body            │     │ sort            │
│ cover_image     │     │ active          │
│ published_at    │     └─────────────────┘
│ author_id (FK)  │
└─────────────────┘
```

---

## 🛣️ روت‌ها (Routes)

### صفحات عمومی
| متد | مسیر | کنترلر | توضیح |
|-----|------|--------|-------|
| GET | `/` | HomeController@index | صفحه اصلی |
| GET | `/c/{slug}` | CategoryController@show | صفحه دسته‌بندی |
| GET | `/p/{slug}` | ProductController@show | صفحه محصول |
| GET | `/cart` | CartController@index | سبد خرید |
| POST | `/cart/add` | CartController@add | افزودن به سبد |
| POST | `/cart/update` | CartController@update | بروزرسانی سبد |
| POST | `/cart/remove` | CartController@remove | حذف از سبد |
| GET | `/checkout` | CheckoutController@index | صفحه پرداخت |
| POST | `/checkout/confirm` | CheckoutController@confirm | ثبت سفارش |
| GET | `/payment/callback` | PaymentController@callback | بازگشت از درگاه |
| GET | `/blog` | BlogController@index | لیست مقالات |
| GET | `/blog/{slug}` | BlogController@show | مقاله |
| GET | `/faq` | FaqController@index | سوالات متداول |
| GET | `/login` | AuthController@loginForm | فرم ورود |
| POST | `/login` | AuthController@login | ورود |
| GET | `/register` | AuthController@registerForm | فرم ثبت‌نام |
| POST | `/register` | AuthController@register | ثبت‌نام |
| POST | `/logout` | AuthController@logout | خروج |

### API (JSON)
| متد | مسیر | کنترلر | توضیح |
|-----|------|--------|-------|
| POST | `/api/cart/add` | Api\CartController@add | افزودن AJAX |
| GET | `/api/cart` | Api\CartController@get | دریافت سبد |
| POST | `/api/search` | Api\SearchController@query | جستجو |

### پنل ادمین
| متد | مسیر | کنترلر | توضیح |
|-----|------|--------|-------|
| GET | `/admin` | Admin\DashboardController@index | داشبورد |
| GET | `/admin/products` | Admin\ProductController@index | لیست محصولات |
| GET | `/admin/products/create` | Admin\ProductController@create | فرم ایجاد |
| POST | `/admin/products` | Admin\ProductController@store | ذخیره محصول |
| GET | `/admin/products/{id}/edit` | Admin\ProductController@edit | فرم ویرایش |
| POST | `/admin/products/{id}` | Admin\ProductController@update | بروزرسانی |
| POST | `/admin/products/{id}/delete` | Admin\ProductController@destroy | حذف |
| ... | `/admin/categories/*` | Admin\CategoryController | مدیریت دسته‌ها |
| ... | `/admin/orders/*` | Admin\OrderController | مدیریت سفارشات |
| ... | `/admin/blog/*` | Admin\BlogController | مدیریت وبلاگ |

---

## 🔐 امنیت

1. **CSRF Protection**: توکن در هر فرم
2. **XSS Prevention**: htmlspecialchars() در تمام خروجی‌ها
3. **SQL Injection Prevention**: PDO Prepared Statements
4. **Password Hashing**: password_hash() با BCRYPT
5. **Session Security**: Regenerate ID, HttpOnly cookies
6. **Rate Limiting**: محدودیت تلاش ورود

---

## 📦 نصب و راه‌اندازی

### روی XAMPP:
1. فایل‌ها را در `htdocs/saffron-jovin` کپی کنید
2. در phpMyAdmin دیتابیس `saffron_jovin` بسازید
3. فایل `database/schema.sql` و `seed.sql` را import کنید
4. فایل `config/database.php` را ویرایش کنید
5. آدرس: `http://localhost/saffron-jovin`

### روی هاست اشتراکی:
1. محتویات `public/` را در `public_html` قرار دهید
2. بقیه پوشه‌ها را یک سطح بالاتر از `public_html` قرار دهید
3. در `public/index.php` مسیر را تنظیم کنید
4. دیتابیس را از طریق cPanel بسازید و SQL را import کنید
5. تنظیمات دیتابیس را در config وارد کنید
