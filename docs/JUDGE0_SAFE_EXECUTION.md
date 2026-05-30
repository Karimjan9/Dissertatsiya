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
