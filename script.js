document.getElementById('appForm').addEventListener('submit', function(e) {
    e.preventDefault();

    // Obtiene los valores del formulario
    const appName = document.getElementById('appName').value;
    const appLink = document.getElementById('appLink').value;
    const appImage = document.getElementById('appImage').value;

    // Crea el elemento HTML para la nueva aplicación
    const newApp = document.createElement('div');
    newApp.classList.add('app-item');
    newApp.innerHTML = `
        <img src="${appImage}" alt="${appName}">
        <h3>${appName}</h3>
        <a href="${appLink}" target="_blank">Abrir Aplicación</a>
    `;

    // Añade la nueva aplicación al contenedor
    document.getElementById('app-list').appendChild(newApp);
 
    // Limpia el formulario
    document.getElementById('appForm').reset();
});
