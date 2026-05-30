<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-indigo-600">JudgeLab</p>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Yangi masala</h2>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ request()->routeIs('codelab.*') ? route('codelab.tasks.store') : route('teacher.judgelab.tasks.store') }}" class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/70">
                @csrf

                <div class="grid gap-4 md:grid-cols-3">
                    <div class="md:col-span-3">
                        <x-input-label for="title" value="Masala nomi" />
                        <x-text-input id="title" name="title" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="course_id" value="Kurs" />
                        <select id="course_id" name="course_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Kurs tanlanmagan</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" @selected((int) old('course_id') === $course->id)>{{ $course->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <x-input-label for="lesson_id" value="Lesson bilan bog'lash" />
                        <select id="lesson_id" name="lesson_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">Lesson tanlanmagan</option>
                            @foreach ($lessons as $lesson)
                                <option value="{{ $lesson->id }}" @selected((int) old('lesson_id') === $lesson->id)>{{ $lesson->course?->title ?? 'Kurs' }} / {{ $lesson->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <x-input-label for="statement" value="Masala sharti" />
                    <textarea id="statement" name="statement" rows="6" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required></textarea>
                    <x-input-error :messages="$errors->get('statement')" class="mt-2" />
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <x-input-label for="input_format" value="Input formati" />
                        <textarea id="input_format" name="input_format" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    <div>
                        <x-input-label for="output_format" value="Output formati" />
                        <textarea id="output_format" name="output_format" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    <div>
                        <x-input-label for="sample_input" value="Namuna input" />
                        <textarea id="sample_input" name="sample_input" rows="3" class="mt-1 block w-full rounded-md border-gray-300 font-mono shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    <div>
                        <x-input-label for="sample_output" value="Namuna output" />
                        <textarea id="sample_output" name="sample_output" rows="3" class="mt-1 block w-full rounded-md border-gray-300 font-mono shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                </div>

                <div>
                    <x-input-label for="constraints" value="Cheklovlar" />
                    <textarea id="constraints" name="constraints" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>

                <div class="grid gap-4 md:grid-cols-4">
                    <div>
                        <x-input-label for="difficulty" value="Qiyinlik" />
                        <select id="difficulty" name="difficulty" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="easy">easy</option>
                            <option value="medium">medium</option>
                            <option value="hard">hard</option>
                        </select>
                    </div>
                    <div>
                        <x-input-label for="topic" value="Mavzu" />
                        <x-text-input id="topic" name="topic" class="mt-1 block w-full" />
                    </div>
                    <div>
                        <x-input-label for="time_limit_ms" value="Time limit (ms)" />
                        <x-text-input id="time_limit_ms" name="time_limit_ms" type="number" value="2000" class="mt-1 block w-full" required />
                    </div>
                    <div>
                        <x-input-label for="memory_limit_kb" value="Memory (KB)" />
                        <x-text-input id="memory_limit_kb" name="memory_limit_kb" type="number" value="128000" class="mt-1 block w-full" required />
                    </div>
                </div>

                <div class="flex justify-end border-t border-slate-100 pt-5">
                    <x-primary-button>Saqlash</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
