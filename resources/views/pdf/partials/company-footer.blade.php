@php($company = $company ?? App\Support\CompanyProfile::forPdf())
<div class="footer">
    {{ $message }}
    <div>{{ $company['phone'] }} &middot; {{ $company['email'] }} &middot; {{ $company['address'] }}</div>
    @isset($extra)
        <div class="verify">{{ $extra }}</div>
    @endisset
</div>
