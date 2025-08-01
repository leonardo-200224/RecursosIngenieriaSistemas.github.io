
var subjects = [];

var AsignaturasContainer = document.getElementById('subjects');
var searchInput = document.getElementById('search');

function getAsinaturas() {
 
    url = base_url + "/Configuraciones/Asignaturas/list";
    http.setUrl(url)
        .setMethod("GET")
        .send()
        .then(function (value) {
        
            value = JSON.parse(value);
            if (value.status == "ok") {
                data = value.data;
                subjects=data;
                displaySubjects(subjects);
            } else {
                console.log(value.msg);
            }
        });
}

function displaySubjects(Asignaturas) {
    AsignaturasContainer.innerHTML = '';
    Asignaturas.forEach(asignatura => {
        const col = document.createElement('div');
        col.className = 'col-md-4 mb-4';
        col.innerHTML = `
            <div class="card">
                <img src="${asignatura.enlace}" class="card-img-top subject-img" alt="${asignatura.NOMBRE_ASIG}">
                <div class="card-body text-center">
                    <h5 class="card-title">${asignatura.NOMBRE_ASIG}</h5>
                    <a href="${base_url}Asignatura/${asignatura.id}" class="btn btn-primary">Ver Recursos</a>
                </div>
            </div>
        `;
        AsignaturasContainer.appendChild(col);
    });
}

function filterSubjects() {
    const query = searchInput.value.toLowerCase();
    const filteredSubjects = subjects.filter(subject => subject.NOMBRE_ASIG.toLowerCase().includes(query));
    displaySubjects(filteredSubjects);
}

searchInput.addEventListener('input', filterSubjects);
getAsinaturas();
displaySubjects(subjects);