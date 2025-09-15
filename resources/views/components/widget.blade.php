<div {{ $attributes->merge(['class' => 'widget p-lg text-center']) }}>
    <div class="m-b-md">
        <i class="{{ $icon ?? 'fa fa-bell fa-4x' }}"></i>
        <h1 class="m-xs">{{ $widData ?? ''}}</h1>
        <h3 class="font-bold no-margins">
            {{ $widtitle ?? '' }}
        </h3>
        <small>{{ $widcontent ?? '' }}</small>
    </div>
</div>