<div class="row border">
    <form submit="updateProfileInformation">
        <div class="card custom-card">
            <div class="col-12">
                <h6 class=" mt-4">{{ __('Profile Information') }}</h6>
            </div>

            <div class="col-12">
                <p>{{ __('Update your account\'s profile information and email address.') }}</p>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <!-- Profile Photo -->
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                <div x-data="{photoName: null, photoPreview: null}">
                                    <!-- Profile Photo File Input -->
                                    <input type="file" id="photo" class="d-none" wire:model.live="photo" x-ref="photo" x-on:change="photoName = $refs.photo.files[0].name;
                                                                            const reader = new FileReader(); reader.onload = (e) => {
                                                                                photoPreview = e.target.result;
                                                                            };
                                                                            reader.readAsDataURL($refs.photo.files[0]);
                                                                    " />

                                    <label for="first-name" class="form-label">Foto</label>

                                    <!-- Current Profile Photo -->
                                    <div class="mt-2" x-show="! photoPreview">
                                        <img src="{{ $this->user->profile_photo_url }}" alt="{{ $this->user->name }}" class="rounded-full h-20 w-20 object-cover">
                                    </div>

                                    <!-- New Profile Photo Preview -->
                                    <div class="mt-2" x-show="photoPreview" style="display: none;">
                                        <span class="" x-bind:style="'background-image: url(\'' + photoPreview + '\');'"></span>
                                    </div>

                                    <button class="btn btn-primary" type="button" x-on:click.prevent="$refs.photo.click()">
                                        {{ __('Select A New Photo') }}
                                    </button>

                                    @if ($this->user->profile_photo_path)
                                        <x-jet.secondary-button type="button" class="mt-2" wire:click="deleteProfilePhoto">
                                            {{ __('Remove Photo') }}
                                        </x-jet.secondary-button>
                                    @endif

                                    <x-jet.input-error for="photo" class="mt-2" />
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-8 col-lg-8">
                        <!-- Name -->
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <x-jet.label for="name" value="{{ __('Name') }}" />
                            <input id="name" type="text" class="form-control" wire:model="state.name" required autocomplete="name" />
                            <x-jet.input-error for="name" class="mt-2" />
                        </div>
                        <!-- Email -->
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <x-jet.label for="email" value="{{ __('Email') }}" />
                            <input id="email" type="email" class="form-control" wire:model="state.email" required autocomplete="username" />
                            <x-jet.input-error for="email" class="mt-2" />

                            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::emailVerification()) && ! $this->user->hasVerifiedEmail())
                                <p class="text-sm mt-2">
                                    {{ __('Your email address is unverified.') }}

                                    <button type="button" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" wire:click.prevent="sendEmailVerification">
                                        {{ __('Click here to re-send the verification email.') }}
                                    </button>
                                </p>

                                @if ($this->verificationLinkSent)
                                    <p class="mt-2 font-medium text-sm text-green-600">
                                        {{ __('A new verification link has been sent to your email address.') }}
                                    </p>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row mt-5">
                    <span class="me-3" on="saved">
                        {{ __('Saved.') }}
                    </span>

                    <button class="btn btn-primary" wire:loading.attr="disabled" wire:target="photo">
                        {{ __('Save') }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
