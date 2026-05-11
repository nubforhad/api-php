# Laravel Blog REST API - শেখার জন্য তৈরি

Laravel 10 দিয়ে তৈরি একটি সম্পূর্ণ Blog REST API। এই প্রজেক্ট থেকে আপনি শিখতে পারবেন:

- **REST API** কিভাবে কাজ করে
- **CRUD Operations** (Create, Read, Update, Delete)
- **Authentication** (Laravel Sanctum)
- **Eloquent Relationships** (One to Many, BelongsTo)
- **API Resources** (Response Formatting)
- **Request Validation**
- **Pagination, Filtering, Search**

## ইনস্টলেশন / Setup

```bash
# ১. প্রজেক্ট ক্লোন করুন
git clone <repo-url>
cd laravel-blog-api

# ২. ডিপেন্ডেন্সি ইনস্টল করুন
composer install

# ৩. .env ফাইল তৈরি করুন
cp .env.example .env

# ৪. .env ফাইলে ডাটাবেস সেটিং পরিবর্তন করুন
# SQLite ব্যবহার করতে চাইলে:
# DB_CONNECTION=sqlite
# এবং database/database.sqlite ফাইল তৈরি করুন: touch database/database.sqlite

# ৫. অ্যাপ্লিকেশন কী তৈরি করুন
php artisan key:generate

# ৬. ডাটাবেস মাইগ্রেশন ও সিডিং
php artisan migrate --seed

# ৭. সার্ভার চালু করুন
php artisan serve
```

## টেস্ট লগইন তথ্য

| ইমেইল | পাসওয়ার্ড |
|--------|-----------|
| admin@blog.com | password123 |
| forhad@blog.com | password123 |

---

## API Endpoints (এন্ডপয়েন্ট)

Base URL: `http://localhost:8000/api`

### Authentication (প্রমাণীকরণ)

| Method | URL | বিবরণ | Auth? |
|--------|-----|--------|-------|
| POST | `/api/register` | নতুন অ্যাকাউন্ট তৈরি | না |
| POST | `/api/login` | লগইন করে টোকেন নিন | না |
| POST | `/api/logout` | লগআউট | হ্যাঁ |
| GET | `/api/profile` | নিজের প্রোফাইল দেখুন | হ্যাঁ |

### Categories (ক্যাটাগরি)

| Method | URL | বিবরণ | Auth? |
|--------|-----|--------|-------|
| GET | `/api/categories` | সব ক্যাটাগরি দেখুন | না |
| GET | `/api/categories/{id}` | একটি ক্যাটাগরি দেখুন | না |
| POST | `/api/categories` | নতুন ক্যাটাগরি তৈরি | হ্যাঁ |
| PUT | `/api/categories/{id}` | ক্যাটাগরি আপডেট | হ্যাঁ |
| DELETE | `/api/categories/{id}` | ক্যাটাগরি মুছুন | হ্যাঁ |

### Posts (পোস্ট)

| Method | URL | বিবরণ | Auth? |
|--------|-----|--------|-------|
| GET | `/api/posts` | সব পোস্ট দেখুন | না |
| GET | `/api/posts?status=published` | ফিল্টার: published পোস্ট | না |
| GET | `/api/posts?category_id=1` | ফিল্টার: ক্যাটাগরি অনুযায়ী | না |
| GET | `/api/posts?search=laravel` | সার্চ করুন | না |
| GET | `/api/posts/{id}` | একটি পোস্ট দেখুন | না |
| POST | `/api/posts` | নতুন পোস্ট তৈরি | হ্যাঁ |
| PUT | `/api/posts/{id}` | পোস্ট আপডেট | হ্যাঁ |
| DELETE | `/api/posts/{id}` | পোস্ট মুছুন | হ্যাঁ |

### Comments (কমেন্ট)

| Method | URL | বিবরণ | Auth? |
|--------|-----|--------|-------|
| GET | `/api/posts/{post_id}/comments` | পোস্টের কমেন্ট দেখুন | না |
| POST | `/api/posts/{post_id}/comments` | কমেন্ট করুন | হ্যাঁ |
| DELETE | `/api/posts/{post_id}/comments/{id}` | কমেন্ট মুছুন | হ্যাঁ |

---

## ব্যবহারের উদাহরণ (cURL)

### ১. রেজিস্ট্রেশন
```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "আপনার নাম",
    "email": "your@email.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### ২. লগইন
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "admin@blog.com",
    "password": "password123"
  }'
```
Response এ একটি `token` পাবেন। এই টোকেন দিয়ে পরবর্তী API কল করতে হবে।

### ৩. নতুন পোস্ট তৈরি (টোকেন দিয়ে)
```bash
curl -X POST http://localhost:8000/api/posts \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -d '{
    "category_id": 1,
    "title": "আমার প্রথম পোস্ট",
    "slug": "amar-prothom-post",
    "body": "এটি আমার প্রথম ব্লগ পোস্ট!",
    "status": "published"
  }'
```

### ৪. সব পোস্ট দেখা
```bash
curl http://localhost:8000/api/posts \
  -H "Accept: application/json"
```

---

## প্রজেক্ট স্ট্রাকচার (গুরুত্বপূর্ণ ফাইলসমূহ)

```
app/
├── Http/
│   ├── Controllers/Api/     # কন্ট্রোলার - বিজনেস লজিক
│   │   ├── AuthController.php       # লগইন/রেজিস্ট্রেশন
│   │   ├── CategoryController.php   # ক্যাটাগরি CRUD
│   │   ├── PostController.php       # পোস্ট CRUD
│   │   └── CommentController.php    # কমেন্ট
│   ├── Requests/            # ভ্যালিডেশন নিয়ম
│   │   ├── StoreCategoryRequest.php
│   │   ├── UpdateCategoryRequest.php
│   │   ├── StorePostRequest.php
│   │   ├── UpdatePostRequest.php
│   │   └── StoreCommentRequest.php
│   └── Resources/           # API Response ফরম্যাট
│       ├── CategoryResource.php
│       ├── PostResource.php
│       ├── CommentResource.php
│       └── UserResource.php
├── Models/                  # ডাটাবেস মডেল ও রিলেশনশিপ
│   ├── User.php
│   ├── Category.php
│   ├── Post.php
│   └── Comment.php
database/
├── migrations/              # ডাটাবেস টেবিল তৈরি
└── seeders/                 # স্যাম্পল ডাটা
routes/
└── api.php                  # API রাউট ডিফাইন
```

## শেখার টিপস

1. **প্রথমে `routes/api.php`** দেখুন - এখান থেকে বুঝবেন কোন URL কোন Controller এ যায়
2. **তারপর Controller** দেখুন - বুঝবেন কিভাবে ডাটা প্রসেস হয়
3. **Model** দেখুন - বুঝবেন ডাটাবেস রিলেশনশিপ
4. **Migration** দেখুন - বুঝবেন ডাটাবেস স্ট্রাকচার
5. **Postman** বা **Thunder Client (VS Code)** ব্যবহার করে API টেস্ট করুন

## প্রযুক্তি

- PHP 8.1+
- Laravel 10
- Laravel Sanctum (Authentication)
- SQLite (ডাটাবেস)
