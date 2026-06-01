# Judge0 Safe Execution

CodeLab foydalanuvchi kodini Laravel serverida ishga tushirmaydi. Kod `Judge0` sandbox xizmatiga yuboriladi va natija API orqali qaytadi.

## Local Self-host

`.env`:

```env
CODE_EXECUTION_DRIVER=judge0
JUDGE0_BASE_URL=http://localhost:2358
JUDGE0_API_KEY=
CODELAB_MAX_SOURCE_CODE_LENGTH=20000
CODELAB_MAX_STDIN_LENGTH=10000
```

Judge0 containerlari ishga tushgandan keyin CodeLab `Run` tugmasi `/student/codelab/run` endpointiga so'rov yuboradi.

## Serverda Docker Orqali Ishlatish

Production yoki VPS serverda Judge0 ni alohida Docker Compose stack sifatida ishlatish tavsiya qilinadi. Bu holatda `JUDGE0_API_KEY` shart emas, chunki Laravel o'zingizning Judge0 API endpointingizga ulanadi.

Minimal server talablari:

- Linux VPS yoki dedicated server.
- Docker Engine va Docker Compose plugin.
- Laravel ilovasi Judge0 API portiga tarmoq orqali kira olishi.
- Kod bajarish CPU/RAM ishlatgani uchun resursni foydalanuvchilar soniga qarab oshirish.

Umumiy ishga tushirish tartibi:

```bash
wget https://github.com/judge0/judge0/releases/download/v1.13.1/judge0-v1.13.1.zip
unzip judge0-v1.13.1.zip
cd judge0-v1.13.1
docker compose up -d db redis
sleep 10
docker compose up -d
```

Judge0 shu serverning o'zida Laravel bilan birga turgan bo'lsa:

```env
CODE_EXECUTION_DRIVER=judge0
JUDGE0_BASE_URL=http://127.0.0.1:2358
JUDGE0_API_KEY=
JUDGE0_RAPIDAPI_HOST=
JUDGE0_TIMEOUT=20
```

Laravel boshqa serverda, Judge0 esa alohida serverda turgan bo'lsa:

```env
CODE_EXECUTION_DRIVER=judge0
JUDGE0_BASE_URL=http://JUDGE0_SERVER_IP:2358
JUDGE0_API_KEY=
JUDGE0_RAPIDAPI_HOST=
JUDGE0_TIMEOUT=20
```

Sozlamani o'zgartirgandan keyin Laravel config cache tozalanadi:

```bash
php artisan config:clear
```

Tekshirish uchun:

```bash
curl http://127.0.0.1:2358/languages
```

Xavfsizlik uchun Judge0 `2358` portini internetga ochib qo'ymaslik yaxshiroq. Uni faqat Laravel serveri ko'ra oladigan private network, firewall yoki reverse proxy orqali cheklash kerak. Agar public domain orqali ochilsa, HTTPS va access control qo'yiladi.

## Hosted API

RapidAPI yoki boshqa hosted Judge0 ishlatilsa:

```env
JUDGE0_BASE_URL=https://judge0-ce.p.rapidapi.com
JUDGE0_API_KEY=your-api-key
JUDGE0_RAPIDAPI_HOST=judge0-ce.p.rapidapi.com
```

## Security Notes

- Laravel hech qachon foydalanuvchi kodini `shell_exec`, `exec`, `proc_open` yoki PHP CLI orqali bajarmaydi.
- Kod uzunligi `CODELAB_MAX_SOURCE_CODE_LENGTH` bilan cheklanadi.
- Input uzunligi `CODELAB_MAX_STDIN_LENGTH` bilan cheklanadi.
- Har bir Run/Submit natijasi `submissions` jadvalida saqlanadi.
- Submit vaqtida har bir test case natijasi `submission_test_results` jadvalida saqlanadi.
- `code_sessions` faqat editorning oxirgi draft holatini tiklash uchun ishlatiladi.
