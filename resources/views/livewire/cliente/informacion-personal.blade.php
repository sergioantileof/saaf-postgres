<div>
    <div class="p-sm-3 p-0">
        <h6 class="fw-semibold mb-3">
            Foto :
        </h6>
        <div class="mb-4 d-sm-flex align-items-center">
            <div class="mb-0 me-5">
                <span class="avatar avatar-xxl avatar-rounded">
                    @empty($profile_photo_path)
                        <img src="{{asset('assets/images/user_default.jpg')}}" alt="" id="profile-img">
                    @else
                        <img src="{{asset('assets/images/users/'.$profile_photo_path)}}" alt="{{ucwords($name)}} {{ucwords($lastname)}}" id="profile-img">
                    @endempty
                    <a href="javascript:void(0);" class="badge rounded-pill bg-primary avatar-badge">
                        <input type="file" name="photo" class="position-absolute w-100 h-100 op-0" id="profile-change">
                        <i class="fe fe-camera"></i>
                    </a>
                </span>
            </div>
            <div class="btn-group">
                <button class="btn btn-primary">Actualizar</button>
                <button class="btn btn-light">Remover</button>
            </div>
        </div>
        <h6 class="fw-semibold mb-3">
            Perfil:
        </h6>
        <div class="row gy-4 mb-4">
            <div class="col-xl-6">
                <label for="name" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="name" placeholder="Nombre" wire:model="name">
            </div>
            <div class="col-xl-6">
                <label for="lastname" class="form-label">Apellidos</label>
                <input type="text" class="form-control" id="lastname" placeholder="Apellidos" wire:model="lastname">
            </div>
            <div class="col-xl-12">
                <div class="input-group mb-3">
                    <span class="input-group-text" id="email">Email: </span>
                    <input type="text" class="form-control" id="email" placeholder="Email" wire:model="email">
                </div>
            </div>  
        </div>
    </div>
</div>