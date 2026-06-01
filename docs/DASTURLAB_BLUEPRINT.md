# DasturLab Blueprint

DasturLab 3 ta asosiy platformadan iborat Laravel ekotizimi sifatida quriladi:

- CoreLab: boshqaruv, organization, Judge system, xavfsizlik, audit va platform analytics.
- LearnLab: EduLab + CodeLab, student learning ecosystem va asosiy student workspace.
- InsightLab: TestLab + AnalyticLab, diagnostika, bilim tahlili va AI analytics platforma.

Oldingi ichki nomlar (`AdminLab`, `EduLab`, `CodeLab`, `JudgeLab`, `TestLab`, `AnalyticLab`) endi mustaqil platforma emas, balki 3 platforma ichidagi modul nomlari sifatida ishlatiladi. Bu koddagi mavjud controller/service namespace'lar bilan moslikni saqlaydi.

## Platformalar Orasidagi Bog'lanish

LearnLab -> CoreLab:

1. Student LearnLab practice sahifasida coding task yuboradi.
2. Request `App\Domain\Core\JudgeEngine` orqali CoreLab Judge Engine qatlamiga o'tadi.
3. CoreLab Judge Engine Judge0/test case gradingni bajaradi.
4. Natija submission sifatida saqlanadi va LearnLab editoriga qaytadi.

LearnLab -> InsightLab:

- `lesson_completed`
- `test_passed`
- `test_failed`
- `coding_passed`
- `coding_failed`
- inactive/risk signal

Bu eventlar `analytics_logs` jadvaliga yoziladi va InsightLab dashboard/prediction sahifalarida ishlatiladi.

InsightLab -> LearnLab:

- Weak in arrays -> LearnLab practice task tavsiya qiladi.
- Student inactive 7 days -> teacher alert uchun signal beradi.
- Coding failed repeatedly -> topic remediation flow tavsiya qiladi.

CoreLab -> InsightLab:

- AI API settings, API key status, token usage va generation logs CoreLab monitoringida ko'rinadi.
- Moderation/security holati human-in-the-loop tamoyili bilan kuzatiladi.

## Domain Namespace Separation

Mavjud `App\Models` klasslari compatibility uchun saqlanadi. Yangi logical separation `App\Domain` ostida beriladi:

- `App\Domain\Core\*`: user management, Judge Engine, task/submission control.
- `App\Domain\Learn\*`: course, lesson, learning activity, student workspace.
- `App\Domain\Insight\*`: analytics, diagnostics, recommendations, predictions.

Bosqichma-bosqich maqsad:

- Controllerlar domain service/facade'lar bilan gaplashadi.
- Eski service/model qatlamlari asta-sekin domain namespace ichiga ko'chadi.
- Platformalar orasidagi eventlar `analytics_logs` va notification pipeline orqali yuradi.

## 1. CoreLab

CoreLab - platformani boshqarish, coding assessment, xavfsizlik va monitoring markazi.

Asosiy auditoriya:

- `super_admin`
- `administrator`
- `methodist`
- `teacher`

CoreLab ichki modullari:

- User Management
- Organization Management
- Judge System
- AI API Settings
- Audit & Security
- Platform Analytics

### User Management

Funksiyalar:

- user CRUD
- role assign
- active/block/restore
- device/session history
- risk score
- bulk actions
- teacher assignment
- user status history
- profile va auth flow monitoring

Koddagi asosiy qismlar:

- `App\Http\Controllers\AdminLabController`
- `App\Services\AdminLab\AdminLabService`
- `App\Services\AdminLab\UserManagementService`
- `App\Services\UserActivityService`
- `App\Services\UserRiskService`
- `App\Models\User`
- `App\Models\Role`
- `App\Models\UserActivityLog`
- `App\Models\UserRiskScore`
- `App\Models\UserDevice`
- `App\Models\UserStatusHistory`

### Organization Management

Funksiyalar:

- groups
- departments uchun kengaytirish joyi
- teachers
- student flows
- enrollment overview
- kurs va guruh kesimida o'quvchilarni kuzatish

Koddagi asosiy qismlar:

- `App\Models\Group`
- `App\Models\Course`
- `App\Models\TeacherWorkload`
- `App\Services\TeacherWorkloadService`
- admin group/course views

