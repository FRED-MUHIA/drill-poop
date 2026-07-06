@extends('layouts.admin')
@section('title', $customer->exists ? 'Edit Customer' : 'Add Customer')
@section('page-title', $customer->exists ? 'Edit Customer' : 'Add Customer')

@section('content')
<div class="admin-heading">
    <div><h2>{{ $customer->exists ? 'Update customer' : 'Add a customer' }}</h2></div>
    <a class="admin-secondary" href="{{ route('admin.customers.index') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
</div>

<form class="admin-form-layout single-col" method="POST" action="{{ $customer->exists ? route('admin.customers.update', $customer) : route('admin.customers.store') }}">
    @csrf @if($customer->exists) @method('PUT') @endif
    <section class="admin-panel form-panel">
        <div class="form-grid two">
            <label class="span-two">Full name<input type="text" name="name" value="{{ old('name', $customer->name) }}" required></label>
            <label>Email<input type="email" name="email" value="{{ old('email', $customer->email) }}"></label>
            <label>Phone<input type="text" name="phone" value="{{ old('phone', $customer->phone) }}"></label>
            <label>Company <small>Optional</small><input type="text" name="company" value="{{ old('company', $customer->company) }}"></label>
            <label class="span-two">Address<textarea name="address" rows="3">{{ old('address', $customer->address) }}</textarea></label>
            <label class="span-two">Notes<textarea name="notes" rows="4">{{ old('notes', $customer->notes) }}</textarea></label>
        </div>
    </section>
    <button class="admin-primary wide save-button" type="submit"><i class="fa-solid fa-floppy-disk"></i> {{ $customer->exists ? 'Save changes' : 'Add customer' }}</button>
</form>
@endsection
