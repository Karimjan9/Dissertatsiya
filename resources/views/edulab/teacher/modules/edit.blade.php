<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold leading-tight text-gray-800">Modulni tahrirlash</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8"><div class="rounded-lg bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('edulab.teacher.modules.update', [$course, $module]) }}">@csrf @method('put') @include('edulab.teacher.modules._form')</form>
    </div></div></div>
</x-app-layout>