### Judge System

Judge System oldingi `JudgeLab` funksiyalarini CoreLab ichida yuritadi.

Funksiyalar:

- coding task create
- test case create
- hidden/public tests
- Judge0 integration
- auto grading
- memory/time limits
- per-test result storage
- plagiarism check uchun keyingi bosqich arxitekturasi

Koddagi asosiy qismlar:

- `App\Http\Controllers\JudgeLabController`
- `App\Services\Judge0CodeExecutionService`
- `App\Services\JudgeLabGraderService`
- `App\Models\Task`
- `App\Models\TaskTestCase`
- `App\Models\Submission`
- `App\Models\SubmissionTestResult`

Judge0 xavfsiz bajarish sozlamalari va serverda Docker Compose orqali self-host qilish tartibi: `docs/JUDGE0_SAFE_EXECUTION.md`.

### AI API Settings

Funksiyalar:

- OpenAI API key mavjudligini tekshirish
- aktiv model va timeoutni ko'rsatish
- AI generation loglarini ko'rish
- input/output/total/cached token usage monitoring
- moderation/security status va human-in-the-loop izohlarini ko'rish

Koddagi asosiy qismlar:

- `App\Http\Controllers\AdminLabController::aiSettings`
- `resources/views/corelab/ai-settings/index.blade.php`
- `App\Models\AiTestGeneration`

### Audit & Security

Funksiyalar:

- login history
- suspicious activity
- device tracking
- failed login analytics
- risk monitoring
- inactive user detection
- block/unblock audit

Koddagi asosiy qismlar:

- `EnsureUserIsActive`
- `EnsureUserHasRole`
- `AdminMiddleware`
- `LoginRequest`
- `UserActivityService`
- `UserRiskService`
- `LoginAttempt`
- `UserDevice`

### Platform Analytics

Funksiyalar:

- total users
- active students
- coding success rate
- top teachers
- weak groups
- system health
- teacher workload
- risk distribution

Koddagi asosiy qismlar:

- `AdminDashboardService`
- `TeacherWorkloadService`
- `analytics_logs`
- dashboard Blade views

### CoreLab Frontend

UI uslubi:

- dark dashboard
- professional admin panel
- grafik va monitoring style
- zich, scan qilish oson bo'lgan operator interfeysi

Asosiy sahifalar:

- `/CoreLab/dashboard`
- `/CoreLab/users`
- `/CoreLab/groups`
- `/CoreLab/courses`
- `/CoreLab/tasks`
- `/CoreLab/submissions`
- `/CoreLab/risk-monitor`
- `/CoreLab/analytics`

## 2. LearnLab

LearnLab - student learning ecosystem. Bu platforma student uchun asosiy workspace bo'ladi va EduLab + CodeLab imkoniyatlarini bitta o'quv tajribasiga birlashtiradi.

Asosiy auditoriya:

- `student`

Ichki modullar:

- Course System
- Learning Flow
- Integrated Coding Practice
- Student Workspace
- Gamification

### Course System

Funksiyalar:

- courses
- modules
- lessons
- video/text/file lessons
- attachments
- bookmarks

### Learning Flow

Funksiyalar:

- continue learning
- lesson progress
- module completion
- course completion
- certificates

### Integrated Coding Practice

CodeLab LearnLab ichida ishlaydi.

Funksiyalar:

- coding lessons
- embedded code editor
- run code
- submit code
- instant feedback
- submission history

### Student Workspace

Funksiyalar:

- my courses
- my tasks
- my tests
- achievements
- streak system

### Gamification

Funksiyalar:

- XP
- rating
- leaderboard
- badges
- daily challenge

### LearnLab Frontend

UI uslubi:

- modern educational UI
- light theme
- clean cards
- smooth animations

Layout:

- sidebar
- top progress header
- course cards
- interactive lesson pages

Asosiy sahifalar:

- `/learnlab/dashboard`
- `/learnlab/courses`
- `/learnlab/lesson/{id}`
- `/learnlab/practice/{task}`
- `/learnlab/leaderboard`
- `/learnlab/profile`

Koddagi asosiy qismlar:

