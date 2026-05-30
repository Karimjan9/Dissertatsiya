@php($selectedTests = collect(old('test_ids', $lesson->tests?->pluck('id')->all() ?? []))->map(fn($id) => (int) $id)->all())
@php($selectedTasks = collect(old('task_ids', $lesson->tasks?->pluck('id')->all() ?? []))->map(fn($id) => (int) $id)->all())
<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="title" value="Dars nomi" />
        <x-text-input id="title" name="title" class="mt-1 block w-full" :value="old('title', $lesson->title ?? '')" required />
    </div>
    <div>
        <x-input-label for="module_id" value="Modul" />
        <select id="module_id" name="module_id" class="mt-1 block w-full rounded-md border-gray-300">
            <option value="">Modulsiz</option>
            @foreach ($course->modules as $module)<option value="{{ $module->id }}" @selected((int) old('module_id', $lesson->module_id ?? 0) === $module->id)>{{ $module->title }}</option>@endforeach
        </select>
    </div>
    <div>
        <x-input-label for="lesson_type" value="Dars turi" />
        <select id="lesson_type" name="lesson_type" class="mt-1 block w-full rounded-md border-gray-300" required>
            @foreach (['text' => 'Text lesson', 'video' => 'Video lesson', 'file' => 'File lesson'] as $key => $label)<option value="{{ $key }}" @selected(old('lesson_type', $lesson->lesson_type ?? 'text') === $key)>{{ $label }}</option>@endforeach
        </select>
    </div>
    <div>
        <x-input-label for="order_number" value="Tartib raqami" />
        <x-text-input id="order_number" name="order_number" type="number" min="1" class="mt-1 block w-full" :value="old('order_number', $lesson->order_number ?? '')" />
    </div>
    <div>
        <x-input-label for="video_url" value="Video URL" />
        <x-text-input id="video_url" name="video_url" type="url" class="mt-1 block w-full" :value="old('video_url', $lesson->video_url ?? '')" />
    </div>
    <div>
        <x-input-label for="file_url" value="File URL" />
        <x-text-input id="file_url" name="file_url" type="url" class="mt-1 block w-full" :value="old('file_url', $lesson->file_url ?? '')" />
    </div>
    <div>
        <x-input-label for="file_name" value="File nomi" />
        <x-text-input id="file_name" name="file_name" class="mt-1 block w-full" :value="old('file_name', $lesson->file_name ?? '')" />
    </div>
</div>
<div class="mt-6">
    <x-input-label for="content" value="Matn kontenti" />
    <textarea id="content" name="content" rows="8" class="mt-1 block w-full rounded-md border-gray-300">{{ old('content', $lesson->content ?? '') }}</textarea>
</div>
<div class="mt-6 grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="test_ids" value="Test biriktirish" />
        <select id="test_ids" name="test_ids[]" multiple size="6" class="mt-1 block w-full rounded-md border-gray-300">
            @foreach ($tests as $test)<option value="{{ $test->id }}" @selected(in_array($test->id, $selectedTests, true))>{{ $test->title }}</option>@endforeach
        </select>
    </div>
    <div>
        <x-input-label for="task_ids" value="Coding task biriktirish" />
        <select id="task_ids" name="task_ids[]" multiple size="6" class="mt-1 block w-full rounded-md border-gray-300">
            @foreach ($tasks as $task)<option value="{{ $task->id }}" @selected(in_array($task->id, $selectedTasks, true))>{{ $task->title }}</option>@endforeach
        </select>
    </div>
</div>
<div class="mt-8 flex justify-end gap-3">
    <a href="{{ route('edulab.teacher.courses.show', $course) }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Bekor qilish</a>
    <x-primary-button>Saqlash</x-primary-button>
</div>
