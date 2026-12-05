<button {{ $attributes->merge(['type' => 'button', 'class' => 'button button--ghost']) }}>
    {{ $slot }}
</button>