- `App\Http\Controllers\EduLab\CourseController`
- `App\Http\Controllers\EduLab\ModuleController`
- `App\Http\Controllers\EduLab\LessonController`
- `App\Http\Controllers\EduLab\DashboardController`
- `App\Services\EduLab\ProgressService`
- `App\Services\EduLab\StudentDashboardService`
- `App\Services\EduLab\TeacherDashboardService`
- `App\Http\Controllers\CodeLabController`
- `App\Services\CodeLab\SubmissionService`
- `resources/js/codelab/editor.js`
- `App\Models\Course`
- `App\Models\CourseModule`
- `App\Models\Lesson`
- `App\Models\LessonProgress`
- `App\Models\CodeSession`
- `App\Models\Submission`
- `App\Models\SubmissionResult`

### TestLab

TestLab InsightLab ichidagi testing va diagnostika modulidir.

Funksiyalar:

- test create
- question create
- single choice
- multiple choice
- true/false
- fill blank
- code output prediction
- code error finding
- auto grading
- diagnostic summary
- topic breakdown

Koddagi asosiy qismlar:

- `App\Http\Controllers\TestLabController`
- `App\Services\TestLabGraderService`
- `App\Models\TestLabTest`
- `App\Models\Question`
- `App\Models\Answer`
- `App\Models\StudentTestAttempt`
- `App\Models\StudentAnswer`

## 3. InsightLab

InsightLab - diagnostika, bilim tahlili va AI analytics platformasi. Bu platforma teacher, admin va methodist uchun muhim monitoring va qaror qabul qilish markazi bo'ladi.

Asosiy auditoriya:

- `teacher`
- `administrator`
- `methodist`
- `super_admin`

Ichki modullar:

- Testing System
- AI Test Generator
- Diagnostics
- Advanced Analytics
- AI Recommendations

### Testing System

TestLab InsightLab ichida ishlaydi.

Funksiyalar:

- quiz builder
- question bank
- attempts
- auto grading
- timer
- randomization

### AI Test Generator

Funksiyalar:

- teacher mavzu, daraja, savol soni, savol turi, til va qiyinlik balansini tanlaydi
- OpenAI Responses API structured output orqali test JSON generatsiya qiladi
- test draft holatda `tests`, `questions`, `answers` va `ai_test_generations` jadvallariga saqlanadi
- teacher anonim preview qiladi
- savollarni edit, regenerate yoki delete qiladi
- approve qilinganda test studentlarga ochiladi
- explanation, difficulty classifier, quality score va Bloom taxonomy tag saqlanadi

Koddagi asosiy qismlar:

- `App\Http\Controllers\InsightLab\AiTestGeneratorController`
- `App\Services\InsightLab\AiTestGeneratorService`
- `App\Models\AiTestGeneration`
- `resources/views/insightlab/ai-test-generator/*`

Qo'llanma: `docs/INSIGHTLAB_AI_TEST_GENERATOR.md`.

### Diagnostics

Funksiyalar:

- weak topics
- student performance
- learning gaps
- failure prediction

### Advanced Analytics

AnalyticLab InsightLab ichida ishlaydi.

Funksiyalar:

- learning analytics
- teacher efficiency
- group comparison
- course completion analytics
- risk prediction
- engagement tracking

### AI Recommendations

Keyingi bosqich:

- Student weak in loops -> recommend CodeLab task.
- Student inactive 7 days -> notify teacher.

Koddagi asosiy qismlar:

- `App\Http\Controllers\InsightLabController`
- `App\Domain\Insight\AnalyticsService`
- `App\Http\Controllers\TestLabController`
- `App\Services\TestLabGraderService`
- `App\Models\TestLabTest`
- `App\Models\Question`
- `App\Models\StudentTestAttempt`
- `App\Models\StudentAnswer`
- `App\Models\UserRiskScore`
- `App\Models\UserActivityLog`

### InsightLab Frontend

UI uslubi:

- analytics-heavy
- charts + heatmaps
- data visualization

Dashboard:

- performance trends
- weak topic analysis
- student heatmap
- engagement graphs

Asosiy sahifalar:

- `/insightlab/dashboard`
- `/insightlab/tests`
- `/insightlab/question-bank`
- `/insightlab/student-analytics`
- `/insightlab/group-analytics`
- `/insightlab/predictions`

