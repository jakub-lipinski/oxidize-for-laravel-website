@props(['id', 'title'])

<section id="{{ $id }}" data-doc-section {{ $attributes->class('docs-section') }}>
    <h2>{{ $title }}</h2>
    {{ $slot }}
</section>
