<?php

namespace App\Services\InsightLab;

use App\Models\AiTestGeneration;
use App\Models\Question;
use App\Models\TestLabTest;
use App\Models\User;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class AiTestGeneratorService
{
    /**
     * @param array{topic:string,level:string,language:string,question_count:int,question_type:string,difficulty_balance:string} $data
     */
    public function generate(User $teacher, array $data): AiTestGeneration
    {
        $prompt = $this->buildPrompt($data);
        $generation = AiTestGeneration::query()->create([
            'teacher_id' => $teacher->id,
            'topic' => $data['topic'],
            'level' => $data['level'],
            'language' => $data['language'],
            'question_count' => $data['question_count'],
            'question_type' => $data['question_type'],
            'difficulty_balance' => $data['difficulty_balance'],
            'status' => AiTestGeneration::STATUS_DRAFT,
            'model' => config('services.openai.model', 'gpt-5.5'),
            'moderation_status' => 'human_review_required',
            'security_notes' => 'AI test studentlarga teacher approve qilmaguncha ochilmaydi.',
            'prompt' => $prompt,
        ]);

        try {
            $result = $this->requestStructuredTest($prompt, (int) $data['question_count'], $data['question_type']);
        } catch (RuntimeException $exception) {
            $generation->update([
                'status' => AiTestGeneration::STATUS_REJECTED,
                'error_message' => $exception->getMessage(),
            ]);

            throw $exception;
        }

        $response = $result['data'];

        return DB::transaction(function () use ($data, $generation, $response, $result) {
            $test = TestLabTest::query()->create([
                'title' => data_get($response, 'title') ?: "{$data['topic']} {$data['level']} test",
                'source' => 'ai',
                'level' => $data['level'],
                'status' => 'draft',
                'description' => data_get($response, 'description'),
                'topic' => $data['topic'],
                'duration_minutes' => $this->durationFor((int) $data['question_count']),
                'duration' => $this->durationFor((int) $data['question_count']),
                'retry_allowed' => true,
                'is_active' => false,
            ]);

            $generation->update([
                'test_id' => $test->id,
                'status' => AiTestGeneration::STATUS_DRAFT,
                'raw_response' => $response,
                ...$this->usageFields($result['body']),
            ]);

            $this->storeQuestions($test, Arr::wrap(data_get($response, 'questions')));
            $this->refreshTotalScore($test);

            return $generation->load('test.questions.answers');
        });
    }

    public function regenerateQuestion(AiTestGeneration $generation, Question $question): Question
    {
        $prompt = $this->buildSingleQuestionPrompt($generation, $question);
        $result = $this->requestStructuredTest($prompt, 1, $generation->question_type);
        $response = $result['data'];
        $questionData = data_get($response, 'questions.0');

        if (! is_array($questionData)) {
            throw new RuntimeException('OpenAI javobida savol topilmadi.');
        }

        return DB::transaction(function () use ($generation, $question, $response, $questionData) {
            $this->replaceQuestion($question, $questionData);

            $rawResponse = $generation->raw_response ?? [];
            $rawResponse['last_regenerated_question'] = $response;
            $generation->update([
                'raw_response' => $rawResponse,
                'status' => AiTestGeneration::STATUS_REVIEWED,
                ...$this->usageFields($result['body'], $generation),
            ]);

            $this->refreshTotalScore($question->test);

            return $question->fresh('answers');
        });
    }

    public function approve(AiTestGeneration $generation): void
    {
        DB::transaction(function () use ($generation) {
            $generation->test?->update([
                'status' => 'approved',
                'is_active' => true,
            ]);

            $generation->update([
                'status' => AiTestGeneration::STATUS_APPROVED,
            ]);
        });
    }

    /**
     * @param array<int, array<string, mixed>> $questions
     */
    private function storeQuestions(TestLabTest $test, array $questions): void
    {
        foreach ($questions as $index => $questionData) {
            if (! is_array($questionData)) {
                continue;
            }

            $question = $test->questions()->create([
                'type' => $this->normalizeType(data_get($questionData, 'type')),
                'difficulty' => data_get($questionData, 'difficulty'),
                'topic' => data_get($questionData, 'topic') ?: $test->topic,
                'question_text' => data_get($questionData, 'question_text'),
                'code_snippet' => data_get($questionData, 'code_snippet'),
                'explanation' => data_get($questionData, 'explanation'),
                'ai_generated' => true,
                'quality_score' => min(100, max(1, (int) data_get($questionData, 'quality_score', 80))),
                'bloom_taxonomy' => data_get($questionData, 'bloom_taxonomy'),
                'points' => $this->pointsFor(data_get($questionData, 'difficulty')),
                'position' => $index + 1,
            ]);

            $this->storeAnswers($question, Arr::wrap(data_get($questionData, 'answers')));
        }
    }

    /**
     * @param array<int, array<string, mixed>> $answers
     */
    private function storeAnswers(Question $question, array $answers): void
    {
        foreach ($answers as $index => $answerData) {
            if (! is_array($answerData) || blank(data_get($answerData, 'answer_text'))) {
                continue;
            }

            $question->answers()->create([
                'answer_text' => data_get($answerData, 'answer_text'),
                'is_correct' => (bool) data_get($answerData, 'is_correct'),
                'position' => $index + 1,
            ]);
        }
    }

    /**
     * @param array<string, mixed> $questionData
     */
    private function replaceQuestion(Question $question, array $questionData): void
    {
        $question->update([
            'type' => $this->normalizeType(data_get($questionData, 'type')),
            'difficulty' => data_get($questionData, 'difficulty'),
            'topic' => data_get($questionData, 'topic') ?: $question->topic,
            'question_text' => data_get($questionData, 'question_text'),
            'code_snippet' => data_get($questionData, 'code_snippet'),
            'explanation' => data_get($questionData, 'explanation'),
            'ai_generated' => true,
            'quality_score' => min(100, max(1, (int) data_get($questionData, 'quality_score', 80))),
            'bloom_taxonomy' => data_get($questionData, 'bloom_taxonomy'),
            'points' => $this->pointsFor(data_get($questionData, 'difficulty')),
        ]);

        $question->answers()->delete();
        $this->storeAnswers($question, Arr::wrap(data_get($questionData, 'answers')));
    }

    /**
     * @return array{data: array<string, mixed>, body: array<string, mixed>}
     */
    private function requestStructuredTest(string $prompt, int $questionCount, string $questionType): array
    {
        $apiKey = config('services.openai.api_key');

        if (! $apiKey) {
            throw new RuntimeException('OPENAI_API_KEY sozlanmagan.');
        }

        try {
            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->asJson()
                ->timeout((int) config('services.openai.timeout', 60))
                ->post('https://api.openai.com/v1/responses', [
                    'model' => config('services.openai.model', 'gpt-4o-mini'),
                    'input' => [
                        [
                            'role' => 'system',
                            'content' => 'You generate safe, curriculum-ready assessment tests. Return only valid data matching the schema.',
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt,
                        ],
                    ],
                    'text' => [
                        'format' => [
                            'type' => 'json_schema',
                            'name' => 'insightlab_ai_test',
                            'strict' => true,
                            'schema' => $this->schema($questionCount, $questionType),
                        ],
                    ],
                ])
                ->throw();
        } catch (RequestException $exception) {
            $message = data_get($exception->response?->json(), 'error.message', $exception->getMessage());

            throw new RuntimeException("OpenAI API xatosi: {$message}", previous: $exception);
        }

        $body = $response->json();
        $text = $this->extractOutputText($body);
        $decoded = json_decode($text, true);

        if (! is_array($decoded)) {
            throw new RuntimeException('OpenAI JSON javobini o\'qib bo\'lmadi.');
        }

        if (count(Arr::wrap(data_get($decoded, 'questions'))) !== $questionCount) {
            throw new RuntimeException("OpenAI {$questionCount} ta savol qaytarmadi.");
        }

        return [
            'data' => $decoded,
            'body' => $body,
        ];
    }

    private function extractOutputText(array $body): string
    {
        if (is_string(data_get($body, 'output_text'))) {
            return data_get($body, 'output_text');
        }

        foreach (Arr::wrap(data_get($body, 'output')) as $output) {
            foreach (Arr::wrap(data_get($output, 'content')) as $content) {
                if (data_get($content, 'type') === 'refusal') {
                    throw new RuntimeException('OpenAI so\'rovni rad etdi: '.data_get($content, 'refusal'));
                }

                if (is_string(data_get($content, 'text'))) {
                    return data_get($content, 'text');
                }
            }
        }

        throw new RuntimeException('OpenAI javobida output_text topilmadi.');
    }

    /**
     * @param array{topic:string,level:string,language:string,question_count:int,question_type:string,difficulty_balance:string} $data
     */
    private function buildPrompt(array $data): string
    {
        return implode("\n", [
            "Topic: {$data['topic']}",
            "Level: {$data['level']}",
            "Language: {$data['language']}",
            "Question count: {$data['question_count']}",
            "Question type: {$data['question_type']}",
            "Difficulty balance: {$data['difficulty_balance']}",
            'Junior means terms, syntax, and basic concepts.',
            'Middle means practical scenarios, code result prediction, best practices, and error finding.',
            'Senior means architecture, performance, security, scalability, design decisions, and real project scenarios.',
            'Create assessment-ready questions with four answers for single/multiple choice and two answers for true_false.',
            'Include explanation, difficulty, quality_score from 1 to 100, and Bloom taxonomy.',
        ]);
    }

    private function buildSingleQuestionPrompt(AiTestGeneration $generation, Question $question): string
    {
        return implode("\n", [
            "Regenerate only one question for this existing draft test.",
            "Topic: {$generation->topic}",
            "Level: {$generation->level}",
            "Language: {$generation->language}",
            "Question type: {$generation->question_type}",
            "Target position: {$question->position}",
            "Previous question: {$question->question_text}",
            'Return one fresh, non-duplicate question with answers, explanation, difficulty, quality_score, and Bloom taxonomy.',
        ]);
    }

    private function schema(int $questionCount, string $questionType): array
    {
        return [
            'type' => 'object',
            'additionalProperties' => false,
            'required' => ['title', 'description', 'questions'],
            'properties' => [
                'title' => ['type' => 'string'],
                'description' => ['type' => 'string'],
                'questions' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'additionalProperties' => false,
                        'required' => [
                            'question_text',
                            'type',
                            'topic',
                            'difficulty',
                            'code_snippet',
                            'explanation',
                            'quality_score',
                            'bloom_taxonomy',
                            'answers',
                        ],
                        'properties' => [
                            'question_text' => ['type' => 'string'],
                            'type' => ['type' => 'string', 'enum' => [$questionType]],
                            'topic' => ['type' => 'string'],
                            'difficulty' => ['type' => 'string', 'enum' => ['easy', 'medium', 'hard']],
                            'code_snippet' => ['type' => 'string'],
                            'explanation' => ['type' => 'string'],
                            'quality_score' => ['type' => 'integer'],
                            'bloom_taxonomy' => [
                                'type' => 'string',
                                'enum' => ['remember', 'understand', 'apply', 'analyze'],
                            ],
                            'answers' => [
                                'type' => 'array',
                                'items' => [
                                    'type' => 'object',
                                    'additionalProperties' => false,
                                    'required' => ['answer_text', 'is_correct'],
                                    'properties' => [
                                        'answer_text' => ['type' => 'string'],
                                        'is_correct' => ['type' => 'boolean'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    private function normalizeType(?string $type): string
    {
        return in_array($type, [
            Question::SINGLE_CHOICE,
            Question::MULTIPLE_CHOICE,
            Question::TRUE_FALSE,
        ], true) ? $type : Question::SINGLE_CHOICE;
    }

    private function durationFor(int $questionCount): int
    {
        return max(10, $questionCount * 2);
    }

    private function pointsFor(?string $difficulty): int
    {
        return match ($difficulty) {
            'medium' => 2,
            'hard' => 3,
            default => 1,
        };
    }

    private function refreshTotalScore(TestLabTest $test): void
    {
        $test->update([
            'total_score' => $test->questions()->sum('points'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function usageFields(array $body, ?AiTestGeneration $existing = null): array
    {
        $inputTokens = (int) data_get($body, 'usage.input_tokens', 0);
        $outputTokens = (int) data_get($body, 'usage.output_tokens', 0);
        $totalTokens = (int) data_get($body, 'usage.total_tokens', $inputTokens + $outputTokens);
        $cachedTokens = (int) data_get($body, 'usage.input_tokens_details.cached_tokens', 0);

        return [
            'model' => data_get($body, 'model', config('services.openai.model', 'gpt-5.5')),
            'response_id' => data_get($body, 'id'),
            'input_tokens' => (int) ($existing?->input_tokens ?? 0) + $inputTokens,
            'output_tokens' => (int) ($existing?->output_tokens ?? 0) + $outputTokens,
            'total_tokens' => (int) ($existing?->total_tokens ?? 0) + $totalTokens,
            'cached_tokens' => (int) ($existing?->cached_tokens ?? 0) + $cachedTokens,
            'moderation_status' => 'human_review_required',
            'security_notes' => 'Human-in-the-loop: teacher preview/edit/approve qilmaguncha test studentlarga ochilmaydi.',
        ];
    }
}
