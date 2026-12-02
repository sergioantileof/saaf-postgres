@props(['html' => null, 'alto' => 420])
{{--
    Muestra el HTML de un correo recibido de forma aislada (SEGURIDAD: evita XSS).
    El contenido se carga en un iframe con "sandbox": no ejecuta scripts, no accede a la
    sesión ni al DOM de la plataforma. Los enlaces se abren en una pestaña nueva.
    Uso: <x-web.email-html :html="$email->cuerpo" />
--}}
@if (filled($html))
    <iframe
        sandbox="allow-popups allow-popups-to-escape-sandbox"
        referrerpolicy="no-referrer"
        srcdoc="{{ '<base target="_blank"><meta charset="utf-8">' . $html }}"
        title="Contenido del correo"
        style="width: 100%; min-height: {{ (int) $alto }}px; border: 0; resize: vertical; overflow: auto; background: #fff;"
    ></iframe>
@endif
