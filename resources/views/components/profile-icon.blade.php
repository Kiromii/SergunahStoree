@php
/**
 * Usage: @include('components.profile-icon', ['class' => 'w-8 h-8 text-gray-700'])
 */
$classAttr = $class ?? '';
@endphp
<span class="inline-block {{ $classAttr }}">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" class="w-full h-full" fill="none">
      <circle cx="32" cy="32" r="30" stroke="currentColor" stroke-width="3" fill="none" opacity="0.15"/>
      <path d="M32 18v18" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
      <path d="M22 26l10-8 10 8" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
    </svg>
</span>