## Rollar

- `super_admin`: butun ekotizim, CoreLab va LearnLab ustidan to'liq nazorat.
- `administrator`: CoreLab boshqaruvi, user/role/group/course monitoring.
- `teacher`: EduLab kontent boshqaruvi, Judge task va TestLab testlari.
- `student`: LearnLab o'qish jarayoni, coding practice, TestLab diagnostika va gamification.

## Tanlangan Texnik Stack

- Backend: Laravel 12.
- Database: MySQL.
- Frontend: Blade + Tailwind CSS + Alpine.js.
- Auth: Laravel Breeze.
- Code editor: CodeMirror.
- Code execution: Judge0 API.
- Test runner: PHPUnit.
- Submission storage: `Run` oddiy sandbox natijasini, `Submit` esa test case bo'yicha baholangan natijani `submissions` jadvaliga yozadi.
- Draft storage: `code_sessions` editorning oxirgi draft holatini saqlaydi.

## Route Guruhlari

- `/dashboard`: foydalanuvchi roliga qarab tegishli dashboardga yo'naltiradi.
- `/learnlab/*`: student learning workspace.
- `/insightlab/*`: diagnostics, testing va analytics workspace.
- `/admin/*`: CoreLab boshqaruv va monitoring qismi.
- `/teacher/*`: teacher workspace, EduLab, CodeLab, Judge System va TestLab.
- `/student/*`: student workspace, EduLab, CodeLab va TestLab.
- `/codelab/*`: CodeLab tasks, editor, run, submit, submissions, leaderboard.
- `/edulab/*`: EduLab courses, modules, lessons, progress, analytics.
- `/methodist/*`: metodist/super admin boshqaruvi.

## Asosiy Jadvallar

CoreLab:

- `users`: name, login/email, password, status va role metadata.
- `roles`: role katalogi.
- `role_user`: user va role many-to-many bog'lanishi.
- `groups`: o'quv guruhlari.
- `group_user`: student va group bog'lanishi.
- `user_activity_logs`: user action, platform, route va IP loglari.
- `user_devices`: device/session kuzatuvi.
- `user_risk_scores`: risk score, level va sabablar.
- `user_status_histories`: block/unblock/restore tarixi.
- `teacher_workloads`: teacher yuklamasi va monitoring.

Judge System:

- `tasks`: coding masalalar.
- `test_cases`: public/hidden testlar, input/output va ball.
- `submissions`: yuborilgan kod, status, ball, urinish raqami, time/memory.
- `submission_test_results`: har bir test case bo'yicha status, output va ball.
- `submission_results`: umumiy submission natijasi uchun qo'shimcha xarita.

EduLab:

- `courses`: kurslar, teacher_id va status.
- `modules`: kurs ichidagi modullar.
- `lessons`: dars kontenti, video URL, tartib va learning field'lar.
- `lesson_progress`: talabaning dars bo'yicha progressi.
- `badges`: yutuq/badge katalogi.
- `platform_notifications`: platforma xabarnomalari.
- `analytics_logs`: course, lesson, task, test va user action loglari.

TestLab:

- `tests`: test nomi, mavzu, vaqt limiti, qayta topshirish ruxsati.
- `questions`: savol turi, mavzu, matn, kod parchasi va ball.
- `answers`: variantlar va to'g'ri javob belgisi.
- `student_test_attempts`: talaba urinishlari, umumiy ball va diagnostika.
- `student_answers`: har bir savol bo'yicha talaba javobi va bahosi.

CodeLab:

- `code_sessions`: talabaning oxirgi draft kodi.
- `submissions`: run/submit natijalari va task bog'lanishi.

Moslik izohi:

- Role uchun loyiha `role_user` many-to-many bog'lanishini ishlatadi, lekin `users.role_id` primary role maydoni ham bor.
- Kod matni uchun loyiha `source_code` maydonini ishlatadi, lekin xaritadagi `code` maydoni ham bor.
- Execution metrikalari uchun `time/memory` maydonlari bilan birga `execution_time/memory_used` alias maydonlari ham bor.

## Judge System Baholash Algoritmi

