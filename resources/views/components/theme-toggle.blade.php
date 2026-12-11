@props(['class' => ''])

<button type="button"
        class="theme-toggle-btn {{ $class }}"
        data-theme-toggle
        aria-label="Toggle dark or light mode"
        aria-pressed="false"
        title="Switch to Dark Mode">
    <span class="theme-icon-slot theme-icon-sun" aria-hidden="true">
        <i class="fas fa-sun"></i>
    </span>
    <span class="theme-icon-slot theme-icon-moon" aria-hidden="true">
        <i class="fas fa-moon"></i>
    </span>
</button>
