@php($company = $company ?? App\Support\CompanyProfile::forPdf())
<table class="head">
    <tr>
        <td>
            <table class="brand-wrap">
                <tr>
                    <td class="logo-cell">
                        @if($company['logo'])
                            <img class="logo" src="{{ $company['logo'] }}" alt="{{ $company['site_name'] }}">
                        @else
                            <div class="logo-fallback">DP</div>
                        @endif
                    </td>
                    <td>
                        <div class="brand">{{ $company['name'] }}<small>{{ $company['subtitle'] }}</small></div>
                        <div class="company-lines">{{ $company['phone'] }}<br>{{ $company['email'] }}<br>{{ $company['address'] }}</div>
                    </td>
                </tr>
            </table>
        </td>
        <td>
            <div class="title">{{ $title }}</div>
            <div class="number">{{ $number }}</div>
        </td>
    </tr>
</table>
