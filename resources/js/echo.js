import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;
Pusher.logToConsole = true;

console.log('Initializing Echo...');
window.Echo = new Echo({
    broadcaster: "pusher",
    key: "a751bc5736189e6fde67" ,
    cluster: "mt1",
    forceTLS: false,
});

console.log('Subscribing to users channel...');

window.Echo.channel('users')
    .listen('.UserEvent', (e) => {
        console.log('Event received:', e);
        alert('Event received: ' + e.message);
    })
    .error((error) => {
        console.error('Channel error:', error);
    });

console.log('Subscription setup complete');