@if (Auth::user()->has2FA())
    <div class="form-group mt-5">

        <label for="otp">{{ __('Two-factor authentication code') }}</label>
        <input type="text" id="otp" name="otp" class="form-control">
        <p class="text-muted text-sm"><i class="fas fa-info-circle"></i> {{ $slot }}</p>

    </div>
@endif
