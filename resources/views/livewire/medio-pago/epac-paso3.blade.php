<div>
    <x-jet.header-logo-app-publica />

    <div class="card custom-card p-3">
        <h6>Responde las preguntas que se presentan:</h6>
        <div class="row my-2">

            <div class="col-12 m-3">
                <h6 class="my-3">Pregunta 1</h6>
                <div class="px-4">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="pregunta1">
                        <label class="form-check-label" for="flexRadioDefault1">Respuesta 1.1</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="pregunta1">
                        <label class="form-check-label" for="flexRadioDefault2">Respuesta 1.2</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="pregunta1">
                        <label class="form-check-label" for="flexRadioDefault2">Respuesta 1.3</label>
                    </div>
                </div>
            </div>

            <div class="col-12 m-3">
                <h6 class="my-3">Pregunta 2</h6>
                <div class="px-4">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="pregunta2">
                        <label class="form-check-label" for="flexRadioDefault1">Respuesta 2.1</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="pregunta2">
                        <label class="form-check-label" for="flexRadioDefault2">Respuesta 2.2</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="pregunta2">
                        <label class="form-check-label" for="flexRadioDefault2">Respuesta 2.3</label>
                    </div>
                </div>
            </div>


            <div class="col-12 m-3">
                <h6 class="my-3">Pregunta 3</h6>
                <div class="px-4">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="pregunta3">
                        <label class="form-check-label" for="flexRadioDefault1">Respuesta 3.1</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="pregunta3">
                        <label class="form-check-label" for="flexRadioDefault2">Respuesta 3.2</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="pregunta3">
                        <label class="form-check-label" for="flexRadioDefault2">Respuesta 3.3</label>
                    </div>
                </div>
            </div>

            <div class="col-12 mx-3 my-1">
                <button type="button" wire:click="enviarRespuestas" class="btn btn-success-light my-2 w-100" wire:loading.attr="disabled" wire:target="enviarRespuestas">
                    Enviar Respuestas
                </button>
            </div>

        </div>
    </div>
</div>