1. Teacher/CoreLab orqali coding task yaratadi.
2. Teacher masalaga public va hidden test case'lar qo'shadi.
3. Talaba CodeLab editorida kod yozadi.
4. `Submit` bosilganda kod task test case'lari bilan Judge0 sandbox xizmatiga yuboriladi.
5. Judge0 qaytargan output `expected_output` bilan normalizatsiya qilingan holda solishtiriladi.
6. Har bir test natijasi `submission_test_results` jadvaliga yoziladi.
7. Umumiy status, ball, maksimal ball, o'tgan testlar soni va urinish raqami `submissions` jadvalida saqlanadi.
8. Student natijani CodeLab'da, teacher esa CoreLab/Judge System monitoringida ko'radi.

Qo'llab-quvvatlanadigan statuslar:

- Accepted
- Wrong Answer
- Compilation Error
- Syntax Error
- Runtime Error
- Time Limit Exceeded
- Memory Limit Exceeded

## TestLab Baholash Algoritmi

1. Teacher EduLab/TestLab orqali test yaratadi.
2. Teacher savol va javob variantlarini qo'shadi.
3. Talaba `/student/tests` sahifasidan testni tanlaydi.
4. Talaba test savollariga javob beradi.
5. Tizim single choice, multiple choice, true/false, fill blank, code output prediction va code error finding savollarini avtomatik tekshiradi.
6. Har bir javob `student_answers` jadvaliga yoziladi.
7. Umumiy natija `student_test_attempts` jadvalida saqlanadi.
8. Mavzu kesimidagi xatolar `topic_breakdown` va `diagnostic_summary` maydonlarida saqlanadi.
9. Talaba natija va tavsiyalarni ko'radi.

## Implementatsiya Holati

Qilingan:

- Laravel Breeze auth: register, login, logout, password reset, profile.
- Role/status poydevori.
- Active user middleware.
- Role middleware.
- Dashboard redirect.
- CoreLab uchun AdminLab CRUD, risk, audit, teacher intelligence va monitoring.
- Judge System uchun task, test case, Judge0 integration va auto grading.
- EduLab uchun course/module/lesson/enrollment/progress flow.
- TestLab uchun test/question/answer/attempt/diagnostics flow.
- CodeLab uchun editor, save, run, submit, submissions, leaderboard, topics.
- Feature testlar: auth, role access, admin CRUD, CodeLab, JudgeLab, TestLab, platform structure.

## Keyingi 10 Ta Strategik Ish

1. `AdminLabController`ni bo'lish:
   CoreLab ichidagi dashboard, users, organization, judge monitoring va analytics mas'uliyatlarini alohida controller/service qatlamlariga ajratish.

2. Platforma namespace:
   `CoreLab/*`, `LearnLab/*`, `InsightLab/*` route, controller, view va domain service qatlamlarini bosqichma-bosqich ajratish.

3. Unified dashboard architecture:
   CoreLab, LearnLab va InsightLab dashboardlari bitta umumiy card/chart/widget contract bilan ishlashi.

4. LearnLab lesson flow'ni tugatish:
   continue learning, lesson status, module completion, course completion, certificate va bookmark oqimlarini to'liq yopish.

5. Embedded Monaco editor:
   LearnLab practice sahifalarida professional editor, language mode, theme, diagnostics va shortcutlar.

6. Judge0 async queue:
   Code execution requestlarini queue job orqali yuborish, polling/webhook bilan natijani olish, timeout va retry policy qo'shish.

7. Analytics real metric:
   InsightLab dashboardlarini demo hisob-kitoblardan real event stream, attempts, submissions, progress va activity loglarga o'tkazish.

8. Notification system:
   assignment, deadline, inactive warning va teacher alert notification pipeline.

9. Gamification system:
   XP, rating, leaderboard, badges, daily challenge va streak hisob-kitoblarini model/service darajasida ajratish.

10. Realtime progress updates:
    Laravel Reverb/WebSocket orqali lesson progress, judge result, notification va dashboard metric yangilanishlarini real-time qilish.

## Strategik Yutuq

DasturLab oddiy LMS emas. U Learning + Coding + Analytics ecosystem sifatida qurilmoqda.

To'g'ri yig'ilsa:

- universitet
- IT academy
- coding school
- corporate training

uchun tayyor SaaS platformaga aylanishi mumkin.
