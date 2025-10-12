
<meta name="csrf-token" content="{{ csrf_token() }}">

<h1>Bienvenido Administrador</h1>
<button onclick="logout()">Cerrar sesión</button>

<p>Este es el panel de administración.</p>



<script>
function logout() {
    fetch('/api/logout', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        window.location.href = '/login';
    })
    .catch(err => console.error(err));
}
</script>
