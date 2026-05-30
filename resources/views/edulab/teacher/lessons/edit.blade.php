<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold leading-tight text-gray-800">Darsni tahrirlash</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8"><div class="rounded-lg bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('edulab.teacher.lessons.update', [$course, $lesson]) }}">@csrf @method('put') @include('edulab.teacher.lessons._form')</form>
    </div></div></div>
</x-app-layout>
