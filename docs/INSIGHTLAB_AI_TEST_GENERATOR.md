# InsightLab AI Test Generator

InsightLab AI Test Generator teacher kiritgan mavzu, daraja, savollar soni, savol turi, til va qiyinlik balansidan AI test draft yaratadi. Modul OpenAI Responses API `text.format` JSON Schema structured output usulidan foydalanadi, shuning uchun javob Laravel bazasiga saqlashga mos qat'iy strukturada keladi.

Modul 3 platforma orasida quyidagicha joylashadi:

- CoreLab: AI API settings, API key status, token usage, generation logs, moderation/security monitoring.
- LearnLab: student approved testni ishlaydi, natijani ko'radi, weak topic bo'yicha tavsiya qilingan dars yoki task oladi.
- InsightLab: AI test generator, teacher review, analytics, weak topic analysis.

## Flow

1. Teacher `/insightlab/ai-test-generator` sahifasida mavzu kiritadi.
2. Daraja tanlanadi: Junior, Middle yoki Senior.
3. Savollar soni tanlanadi: 10, 20 yoki 30.
4. Savol turi tanlanadi: single choice, multiple choice yoki true/false.
5. Til va qiyinlik balansi tanlanadi.
6. OpenAI structured JSON qaytaradi.
7. Laravel `tests`, `questions`, `answers` va `ai_test_generations` jadvallariga draft saqlaydi.
8. Teacher anonim preview qiladi, savolni edit/regenerate/delete qiladi.
9. Approve qilinganda test `is_active=true` bo'lib studentlarga ochiladi.

## Environment

```env
OPENAI_API_KEY=your-openai-api-key
OPENAI_MODEL=gpt-5.5
OPENAI_TIMEOUT=60
```

`config/services.php` eski nomlarni ham qo'llab-quvvatlaydi:

```env
OPEN_AI_TOKEN=your-openai-api-key
open_ai_token=your-openai-api-key
```

Sozlamadan keyin:

```bash
php artisan config:clear
```

## Daraja Mezoni

- Junior: oddiy nazariya, terminlar, sintaksis va asosiy tushunchalar.
- Middle: amaliy vaziyatlar, kod natijasini topish, best practice va xatoni aniqlash.
- Senior: arxitektura, performance, security, scalability, design decision va real project scenario.

## Database

`ai_test_generations`:

- `teacher_id`
- `test_id`
- `topic`
- `level`
- `language`
- `question_count`
- `question_type`
- `difficulty_balance`
- `status`: draft, reviewed, approved, rejected
- `prompt`
- `raw_response`
- `model`
- `response_id`
- `input_tokens`
- `output_tokens`
- `total_tokens`
- `cached_tokens`
- `moderation_status`
- `security_notes`
- `error_message`

`tests` qo'shimcha maydonlari:

- `source`: manual yoki ai
- `level`
- `status`: draft, reviewed, approved

`questions` qo'shimcha maydonlari:

- `difficulty`
- `explanation`
- `ai_generated`
- `quality_score`
- `bloom_taxonomy`

## OpenAI Structured Output

Modul modeldan `title`, `description` va `questions[]` obyektlarini JSON Schema orqali so'raydi. Har bir savolda `question_text`, `type`, `difficulty`, `explanation`, `quality_score`, `bloom_taxonomy` va `answers[]` bor. OpenAI refusals yoki noto'g'ri JSON holatlari foydalanuvchiga xato sifatida qaytariladi.
