@if ($errors->any())
    <div {{ $attributes }}>
        <div class="text-xl-start text-danger">No pudimos iniciar sesión, favor revise:</div>

        <ul class="mt-3 list-disc list-inside text-sm text-red-600">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
