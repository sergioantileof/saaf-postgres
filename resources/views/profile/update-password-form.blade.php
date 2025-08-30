<div class="row" submit="updatePassword">
    <div class="card custom-card">
        <div class="col-12">
            <h6 class=" mt-4">{{ __('Update Password') }}</h6>
        </div>

        <div class="col-12">
            <p>{{ __('Ensure your account is using a long, random password to stay secure.') }}</p>
        </div>
        


        <div class="card-body">
            <div class="row">
                <div class="col-span-6 sm:col-span-4">
                    <label for="first-name" class="form-label">{{ __('Current Password') }}</label>
                    <input id="current_password" type="password" autocomplete="new-password" class="form-control" wire:model="state.current_password" autocomplete="current-password" />
                    <x-jet.input-error for="current_password" class="mt-2" />
                </div>

                <div class="col-span-6 sm:col-span-4">
                    <label for="first-name" class="form-label">{{ __('New Password') }}</label>
                    <input id="password" type="password" autocomplete="new-password" class="form-control" wire:model="state.password" autocomplete="new-password" />
                    <x-jet.input-error for="password" class="mt-2" />
                </div>

                <div class="col-span-6 sm:col-span-4">
                    <label for="first-name" class="form-label">{{ __('Confirm Password') }}</label>
                    <input id="password_confirmation" type="password" autocomplete="new-password" class="form-control" wire:model="state.password_confirmation" autocomplete="new-password" />
                    <x-jet.input-error for="password_confirmation" class="mt-2" />
                </div>
            </div>
        </div>

    <div class="row mt-5">
        <x-jet.action-message class="me-3" on="saved">
            {{ __('Saved.') }}
        </x-jet.action-message>

        <button class="btn btn-primary">
            {{ __('Save') }}
        </button>
    </div>
</div>
