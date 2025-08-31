import Echo from 'laravel-echo';
import Pusher from 'pusher-js'; // O el paquete de tu broadcaster

window.Pusher = Pusher; // O tu broadcaster

window.Echo = new Echo({
    broadcaster: 'reverb', // O 'pusher'
    key: import.meta.env.VITE_REVERB_APP_KEY, // O tus variables de entorno de Pusher
    // ... otras configuraciones
});