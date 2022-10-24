<span>

    @if ($isSuspended)
        <span class="badge badge-danger ml-2"><i class="fa fa-ban"></i> {{__('Suspended')}}</span>
    @else
        <span class="badge badge-success ml-2"><i class="fas fa-check"></i>{{__('Active')}}</span>
    @endif

    @if (Auth::user()->hasRole('admin'))
            @if ($isLocked)
                <span class="badge badge-warning ml-2"><i class="fas fa-lock"></i> {{ __('Admin locked') }}</span>
            @endif

            @if($isVerified)
                <span class="badge badge-success ml-2"><i class="fas fa-check-square"> </i> {{ __('Verified Email') }}</span>
            @else
                <span class="badge badge-danger ml-2"><i class="fas fa-exclamation-circle"></i>  {{ __('Unverified Email') }}</span>
            @endif

            @if($hasPassword)
                 <span class="badge badge-info ml-2"><i class="fas fa-key"></i> {{ __('Uses password') }}</span>
            @elseif($hasDiscord)
                 <span class="badge badge-info ml-2"><i class="fas fa-passport"></i>  {{ __('Passwordless signin') }}</span>
            @else
                 <span class="badge badge-danger ml-2"><i class="fas fa-times"></i>  {{ __('No password') }}</span>
            @endif

                @if($hasDiscord)
                    <span class="badge badge-success ml-2"><i class="fas fa-link"> </i> {{ __('Connected to Discord') }}</span>
                @else
                    <span class="badge badge-danger ml-2"><i class="fas fa-exclamation-circle"></i>  {{ __('Disconnected from Discord') }}</span>
                @endif

            @if ($has2FA)
                <span class="badge badge-success ml-2"><i class="fas fa-lock"> </i> {{ __('MFA Active') }}</span>
            @else
                <span class="badge badge-danger ml-2"><i class="fas fa-lock-open"> </i> {{ __('MFA Inactive') }}</span>
            @endif
    @endif

</span>
