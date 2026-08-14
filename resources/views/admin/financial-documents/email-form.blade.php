<form method="POST" action="{{ $action }}" class="document-email-form">
    @csrf
    <input
        type="email"
        name="recipient_email"
        value="{{ old('recipient_email', $email ?? '') }}"
        placeholder="Email address"
        required
    >
    <button class="admin-primary" type="submit"><i class="fa-solid fa-paper-plane"></i> {{ $label }}</button>
</form>
