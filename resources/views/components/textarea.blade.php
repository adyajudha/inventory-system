@php
    $errorKey = rtrim(str_replace(['[', ']'], ['.', ''], (string) $attributes->get('name')), '.');
    $hasError = $errorKey !== '' && $errors->has($errorKey);
    $errorAttributes = $hasError ? ['aria-invalid' => 'true', 'aria-describedby' => str_replace('.', '-', $errorKey).'-error'] : [];
@endphp

<textarea {{ $attributes->class(['form-control mt-1', 'is-invalid' => $hasError])->merge($errorAttributes) }}>{{ $slot }}</textarea>
