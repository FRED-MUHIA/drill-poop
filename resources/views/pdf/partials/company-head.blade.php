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
                </tr>
            </table>
        </td>
        <td>
            <div class="title">{{ $title }}</div>
            <div class="number">{{ $number }}</div>
        </td>
    </tr>
</table>
