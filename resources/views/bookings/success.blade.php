@extends('layouts.app')

@section('content')
    <div style="text-align: center;">
        <div class="success-icon">✓</div>
        <h1>Booking Received!</h1>
        <p style="margin-bottom: 30px; color: #ccc; font-weight: 300;">
            Thank you, <strong>{{ $booking->name }}</strong>. Your booking request has been submitted.
        </p>

        <div style="background: rgba(0,0,0,0.2); padding: 20px; border-radius: 15px; text-align: left; margin-bottom: 30px; border: 1px solid var(--glass-border);">
            <p style="margin-bottom: 10px;"><span style="color: var(--primary);">Reference:</span> #{{ $booking->reference_number }}</p>
            <p style="margin-bottom: 10px;"><span style="color: var(--primary);">Date:</span> {{ date('M d, Y', strtotime($booking->booking_date)) }}</p>
            <p style="margin-bottom: 10px;"><span style="color: var(--primary);">Time:</span> {{ date('H:i', strtotime($booking->booking_time)) }}</p>
            <p><span style="color: var(--primary);">Guests:</span> {{ $booking->guests }}</p>
        </div>

        <p style="font-size: 14px; color: #aaa; margin-bottom: 15px;">
            To guarantee your spot, please confirm via WhatsApp:
        </p>
        
        <a href="{{ $whatsappUrl }}" target="_blank" class="btn whatsapp-btn">
            Confirm via WhatsApp
        </a>

        <div style="margin-top: 30px;">
            <a href="{{ route('bookings.index') }}" style="color: #ccc; text-decoration: none; font-size: 14px;">← Back to Home</a>
        </div>
    </div>
@endsection
