<div class="form-group">
    <label for="currentPassword">{{ __('Re-enter your password') }}</label>
    <input class="form-control" autocomplete="current-password" type="password" name="currentPassword" id="currentPassword" required>
    <p class="text-muted text-sm"><i class="fas fa-info-circle"></i> {{ $slot }} <a href="{{ route('password.request') }}">{{ __('Forgot your password?') }}</a></p>
</div>
