@php
    $selectedStudentIds = collect(old('student_ids', $selectedStudentIds ?? []))->map(fn ($id) => (int) $id)->all();
    $currentTeacherId = (int) old('teacher_id', $group->teacher_id ?? 0);
    $currentStatus = old('status', $group->status ?? 'active');
@endphp

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="name" value="Guruh nomi" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $group->name ?? '')" required autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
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
            <option value="active" @selected($currentStatus === 'active')>active</option>
            <option value="inactive" @selected($currentStatus === 'inactive')>inactive</option>
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="student_ids" value="Talabalar" />
        <select id="student_ids" name="student_ids[]" multiple class="mt-1 block min-h-32 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @foreach ($students as $student)
                <option value="{{ $student->id }}" @selected(in_array($student->id, $selectedStudentIds, true))>{{ $student->name }} ({{ $student->login }})</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('student_ids')" class="mt-2" />
    </div>
</div>

<div class="mt-6">
    <x-input-label for="description" value="Izoh" />
    <textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $group->description ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>

<div class="mt-8 flex items-center justify-end gap-3">
    <a href="{{ route('admin.groups.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Bekor qilish</a>
    <x-primary-button>Saqlash</x-primary-button>
</div>
