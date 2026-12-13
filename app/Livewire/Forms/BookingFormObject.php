<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use Livewire\Attributes\Validate;

class BookingFormObject extends Form
{
    #[Validate('required|date|after:today', message: 'Please choose a start date (from tomorrow onwards).')]
    public ?string $start_date = null;

    #[Validate('required|string|max:100', message: 'Please enter your name.')]
    public ?string $first_name = null;

    // The form labels this optional, so it must not block a booking.
    #[Validate('nullable|email', message: 'Please check the email address, or leave it empty.')]
    public ?string $email = null;

    #[Validate('required|string|max:30|regex:/^[0-9+\-() ]{9,30}$/', message: 'Please enter your WhatsApp number, e.g. +254 712 345678.')]
    public ?string $phone = null;

    public ?string $message = null;
}
