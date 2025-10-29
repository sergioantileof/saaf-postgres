@props(['titulo', 'subtitulo'])

<div class="landing-banner" id="home">       
    <section class="section pb-0">
        <div class="container main-banner-container">
            <div class="row justify-content-center text-center">
                <div class="col-xxl-7 col-xl-7 col-lg-8">
                    <div class="">
                        <h5 class="landing-banner-heading mb-3">
                            <span class="text-white fw-bold">
                                {{ucwords($titulo)}}
                            </span>
                        </h5>
                        <p class="fs-18 mb-5 op-8 fw-normal text-fixed-white">
                            {{isset($subtitulo) ? $subtitulo : NULL}}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section> 
</div>