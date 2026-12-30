@props([
    'id',
    'name',
    'value' => '',
    'placeholder' => '',
    'required' => false,
    'maxlength' => null,
    'inputmode' => null,
    'autocomplete' => null,
    'theme' => 'light',
    'inputClass' => '',
])

@php
    $isDark = $theme === 'dark';
    $defaultInputClass = $isDark
        ? 'w-full border border-obsidian-border bg-obsidian-panel px-4 py-2.5 pr-11 text-paper placeholder:text-paper/45 focus:border-plum-soft focus:outline-none'
        : 'w-full border border-hairline bg-alabaster px-3.5 py-2.5 pr-11 text-sm text-ink focus:border-plum focus:outline-none';
    $buttonClass = $isDark
        ? 'text-paper/65 hover:text-paper'
        : 'text-ink-muted hover:text-plum';
@endphp

<div class="relative" data-secret-field>
    <input
        id="{{ $id }}"
        type="password"
        name="{{ $name }}"
        value="{{ $value }}"
        data-secret-input
        @if ($required) required @endif
        @if ($maxlength) maxlength="{{ $maxlength }}" @endif
        @if ($inputmode) inputmode="{{ $inputmode }}" @endif
        @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
        placeholder="{{ $placeholder }}"
        class="{{ trim($defaultInputClass.' '.$inputClass) }}"
    >
    <button
        type="button"
        data-secret-toggle
        aria-label="Show input"
        aria-pressed="false"
        class="absolute inset-y-0 right-0 inline-flex items-center px-3 transition-colors {{ $buttonClass }}"
    >
        <x-soniczk.eye-icon :closed="true" data-eye-closed />
        <x-soniczk.eye-icon :closed="false" data-eye-open class="hidden" />
    </button>
</div>
