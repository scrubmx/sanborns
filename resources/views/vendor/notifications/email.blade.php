@component('mail::message')
{{-- Greeting --}}
@empty($greeting)
@if($level === 'error')
# @lang('Whoops!')
@else
# @lang('Hello!')
@endif
@else
# {{ $greeting }}
@endempty

{{-- Intro Lines --}}
@foreach($introLines as $line)
{{ $line }}

@endforeach

{{-- Action Button --}}
@isset($actionText)

@switch($level)
    @case('success')
    @case('error')
        @php($color = $level)
    @break
    @default
        @php($color = 'primary')
@endswitch

@component('mail::button', ['url' => $actionUrl, 'color' => $color])
{{ $actionText }}
@endcomponent
@endisset

{{-- Outro Lines --}}
@foreach($outroLines as $line)
{{ $line }}

@endforeach

{{-- Salutation --}}
@empty($salutation)
@lang('Regards'),<br>
{{ config('app.name') }}
@else
{{ $salutation }}
@endempty

{{-- Subcopy --}}
@isset($actionText)
@slot('subcopy')
@lang(
    "If you’re having trouble clicking the \":actionText\" button, copy and paste the URL below\n".
    'into your web browser: [:actionURL](:actionURL)',
    [
        'actionText' => $actionText,
        'actionURL' => $actionUrl,
    ]
)
@endslot
@endisset
@endcomponent
