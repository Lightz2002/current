{{-- <iframe name="{{ $name ?? '' }}" src="data:text/html;base64,{{ $record->getBase64EmailPreviewData() }}" --}}
<iframe name="{{ $name ?? '' }}" src="data:text/html;base64,{{ $base64 ?? '' }}"
    style="width: {{ $width ?? '100%' }}; min-height:1000px">
    {{-- {{ __('vb-email-templates::email-templates.general-labels.browser-not-compatible') }} --}}
</iframe>
