@extends('layouts.app')

@section('content')
    <h1>Book Your Table</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('bookings.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="John Doe">
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="john@example.com">
        </div>

        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required placeholder="+1234567890">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label for="booking_date">Date</label>
                <input type="date" id="booking_date" name="booking_date" value="{{ old('booking_date') }}" required min="{{ date('Y-m-d') }}">
            </div>

            <div class="form-group">
                <label for="booking_time">Time</label>
                <input type="time" id="booking_time" name="booking_time" value="{{ old('booking_time') }}" required>
            </div>
        </div>

        <div class="form-group">
            <label for="guests">Number of Guests</label>
            <select id="guests" name="guests" required>
                @for($i=1; $i<=10; $i++)
                    <option value="{{ $i }}" {{ old('guests') == $i ? 'selected' : '' }}>{{ $i }} {{ $i == 1 ? 'Guest' : 'Guests' }}</option>
                @endfor
                <option value="11" {{ old('guests') == 11 ? 'selected' : '' }}>More than 10</option>
            </select>
        </div>

        <div class="form-group">
            <label for="message">Special Requests (Optional)</label>
            <textarea id="message" name="message" rows="3" placeholder="Any allergies or celebrations?">{{ old('message') }}</textarea>
        </div>

        <button type="submit" class="btn">Reserve Table</button>
    </form>
@endsection
