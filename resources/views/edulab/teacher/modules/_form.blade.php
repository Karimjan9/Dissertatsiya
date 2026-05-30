<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="title" value="Modul nomi" />
        <x-text-input id="title" name="title" class="mt-1 block w-full" :value="old('title', $module->title ?? '')" required />
    </div>
    <div>
        <x-input-label for="order_number" value="Tartib raqami" />
        <x-text-input id="order_number" name="order_number" type="number" min="1" class="mt-1 block w-full" :value="old('order_number', $module->order_number ?? '')" />
    </div>
    <div>
        <x-input-label for="status" value="Status" />
        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300">
            <option value="active" @selected(old('status', $module->status ?? 'active') === 'active')>active</option>
            <option value="inactive" @selected(old('status', $module->status ?? 'active') === 'inactive')>inactive</option>
        </select>
    </div>
</div>
<div class="mt-6">
    <x-input-label for="description" value="Tavsif" />
    <textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-md border-gray-300">{{ old('description', $module->description ?? '') }}</textarea>
</div>
<div class="mt-8 flex justify-end gap-3">
    <a href="{{ route('edulab.teacher.courses.show', $course) }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Bekor qilish</a>
    <x-primary-button>Saqlash</x-primary-button>
</div>
