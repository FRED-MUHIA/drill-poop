@php($company = App\Support\CompanyProfile::forWeb())
<header class="document-head">
    <div class="document-brand">
        @if($company['logo'])
            <img class="document-logo" src="{{ $company['logo'] }}" alt="{{ $company['site_name'] }}">
        @else
            <span><i class="fa-solid fa-screwdriver-wrench"></i></span>
        @endif
        <div>
            <strong>{{ $company['name'] }}</strong>
            <small>{{ $company['subtitle'] }}</small>
            <em>{{ $company['phone'] }} · {{ $company['email'] }} · {{ $company['address'] }}</em>
        </div>
    </div>
    <div class="document-title">
        <span class="status {{ $statusClass }}">{{ $statusLabel }}</span>
        <h1>{{ $title }}</h1>
        <strong>{{ $number }}</strong>
    </div>
</header>
