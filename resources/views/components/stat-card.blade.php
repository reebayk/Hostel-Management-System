@props(['title', 'value', 'icon', 'color' => 'blue'])

@php
    $colorClasses = [
        'blue' => 'bg-blue-500',
        'green' => 'bg-green-500',
        'yellow' => 'bg-yellow-500',
        'red' => 'bg-red-500',
        'indigo' => 'bg-indigo-500',
        'purple' => 'bg-purple-500',
    ];
    $bgColor = $colorClasses[$color] ?? $colorClasses['blue'];
@endphp

<div class="card">
    <div class="card-body">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="p-3 rounded-lg {{ $bgColor }} text-white">
                    {!! $icon !!}
                </div>
            </div>
            <div class="ml-5 w-0 flex-1">
                <dl>
                    <dt class="text-sm font-medium text-gray-500 truncate">{{ $title }}</dt>
                    <dd class="text-3xl font-bold text-gray-900">{{ $value }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
