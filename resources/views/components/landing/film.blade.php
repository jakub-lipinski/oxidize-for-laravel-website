@props(['name', 'title'])

{{-- Opens a film in the player. The file is only requested once someone presses the button. --}}
<button type="button" aria-haspopup="dialog" data-film="/films/{{ $name }}" data-film-title="{{ $title }}" {{ $attributes }}>
    <svg viewBox="0 0 16 16" class="size-3.5 shrink-0" fill="currentColor" aria-hidden="true"><path d="M3 1.9v12.2c0 .6.7 1 1.2.7l9.4-6.1a.8.8 0 0 0 0-1.4L4.2 1.2C3.7.9 3 1.3 3 1.9z" /></svg>
    {{ $slot }}
</button>
