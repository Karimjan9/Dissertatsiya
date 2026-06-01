@props([
    'title',
    'subtitle' => null,
    'active' => 'dashboard',
])

@php
    $nav = [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'url' => route('insightlab.dashboard')],
        ['key' => 'ai-test-generator', 'label' => 'AI Test Generator', 'url' => route('insightlab.ai-test-generator.index')],
        ['key' => 'tests', 'label' => 'Tests', 'url' => route('insightlab.tests.index')],
        ['key' => 'question-bank', 'label' => 'Question Bank', 'url' => route('insightlab.question-bank')],
        ['key' => 'student-analytics', 'label' => 'Student Analytics', 'url' => route('insightlab.student-analytics')],
        ['key' => 'group-analytics', 'label' => 'Group Analytics', 'url' => route('insightlab.group-analytics')],
        ['key' => 'predictions', 'label' => 'Predictions', 'url' => route('insightlab.predictions')],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
            <div>
                <p class="text-sm font-extrabold uppercase tracking-wide text-teal-700">InsightLab</p>
                <h2 class="mt-1 text-2xl font-black leading-tight text-slate-950">{{ $title }}</h2>
                @if ($subtitle)
                    <p class="mt-1 text-sm font-semibold text-slate-500">{{ $subtitle }}</p>
                @endif
            </div>
            <nav class="flex max-w-full gap-2 overflow-x-auto pb-1">
                @foreach ($nav as $item)
                    <a href="{{ $item['url'] }}" class="whitespace-nowrap rounded-lg px-3 py-2 text-sm font-bold transition dl-focus-ring {{ $active === $item['key'] ? 'bg-slate-950 text-white shadow-sm' : 'border border-slate-200 bg-white/90 text-slate-700 hover:bg-slate-50 hover:text-slate-950' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </x-slot>

    <div class="dl-page-band py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            {{ $slot }}
        </div>
    </div>
</x-app-layout>
