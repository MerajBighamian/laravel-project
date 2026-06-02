@props(['route', 'icon', 'label', 'active' => false])

<li>
    <a href="{{ route($route) }}" 
       class="{{ $active ? 'active' : '' }}"
       wire:navigate>
        <i class="bi bi-{{ $icon }}"></i>
        {{ $label }}
    </a>
</li>
