# DasturLab Blueprint

DasturLab 6 ta platformadan iborat Laravel majmuasi sifatida quriladi:

- AdminLab: foydalanuvchi, rol, guruh, kurs va tizim sozlamalarini boshqarish.
- EduLab: kurs, modul, dars, nazariy kontent va talaba progressi.
- CodeLab: brauzer ichida kod yozish, ishga tushirish va natijani saqlash.
- JudgeLab: masalalar, test case, submission va avtomatik baholash.
- TestLab: mini-test, diagnostika, savollar va natijalar.
- AnalyticLab: monitoring, qiyin mavzular, progress va hisobotlar.

## Rollar

- `super_admin`: super admin yoki metodist.
- `administrator`: AdminLab boshqaruvi.
- `teacher`: kurs, dars, topshiriq va testlarni boshqaradi.
- `student`: kurslarni o'qiydi, kod yozadi, masala va test topshiradi.

## Tanlangan Texnik Stack

- Backend: Laravel.
- Database: MySQL.
- Frontend: Blade + Alpine.js. Vue/React keyin alohida SPA zarurati tug'ilsa qo'shiladi.
- Code editor: CodeMirror. Monaco Editor kuchli, lekin hozirgi MVP uchun og'irroq.
- Code execution: Judge0 API. Laravel kodni lokal bajarish o'rniga sandbox servisga yuboradi.
- Submission storage: `Run` oddiy sandbox natijasini, `Submit` esa test case bo'yicha baholangan natijani `submissions` jadvaliga yozadi. `code_sessions` oxirgi draft kod uchun ishlatiladi.

Judge0 xavfsiz bajarish sozlamalari: `docs/JUDGE0_SAFE_EXECUTION.md`.

## Route Guruhlari

- `/dashboard`: foydalanuvchi roliga qarab tegishli dashboardga yo'naltiradi.
- `/admin/*`: AdminLab, `administrator` va `super_admin`.
- `/teacher/*`: o'qituvchi EduLab/CodeLab, `teacher` va `super_admin`.
- `/student/*`: talaba EduLab/CodeLab, `student`.
- `/student/code-lab`: umumiy CodeLab editor.
- `/student/tasks`: masalalar ro'yxati.
- `/student/tasks/{task_id}/solve`: masala yechish editori.
- `/student/submissions`: talabaning saqlangan va yuborilgan kodlari.
- `/student/results`: umumiy natijalar.
- `/student/progress`: progress.
- `/student/rating`: reyting.
- `/methodist/*`: super admin/metodist boshqaruvi, `super_admin`.

## Asosiy Jadvallar

1-bosqich:

- `users`: name, email, password, status.
- `roles`: name, label.
- `role_user`: user va role bog'lanishi.

2-bosqich:

- `groups`: guruhlar.
- `group_user`: talabani guruhga biriktirish.
- `courses`: kurslar.
- `course_teacher`: kursni o'qituvchiga biriktirish.
- `modules`: kurs ichidagi modullar.
- `lessons`: modul ichidagi mavzular.
- `lesson_contents`: matn, video, rasm, diagramma, kod namunasi.
- `lesson_progress`: o'qildi/o'qilmadi, foiz, oxirgi aktivlik.

3-bosqich:

- `programming_languages`: CodeLab va JudgeLab tillari.
- `code_sessions`: talabaning saqlangan kodi.
- `tasks`: JudgeLab masalalari.
- `test_cases`: JudgeLab test case'lari, ochiq/yashirin testlar va ball.
- `submissions`: yuborilgan kod, umumiy status, ball va urinish raqami.
- `submission_test_results`: har bir test case bo'yicha status, output va ball.
- `learning_events`: AnalyticLab uchun aktivlik oqimi.

4-bosqich TestLab:

- `tests`: test nomi, mavzu, vaqt limiti, qayta topshirish ruxsati.
- `questions`: savol turi, mavzu, matn, kod parchasi va ball.
- `answers`: variantlar va to'g'ri javob belgisi.
- `student_test_attempts`: talaba urinishlari, umumiy ball va diagnostika.
- `student_answers`: har bir savol bo'yicha talaba javobi va bahosi.

5-bosqich platforma bazaviy xaritasi:

- `groups`: o'quv guruhlari.
- `group_user`: talaba va guruh bog'lanishi.
- `courses`: kurslar, teacher_id va status.
- `modules`: kurs ichidagi modullar.
- `lessons`: dars kontenti, video URL va tartib raqami.
- `lesson_progress`: talabaning dars bo'yicha progressi.
- `badges`: yutuq/badge katalogi.
- `notifications`: platforma xabarnomalari.
- `analytics_logs`: user action, course, lesson, task, test va qiymat loglari.
- `submission_results`: submission umumiy natijasi.

Moslik izohi:

- Role uchun loyiha `role_user` many-to-many bog'lanishini ishlatadi, lekin `users.role_id` primary role maydoni ham qo'shildi.
- Kod matni uchun loyiha `source_code` maydonini ishlatadi, lekin xaritadagi `code` maydoni ham qo'shildi.
- Execution metrikalari uchun `time/memory` maydonlari bilan birga `execution_time/memory_used` alias maydonlari ham bor.

## JudgeLab Baholash Algoritmi

1. Talaba `/student/tasks/{task_id}/solve` sahifasida kod yozadi.
2. `Submit` bosilganda kod `/student/tasks/{task_id}/submit` endpointiga yuboriladi.
3. Tizim masalaga tegishli barcha `test_cases` yozuvlarini oladi.
4. Har bir test case input sifatida Judge0 sandbox xizmatiga yuboriladi.
5. Judge0 qaytargan output `expected_output` bilan normalizatsiya qilingan holda solishtiriladi.
6. Har bir test natijasi `submission_test_results` jadvaliga yoziladi.
7. Umumiy status, ball, maksimal ball, o'tgan testlar soni va urinish raqami `submissions` jadvalida saqlanadi.
8. Student va teacher natijani `submissions` orqali ko'radi.

Qo'llab-quvvatlanadigan statuslar:

- Accepted
- Wrong Answer
- Compilation Error
- Syntax Error
- Runtime Error
- Time Limit Exceeded
- Memory Limit Exceeded

## TestLab Baholash Algoritmi

1. O'qituvchi `/teacher/tests` sahifasida test yaratadi.
2. O'qituvchi `/teacher/questions/create` sahifasida savol va javob variantlarini qo'shadi.
3. Talaba `/student/tests` sahifasidan testni tanlaydi.
4. Talaba `/student/tests/{test_id}` sahifasida javob beradi.
5. Tizim single choice, multiple choice, true/false, fill blank, code output prediction va code error finding savollarini avtomatik tekshiradi.
6. Har bir javob `student_answers` jadvaliga yoziladi.
7. Umumiy natija `student_test_attempts` jadvalida saqlanadi.
8. Mavzu kesimidagi xatolar `topic_breakdown` va `diagnostic_summary` maydonlarida saqlanadi.
9. Talaba `/student/test-results` sahifasida natija va tavsiyalarni ko'radi.

## 1-Bosqich Implementatsiya

- Breeze auth: register, login, logout, password reset, profile.
- Role/status poydevori.
- Active user middleware.
- Role middleware.
- Dashboard redirect.
- AdminLab, EduLab, CodeLab uchun route va sahifa skeleti.

Keyingi amaliy ish: AdminLab CRUD va EduLab kurs/mavzu migratsiyalarini qo'shish.
