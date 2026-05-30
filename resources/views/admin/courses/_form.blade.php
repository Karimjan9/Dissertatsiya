@php
    $currentTeacherId = (int) old('teacher_id', $course->teacher_id ?? 0);
    $currentStatus = old('status', $course->status ?? 'draft');
@endphp

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="title" value="Kurs nomi" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $course->title ?? '')" required autofocus />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="teacher_id" value="O'qituvchi" />
        <select id="teacher_id" name="teacher_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">Tanlanmagan</option>
            @foreach ($teachers as $teacher)
                <option value="{{ $teacher->id }}" @selected($currentTeacherId === $teacher->id)>{{ $teacher->name }} ({{ $teacher->login }})</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('teacher_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="status" value="Status" />
        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
            <option value="draft" @selected($currentStatus === 'draft')>draft</option>
            <option value="published" @selected($currentStatus === 'published')>published</option>
            <option value="archived" @selected($currentStatus === 'archived')>archived</option>
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>
</div>

<div class="mt-6">
    <x-input-label for="description" value="Tavsif" />
    <textarea id="description" name="description" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $course->description ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>

<div class="mt-8 flex items-center justify-end gap-3">
    <a href="{{ route('admin.courses.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Bekor qilish</a>
    <x-primary-button>Saqlash</x-primary-button>
</div>
