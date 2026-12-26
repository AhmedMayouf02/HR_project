# HR_Proj

نظام إدارة موارد بشرية (HR). حالياً الـ backend فقط، مبني على **Laravel 13** كـ REST API مع مصادقة **Sanctum**.

```
HR_Proj/
├── backend/        ← Laravel API (+ app/AI لميزات الذكاء الاصطناعي عبر API)
├── ai-service/     ← Python (FastAPI) لتدريب واستضافة نماذجنا الخاصة
└── frontend/       ← واجهة المستخدم (لم يُحدَّد الـ framework بعد)
```

## التشغيل المحلي (Herd + XAMPP)

| الأداة | الغرض |
|---|---|
| [Laravel Herd](https://herd.laravel.com) | PHP 8.4 وComposer |
| [XAMPP](https://www.apachefriends.org) | قاعدة البيانات فقط (MariaDB). لا نستخدم Apache ولا PHP الخاص به |
| Python 3.12 | الـ ai-service داخل بيئة افتراضية (venv) |

1. شغّل **MySQL** من لوحة XAMPP، ثم افتح سطر أوامره (`mysql -u root`) ونفّذ:

```sql
CREATE DATABASE hr CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'hr'@'localhost' IDENTIFIED BY 'secret';
CREATE USER 'hr'@'127.0.0.1' IDENTIFIED BY 'secret';
GRANT ALL PRIVILEGES ON hr.* TO 'hr'@'localhost';
GRANT ALL PRIVILEGES ON hr.* TO 'hr'@'127.0.0.1';
FLUSH PRIVILEGES;
```

2. الـ API:

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve          # http://localhost:8000/api/v1/health
```

3. الـ ai-service:

```bash
cd ai-service
python -m venv .venv
source .venv/bin/activate   # Windows: .venv\Scripts\activate
pip install -r requirements.txt
uvicorn app.main:app --port 8001 --reload   # http://localhost:8001/health
```

حساب تجريبي: `admin@hr.test` / `password` (دوره `head_of_hr`)

قاعدة XAMPP هي MariaDB، وخادم الجهة MySQL 8.4، فاختبروا على MySQL قبل التسليم.

### الأدوار والصلاحيات

مصفوفة الصلاحيات في `backend/config/access.php` (مسودة حتى تُعتمد في المهمة D6). بعد تعديلها:

```bash
php artisan db:seed --class=RolesAndPermissionsSeeder
```

### شكل الأخطاء في الـ API

كل خطأ يرجع JSON برسالة عربية: `{"message": "..."}`، وأخطاء التحقق تضيف `errors` لكل حقل.
الرسائل في `backend/lang/ar/`.

الاختبارات (تستخدم SQLite في الذاكرة، ولا تلمس قاعدة MySQL):

```bash
cd backend && php artisan test
```

## الوحدات (Modules)

| الوحدة | الجدول | الـ Endpoint |
|---|---|---|
| الأقسام | `departments` | `/api/v1/departments` |
| المسميات الوظيفية | `positions` | `/api/v1/positions` |
| الموظفين | `employees` | `/api/v1/employees` |
| الحضور والانصراف | `attendances` | `/api/v1/attendances` |
| أنواع الإجازات | `leave_types` | `/api/v1/leave-types` |
| طلبات الإجازة (+ موافقة/رفض) | `leave_requests` | `/api/v1/leave-requests` |
| مستندات الموظف | `employee_documents` | `/api/v1/employees/{id}/documents` |
| المصادقة | `personal_access_tokens` | `/api/v1/auth/login`, `/auth/me`, `/auth/logout` |

كل الـ endpoints (ما عدا login) تحتاج الهيدر `Authorization: Bearer <token>`.

## تقسيمة الملفات

```
backend/
├── app/
│   ├── Enums/                      # القيم الثابتة (الحالات والأنواع)
│   │   ├── EmploymentStatus.php    # active, on_leave, suspended, terminated
│   │   ├── EmploymentType.php      # full_time, part_time, contract, intern
│   │   ├── Gender.php
│   │   ├── AttendanceStatus.php    # present, absent, late, on_leave, remote
│   │   ├── LeaveRequestStatus.php  # pending, approved, rejected, cancelled
│   │   └── DocumentType.php
│   │
│   ├── Http/
│   │   ├── Controllers/Api/V1/     # Controller لكل وحدة (رفيع: يستقبل ويرجّع فقط)
│   │   │   ├── AuthController.php
│   │   │   ├── DepartmentController.php
│   │   │   ├── PositionController.php
│   │   │   ├── EmployeeController.php
│   │   │   ├── AttendanceController.php
│   │   │   ├── LeaveTypeController.php
│   │   │   ├── LeaveRequestController.php
│   │   │   └── EmployeeDocumentController.php
│   │   │
│   │   ├── Requests/               # التحقق من المدخلات (Validation) — مجلد لكل وحدة
│   │   │   ├── Auth/LoginRequest.php
│   │   │   ├── Employee/{Store,Update}EmployeeRequest.php
│   │   │   ├── LeaveRequest/{Store,Update,Review}LeaveRequestRequest.php
│   │   │   └── ...
│   │   │
│   │   └── Resources/              # شكل الـ JSON الراجع للـ frontend
│   │       ├── EmployeeResource.php
│   │       └── ...
│   │
│   ├── Models/                     # جداول قاعدة البيانات والعلاقات بينها
│   │   ├── User.php                # حساب الدخول (مرتبط بموظف)
│   │   ├── Department.php
│   │   ├── Position.php
│   │   ├── Employee.php
│   │   ├── Attendance.php
│   │   ├── LeaveType.php
│   │   ├── LeaveRequest.php
│   │   └── EmployeeDocument.php
│   │
│   ├── Services/                   # منطق العمل (Business logic)
│   │   └── LeaveRequestService.php # حساب أيام العمل، الموافقة/الرفض
│   │
│   └── AI/                         # ميزات الذكاء الاصطناعي (انظر app/AI/README.md)
│       ├── Clients/                # AiServiceClient (خدمة Python) + عميل الـ LLM API لاحقاً
│       ├── Features/               # كلاس لكل ميزة (فرز السير الذاتية، مساعد السياسات…)
│       └── Prompts/                # قوالب الـ prompts
│
├── config/hr.php                   # إعدادات الـ HR (أيام العطلة، قرص المستندات)
├── config/ai.php                   # رابط ومفتاح خدمة الـ AI
├── database/
│   ├── migrations/                 # إنشاء الجداول
│   ├── factories/                  # بيانات وهمية للاختبارات
│   └── seeders/DatabaseSeeder.php  # بيانات تجريبية (أقسام، موظفين، أنواع إجازات)
├── routes/api.php                  # كل مسارات الـ API تحت /api/v1
└── tests/Feature/Api/              # اختبارات لكل وحدة
```

### القاعدة عند إضافة وحدة جديدة

1. `Model` + `migration` + `factory` في `app/Models` و `database/`
2. `Store…Request` / `Update…Request` في `app/Http/Requests/<Module>/`
3. `…Resource` في `app/Http/Resources/`
4. `…Controller` في `app/Http/Controllers/Api/V1/`
5. أي منطق معقّد يروح `app/Services/` (مو في الـ Controller)
6. سطر في `routes/api.php` + اختبار في `tests/Feature/Api/`

## الذكاء الاصطناعي

| النوع | المكان | أمثلة |
|---|---|---|
| استدعاء AI API خارجي | `backend/app/AI/` | تلخيص، كتابة وصف وظيفي، فرز السير الذاتية، مساعد أسئلة الموظفين |
| نماذج خاصة (تدريب + استضافة) | `ai-service/` | كشف الحالات الشاذة في الحضور |

الـ frontend يكلّم Laravel فقط؛ Laravel هو اللي يكلّم `ai-service` (بالهيدر `X-Service-Token`).
التفاصيل في `ai-service/README.md` و `backend/app/AI/README.md`.

## العلاقات

```
Department 1─* Position
Department 1─* Employee *─1 Position
Employee   1─* Employee            (manager_id → المدير المباشر)
Employee   1─* Attendance | LeaveRequest | EmployeeDocument
User       1─1 Employee            (حساب الدخول)
LeaveType  1─* LeaveRequest
```

## ملاحظات

- أيام العطلة الأسبوعية الافتراضية **الجمعة والسبت** (`HR_WEEKEND_DAYS=5,6` في `.env`). للسبت والأحد: `HR_WEEKEND_DAYS=6,0`.
- الصلاحيات (Admin / HR / موظف) **غير مطبّقة بعد**: أي مستخدم مسجّل دخول يقدر يوصل لكل الـ endpoints.
- قاعدة البيانات الافتراضية SQLite؛ للـ MySQL عدّل `DB_*` في `.env`.
