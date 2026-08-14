@php($company = App\Support\CompanyProfile::forWeb())
<footer class="document-footer">
    <p>{{ $message }}</p>
    <span>{{ $company['phone'] }} · {{ $company['email'] }} · {{ $company['address'] }}</span>
</footer>
