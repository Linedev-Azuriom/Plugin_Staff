{{-- Chargé par les styles eux-mêmes : un thème qui les inclut n'a rien d'autre à prévoir. --}}
@once
    @push('styles')
        <link href="{{ plugin_asset('staff', 'css/glide.core.min.css') }}" rel="stylesheet">
        <link href="{{ $staffStylesheet }}" rel="stylesheet">
    @endpush
    @push('scripts')
        <script defer data-cfasync="false" src="{{ plugin_asset('staff', 'js/glide.min.js') }}"></script>
        <script defer data-cfasync="false" src="{{ $staffScript }}"></script>
    @endpush
@endonce
