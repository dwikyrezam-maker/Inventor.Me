@props(['align' => 'right', 'width' => '48', 'contentClasses' => 'py-1 bg-white'])

@php
switch ($align) {
    case 'left':
        $alignmentClasses = 'origin-top-left left-0';
        break;
    default:
        $alignmentClasses = 'origin-top-right right-0';
}
$width = 'w-'.$width;
@endphp

<div class="relative" x-data="{ open: false }" @click.outside="open = false">
    <div @click="open = ! open">
        {{ $trigger }}
    </div>

    <div x-show="open" class="absolute z-50 mt-2 rounded-md shadow-lg {{ $alignmentClasses }} {{ $width }}">
        <div class="rounded-md ring-1 ring-black ring-opacity-5 {{ $contentClasses }}">
            {{ $content }}
        </div>
    </div>
</div>
