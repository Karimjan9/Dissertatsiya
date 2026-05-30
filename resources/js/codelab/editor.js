const monacoLanguages = {
    cpp: 'cpp',
    javascript: 'javascript',
    php: 'php',
    python: 'python',
};

let monacoPromise = null;

function loadMonaco() {
    if (window.monaco) {
        return Promise.resolve(window.monaco);
    }

    if (monacoPromise) {
        return monacoPromise;
    }

    monacoPromise = new Promise((resolve, reject) => {
        const existing = document.querySelector('script[data-monaco-loader]');

        if (existing) {
            existing.addEventListener('load', () => {
                window.require.config({ paths: { vs: 'https://cdn.jsdelivr.net/npm/monaco-editor@0.52.2/min/vs' } });
                window.require(['vs/editor/editor.main'], () => resolve(window.monaco));
            });
            existing.addEventListener('error', reject);
            return;
        }

        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/monaco-editor@0.52.2/min/vs/loader.js';
        script.async = true;
        script.dataset.monacoLoader = 'true';
        script.onload = () => {
            window.require.config({ paths: { vs: 'https://cdn.jsdelivr.net/npm/monaco-editor@0.52.2/min/vs' } });
            window.require(['vs/editor/editor.main'], () => resolve(window.monaco));
        };
        script.onerror = reject;
        document.head.appendChild(script);
    });

    return monacoPromise;
}

document.addEventListener('alpine:init', () => {
    window.Alpine.data('codeLabEditor', (config) => ({
        compileOutput: config.compileOutput || '',
        editor: null,
        fallback: null,
        language: config.language || 'javascript',
        lessonKey: config.lessonKey || 'general',
        memory: null,
        output: config.stdout || '',
        runUrl: config.runUrl,
        running: false,
        saveUrl: config.saveUrl,
        saving: false,
        score: null,
        maxScore: null,
        sourceCode: config.sourceCode || '',
        status: config.status || 'Ready',
        stderr: config.stderr || '',
        stdin: config.stdin || '',
        submitUrl: config.submitUrl,
        submitting: false,
        judgeResults: [],
        time: null,

        get displayOutput() {
            return this.output || this.stderr || this.compileOutput || 'Natija shu yerda chiqadi.';
        },

        get meta() {
            const parts = [];

            if (this.time) {
                parts.push(`${this.time}s`);
            }

            if (this.memory) {
                parts.push(`${this.memory} KB`);
            }

            return parts.join(' / ');
        },

        get scoreLabel() {
            if (this.score === null || this.maxScore === null) {
                return '';
            }

            return `${this.score}/${this.maxScore} ball`;
        },

        init() {
            this.mountEditor();

            this.$watch('language', () => {
                this.setLanguage();
            });
        },

        async mountEditor() {
            try {
                const monaco = await loadMonaco();

                this.editor = monaco.editor.create(this.$refs.editor, {
                    automaticLayout: true,
                    fontFamily: 'JetBrains Mono, Consolas, monospace',
                    fontSize: 14,
                    language: monacoLanguages[this.language] || 'javascript',
                    minimap: { enabled: false },
                    model: monaco.editor.createModel(this.sourceCode, monacoLanguages[this.language] || 'javascript'),
                    padding: { top: 18, bottom: 18 },
                    roundedSelection: true,
                    scrollBeyondLastLine: false,
                    theme: 'vs-dark',
                    wordWrap: 'on',
                });

                this.editor.onDidChangeModelContent(() => {
                    this.sourceCode = this.editor.getValue();
                });
            } catch (error) {
                this.mountFallback();
            }
        },

        mountFallback() {
            this.$refs.editor.innerHTML = '';
            this.fallback = document.createElement('textarea');
            this.fallback.className = 'h-full w-full resize-none border-0 bg-slate-950 p-4 font-mono text-sm text-slate-100 focus:ring-0';
            this.fallback.value = this.sourceCode;
            this.fallback.addEventListener('input', () => {
                this.sourceCode = this.fallback.value;
            });
            this.$refs.editor.appendChild(this.fallback);
            this.status = 'Monaco fallback';
        },

        setLanguage() {
            if (this.editor && window.monaco) {
                const model = this.editor.getModel();
                window.monaco.editor.setModelLanguage(model, monacoLanguages[this.language] || 'javascript');
            }
        },

        payload() {
            return {
                lesson_key: this.lessonKey,
                language: this.language,
                source_code: this.sourceCode,
                stdin: this.stdin,
            };
        },

        async save() {
            this.saving = true;
            this.status = 'Saving...';

            try {
                await window.axios.post(this.saveUrl, this.payload());
                this.status = 'Saved';
            } catch (error) {
                this.status = 'Save failed';
                this.stderr = error.response?.data?.message || error.message;
            } finally {
                this.saving = false;
            }
        },

        async run() {
            this.running = true;
            this.status = 'Running...';
            this.output = '';
            this.stderr = '';
            this.compileOutput = '';
            this.time = null;
            this.memory = null;

            try {
                const response = await window.axios.post(this.runUrl, this.payload());
                const result = response.data.result;

                this.status = result.status || 'Finished';
                this.output = result.stdout || '';
                this.stderr = result.stderr || '';
                this.compileOutput = result.compile_output || result.message || '';
                this.time = result.time || null;
                this.memory = result.memory || null;
            } catch (error) {
                this.status = 'Run failed';
                this.stderr = error.response?.data?.message || error.message;
            } finally {
                this.running = false;
            }
        },

        async submit() {
            if (!this.submitUrl) {
                return;
            }

            this.submitting = true;
            this.status = 'Checking...';
            this.judgeResults = [];
            this.score = null;
            this.maxScore = null;

            try {
                const response = await window.axios.post(this.submitUrl, this.payload());
                const submission = response.data.submission;

                this.status = submission.status || 'Checked';
                this.score = submission.score;
                this.maxScore = submission.max_score;
                this.judgeResults = response.data.results || [];
                this.output = `${submission.passed_tests}/${submission.total_tests} tests passed. Runtime: ${submission.time || '-'}s. Memory: ${submission.memory || '-'} KB.`;
                this.stderr = '';
                this.compileOutput = '';
                this.time = submission.time || null;
                this.memory = submission.memory || null;
            } catch (error) {
                this.status = 'Check failed';
                this.stderr = error.response?.data?.message || error.message;
            } finally {
                this.submitting = false;
            }
        },
    }));
});
