# DasturLab Ecosystem

DasturLab - Laravel asosida qurilgan 3 platformali ta'lim va coding assessment ekotizimi. Loyiha admin boshqaruvi, kurs/dars jarayoni, kod yozish, avtomatik baholash, test diagnostikasi va monitoringni bitta tizimga jamlaydi.

## 3 Platform Architecture

### 1. CoreLab

CoreLab - platformani boshqarish, coding assessment, xavfsizlik va monitoring markazi. U asosan `admin`, `methodist` va `teacher` rollari uchun ishlaydi.

Ichki modullar:

- User Management: user CRUD, role assign, active/block/restore, device/session history, risk score, bulk actions, teacher assignment.
- Organization Management: groups, departments, teachers, student flows, enrollment overview.
- Judge System: coding task create, test case create, hidden/public tests, Judge0 integration, auto grading, memory/time limits, plagiarism check uchun tayyor arxitektura.
- Audit & Security: login history, suspicious activity, device tracking, failed login analytics, risk monitoring.
- Platform Analytics: total users, active students, coding success rate, top teachers, weak groups, system health.

### 2. LearnLab

LearnLab - student learning ecosystem. U EduLab va CodeLab funksiyalarini talaba uchun bitta asosiy workspace sifatida birlashtiradi.

Ichki modullar:

- Course System: courses, modules, lessons, video/text/file lessons, attachments, bookmarks.
- Learning Flow: continue learning, lesson progress, module completion, course completion, certificates.
- Integrated Coding Practice: coding lessons, embedded code editor, run code, submit code, instant feedback, submission history.
- Student Workspace: my courses, my tasks, my tests, achievements, streak system.
- Gamification: XP, rating, leaderboard, badges, daily challenge.

Frontend:

- UI uslub: modern educational UI, light theme, clean cards, smooth animations.
- Layout: sidebar, top progress header, course cards, interactive lesson pages.
- `/learnlab/dashboard`
- `/learnlab/courses`
- `/learnlab/lesson/{id}`
- `/learnlab/practice/{task}`
- `/learnlab/leaderboard`
- `/learnlab/profile`

### 3. InsightLab

InsightLab - diagnostika, bilim tahlili va AI analytics platformasi. U TestLab va AnalyticLab funksiyalarini teacher, admin va methodist uchun bitta data platformaga birlashtiradi.

Ichki modullar:

- Testing System: quiz builder, question bank, attempts, auto grading, timer, randomization.
- AI Test Generator: OpenAI structured output orqali draft test, explanation, difficulty, quality score va Bloom taxonomy tag yaratish.
- Diagnostics: weak topics, student performance, learning gaps, failure prediction.
- Advanced Analytics: learning analytics, teacher efficiency, group comparison, course completion analytics, risk prediction, engagement tracking.
- AI Recommendations: weak topic bo'yicha LearnLab practice task tavsiya qilish, inactive student uchun teacher alert.

Frontend:

- UI uslub: analytics-heavy, charts, heatmaps, data visualization.
- Dashboard: performance trends, weak topic analysis, student heatmap, engagement graphs.
- `/insightlab/dashboard`
- `/insightlab/ai-test-generator`
- `/insightlab/tests`
- `/insightlab/question-bank`
- `/insightlab/student-analytics`
- `/insightlab/group-analytics`
- `/insightlab/predictions`

## Platform Interconnect

- LearnLab -> CoreLab: student coding task yuboradi, CoreLab Judge Engine baholaydi va natija LearnLab editoriga qaytadi.
- LearnLab -> InsightLab: lesson completed, test passed/failed, coding passed/failed va inactive activity eventlari analytics logga tushadi.
- InsightLab -> LearnLab: weak topic yoki inactivity signalidan practice task, teacher alert yoki learning recommendation yaratiladi.
- CoreLab -> InsightLab: AI API settings, token usage va generation logs orqali AI modullar monitoring qilinadi.

## Domain Namespace

Logical separation bosqichma-bosqich `App\Domain` ostiga ko'chiriladi:

- `App\Domain\Core\*`: user management, judge engine, task/submission control.
- `App\Domain\Learn\*`: course, lesson, learning activity, student workspace.
- `App\Domain\Insight\*`: analytics, diagnostics, recommendations, predictions.

Mavjud `App\Models` klasslari hozircha compatibility uchun saqlanadi; yangi domain klasslari ularning ustidan aniq platforma boundary beradi.

## Strategic Roadmap

Keyingi 10 ta ish:

1. `AdminLabController`ni CoreLab controller/service'lariga bo'lish.
2. Platforma namespace'larini kuchaytirish: `CoreLab/*`, `LearnLab/*`, `InsightLab/*`.
3. Unified dashboard architecture yaratish.
4. LearnLab lesson flow'ni to'liq tugatish.
5. Embedded Monaco editor qilish.
6. Judge0 execution'ni async queue orqali ishlatish.
7. Analytics'ni real metric pipeline'ga o'tkazish.
8. Notification system: assignment, deadline, inactive warning, teacher alert.
9. Gamification system: XP, badges, streak, daily challenge.
10. Realtime progress updates: Laravel Reverb/WebSocket.

