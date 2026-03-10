<?php

return [
    // If true, new registrations require a 6-digit OTP sent to the provided email
    // Set in .env: REGISTRATION_REQUIRE_OTP=true
    'require_otp' => env('REGISTRATION_REQUIRE_OTP', true),

    // OTP lifetime in minutes
    'otp_ttl_minutes' => env('REGISTRATION_OTP_TTL', 10),

    // The email address that will receive OTPs for verification flows.
    // Per requirement, OTPs are sent to a centralized mailbox (set in .env).
    // Set in .env: OTP_RECEIVER or it will fall back to mail.from.address
    'otp_receiver' => env('OTP_RECEIVER', env('MAIL_FROM_ADDRESS')),
];
