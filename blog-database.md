موضوع و محتوای جلسه:
طراحی دیتابیس بلاگ

۶ جدول کامل با روابط حرفه ای

در این پروژه، ساختار کامل دیتابیس یک بلاگ
با Migration طراحی و پیاده سازی می شود

مدرس

لقمان آوند

تعداد جداول

۶ جدول
=======
معرفی پروژه
ساختار دیتابیس بلاگ
users

کاربران سیستم

categories

دسته بندی ها

posts

مطالب بلاگ

tags

برچسب ها

post_tag

جدول واسط

comments

نظرات کاربران
=======
نمودار ERD
روابط جداول
users
1 → N
posts
(هر کاربر چند پست دارد)
categories
1 → N
posts
(هر دسته چند پست دارد)
posts
N ↔ M
tags
(چند به چند)
posts
1 → N
comments
(هر پست چند نظر دارد)
=======
گام اول
جدول users
TERMINAL
php artisan make:migration create_users_table
PHP
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->timestamp('email_verified_at')->nullable();
    $table->string('password');
    $table->string('avatar')->nullable();
    $table->text('bio')->nullable();
    $table->enum('role', ['admin', 'author', 'user'])->default('user');
    $table->boolean('is_active')->default(true);
    $table->rememberToken();
    $table->timestamps();
});
=======
گام دوم
جدول categories
TERMINAL
php artisan make:migration create_categories_table
PHP
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->string('image')->nullable();
    $table->foreignId('parent_id')
          ->nullable()
          ->constrained('categories')
          ->onDelete('set null');
    $table->integer('order')->default(0);
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});
نکته مهم

parent_id — برای ساختار درختی (دسته بندی های تودرتو)
هر دسته می تواند زیرمجموعه دسته دیگر باشد
=======
گام سوم
جدول posts
TERMINAL
php artisan make:migration create_posts_table
PHP
Schema::create('posts', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('slug')->unique();
    $table->text('excerpt')->nullable();
    $table->longText('content');
    $table->string('featured_image')->nullable();
    $table->foreignId('user_id')
          ->constrained()
          ->onDelete('cascade');
    $table->foreignId('category_id')
          ->nullable()
          ->constrained()
          ->onDelete('set null');
    $table->enum('status', ['draft', 'pending', 'published'])->default('draft');
    $table->integer('views')->default(0);
    $table->integer('reading_time')->nullable();
    $table->boolean('is_featured')->default(false);
    $table->boolean('allow_comments')->default(true);
    $table->timestamp('published_at')->nullable();
    $table->timestamps();
    
    // Index برای جستجوی سریع تر
    $table->index(['status', 'published_at']);
    $table->fullText(['title', 'content']);
});
=======
گام چهارم
جدول tags
TERMINAL
php artisan make:migration create_tags_table
PHP
Schema::create('tags', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->string('color', 7)->default('#3b82f6');
    $table->timestamps();
});

جدول ساده ای برای نگهداری برچسب ها
color برای نمایش رنگی برچسب ها در UI
=======
گام پنجم
جدول واسط post_tag
چرا جدول واسط؟

برای رابطه Many-to-Many بین posts و tags نیاز به جدول واسط داریم.
هر پست می تواند چندین برچسب داشته باشد و هر برچسب روی چندین پست باشد.

TERMINAL
php artisan make:migration create_post_tag_table
PHP
Schema::create('post_tag', function (Blueprint $table) {
    $table->id();
    $table->foreignId('post_id')
          ->constrained()
          ->onDelete('cascade');
    $table->foreignId('tag_id')
          ->constrained()
          ->onDelete('cascade');
    $table->timestamps();
    
    // جلوگیری از تکرار
    $table->unique(['post_id', 'tag_id']);
});
قاعده نام گذاری جدول واسط:

نام جدول به ترتیب الفبایی: post_tag
(p قبل از t → post_tag نه tag_post)
=======
گام ششم
جدول comments
TERMINAL
php artisan make:migration create_comments_table
PHP
Schema::create('comments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('post_id')
          ->constrained()
          ->onDelete('cascade');
    $table->foreignId('user_id')
          ->nullable()
          ->constrained()
          ->onDelete('set null');
    $table->foreignId('parent_id')
          ->nullable()
          ->constrained('comments')
          ->onDelete('cascade');
    $table->string('author_name')->nullable();
    $table->string('author_email')->nullable();
    $table->text('content');
    $table->enum('status', ['pending', 'approved', 'spam'])->default('pending');
    $table->integer('likes')->default(0);
    $table->timestamps();
    
    $table->index(['post_id', 'status']);
});
ویژگی های جدول:
• user_id nullable — برای نظرات مهمان
• parent_id — برای نظرات تودرتو (پاسخ به نظر)
• author_name/email — برای کاربران غیرعضو
• status — مدیریت تأیید نظرات
=======
اجرا
اجرای Migration ها
TERMINAL
# بررسی وضعیت
php artisan migrate:status

# اجرای همه migration ها
php artisan migrate

# خروجی موفق:
#   Migrating: 2024_01_01_000001_create_users_table
#   Migrated:  2024_01_01_000001_create_users_table (15.23ms)
#   Migrating: 2024_01_01_000002_create_categories_table
#   Migrated:  2024_01_01_000002_create_categories_table (12.45ms)
#   ...
ترتیب اجرا مهم است!

Laravel بر اساس timestamp فایل ها اجرا می کند.
جداولی که foreign key دارند باید بعد از جدول مرجع ساخته شوند.
=======
بررسی
بررسی دیتابیس
SQL
-- نمایش همه جداول
SHOW TABLES;

-- خروجی:
+------------------+
| Tables_in_blog   |
+------------------+
| categories       |
| comments         |
| migrations       |
| post_tag         |
| posts            |
| tags             |
| users            |
+------------------+

-- نمایش ساختار جدول posts
DESCRIBE posts;
=======
نمای کلی
خلاصه روابط
1
User hasMany Posts
2
Category hasMany Posts
3
Post belongsToMany Tags
4
Post hasMany Comments
5
Comment hasMany Comments (پاسخ ها)
=======
جمع بندی
دستاوردهای پروژه
۶

جدول ایجاد شد

۵

Foreign Key

۱

جدول واسط

۲

ساختار درختی

۳

Index

✓

Full-text Search

طراحی درست دیتابیس = پایه محکم برای کل پروژه
=======
پیش نمایش
جلسه بعد: تمرین Migration

در جلسه آینده، تمرین های عملی برای تثبیت مفاهیم Migration

افزودن ستون جدید

به جداول موجود

تغییر نوع ستون

با doctrine/dbal
=======
دیتابیس بلاگ آماده شد!

حالا یک ساختار دیتابیس کامل و حرفه ای داریم. در جلسات آینده با Eloquent، داده ها را مدیریت می کنیم.

«بنیان محکم، ساختمان بلند»
=======