Strategik pozitsiya: bu oddiy LMS emas, balki Learning + Coding + Analytics ecosystem. To'g'ri yig'ilsa universitet, IT academy, coding school va corporate training uchun SaaS platformaga aylanishi mumkin.

## Texnik Stack

- Backend: Laravel 12, PHP 8.2+
- Frontend: Blade, Tailwind CSS, Alpine.js
- Auth: Laravel Breeze
- Database: MySQL
- Code execution: Judge0 API
- AI test generation: OpenAI Responses API structured output
- Tests: PHPUnit

## CoreLab Frontend

- UI uslub: dark dashboard, professional admin panel, grafik va monitoring style.
- `/CoreLab/dashboard` - umumiy monitoring va platform ko'rsatkichlari.
- `/CoreLab/ai-settings` - OpenAI API key status, model, token usage, generation logs va human-in-the-loop security monitoring.
- `/CoreLab/users` - user management.
- `/CoreLab/groups` - organization groups.
- `/CoreLab/courses` - course overview.
- `/CoreLab/tasks` - Judge System coding tasks.
- `/CoreLab/submissions` - submission stream va grading monitoring.
- `/CoreLab/risk-monitor` - audit, suspicious activity va risk score.
- `/CoreLab/analytics` - platform analytics.

## Asosiy Route Guruhlari

- `/dashboard` - rolga qarab dashboard redirect.
- `/CoreLab/*` - CoreLab boshqaruv va monitoring qismi.
- `/learnlab/*` - LearnLab student workspace.
- `/insightlab/*` - InsightLab diagnostics va analytics workspace.
- `/admin/*` - eski AdminLab route'lari, ichki moslik uchun saqlangan.
- `/teacher/*` - teacher workspace, kurs/test/task boshqaruvi.
- `/student/*` - student dashboard, kurslar, testlar, coding tasks.
- `/codelab/*` - coding workspace va submissions.
- `/edulab/*` - kurs, dars, progress va analytics.
- `/methodist/*` - metodist/super admin hududi.

## Xavfsizlik

CodeLab foydalanuvchi kodini Laravel serverida lokal ishga tushirmaydi. Kod Judge0 sandbox xizmatiga yuboriladi. Batafsil: `docs/JUDGE0_SAFE_EXECUTION.md`.

AI testlar studentlarga to'g'ridan-to'g'ri berilmaydi. InsightLab avval draft yaratadi, teacher anonim preview/edit/regenerate qiladi, faqat approve qilingandan keyin LearnLab/TestLab orqali studentlarga ochiladi. Bu human-in-the-loop AI flowi sifatida hujjatlashtirilgan: `docs/INSIGHTLAB_AI_TEST_GENERATOR.md`.

## Judge0 Deployment

Serverda lokal Judge0 ishlatish uchun eng qulay yo'l - Judge0 ni Docker Compose orqali alohida stack sifatida ko'tarish. Bu variantda RapidAPI kerak emas va `.env` ichida `JUDGE0_API_KEY` bo'sh qoladi.

Laravel va Judge0 bitta serverda bo'lsa:

```env
CODE_EXECUTION_DRIVER=judge0
JUDGE0_BASE_URL=http://127.0.0.1:2358
JUDGE0_API_KEY=
JUDGE0_RAPIDAPI_HOST=
JUDGE0_TIMEOUT=20
```

Judge0 alohida serverda bo'lsa, `JUDGE0_BASE_URL` qiymatiga o'sha serverning private IP manzili yoki ichki domaini yoziladi:

```env
JUDGE0_BASE_URL=http://JUDGE0_SERVER_IP:2358
```

Sozlamadan keyin:

```bash
php artisan config:clear
```

Judge0 portini public internetga ochmaslik tavsiya qilinadi. Laravel serveri kira oladigan private network, firewall yoki reverse proxy orqali cheklangan endpoint xavfsizroq. Batafsil Docker yo'riqnoma: `docs/JUDGE0_SAFE_EXECUTION.md`.

## Demo Loginlar

Seeder ishga tushirilganda test uchun quyidagi foydalanuvchilar yaratiladi. Parol formati: `loginlab`.

| Rol | Login | Parol | Qayerga kiradi |
| --- | --- | --- | --- |
| Super admin / metodist | `superadmin` | `superadminlab` | CoreLab, methodist va umumiy boshqaruv |
| Administrator | `admin` | `adminlab` | CoreLab admin boshqaruvi |
| O'qituvchi | `teacher` | `teacherlab` | Teacher panel, InsightLab AI test generator |
| Talaba | `student` | `studentlab` | LearnLab, student test va coding workspace |
| Eski demo user | `test` | `testlab` | Super admin compatibility akkaunti |

## Development

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run dev
php artisan serve
```

Testlarni ishga tushirish:

```bash
php artisan test
```
