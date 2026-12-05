@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'status', 'role' => 'status']) }}>
        {{ $status }}
    </div>
@endif
