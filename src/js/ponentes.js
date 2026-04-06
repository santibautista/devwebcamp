(function(){
    const ponentesInput= document.querySelector('#ponentes');

    if(ponentesInput){
        let ponentes= [];
        let ponentesFiltrados= [];
        const listadoPonentes = document.querySelector('#listado-ponentes')
        const ponenteInputHiddden= document.querySelector('[name="ponente_id"]')
        
        ponentesInput.addEventListener('input', buscarPonentes);

        obtenerPonentes();

        if(ponenteInputHiddden.value){
            (async ()=>{
                const ponente= await obtenerPonente(ponenteInputHiddden.value);
                const {nombre, apellido}= ponente;
                const ponenteDOM= document.createElement('LI');
                ponenteDOM.classList.add('listado-ponentes__ponente--seleccionado');
                ponenteDOM.textContent= `${nombre} ${apellido}`;

                listadoPonentes.appendChild(ponenteDOM);
            })();
        }

        async function obtenerPonentes(){
            const url= '/api/ponentes';
            const respuesta= await fetch(url);
            const resultados= await respuesta.json();

            formatearPonentes(resultados);
        }

        async function obtenerPonente(id){
            const url= `/api/ponente?id=${id}`;
            const respuesta= await fetch(url);
            const resultado= await respuesta.json();

            return resultado;
        }

        function formatearPonentes(arrayPonentes= []){
            ponentes= arrayPonentes.map(ponente=> {
                return{
                    nombre: `${ponente.nombre.trim()} ${ponente.apellido.trim()}`,
                    id: ponente.id
                }
            })
        }

        function buscarPonentes(e){
            const busqueda= e.target.value;
            if(busqueda.length >= 2){
                const q = busqueda.toLowerCase();
                ponentesFiltrados= ponentes.filter(ponente=> {
                    if(ponente.nombre.toLowerCase().includes(q)){
                        return ponente;
                    }
                })
            }else{
                ponentesFiltrados= [];
            }
            mostrarPonentes();
        }

        function mostrarPonentes(){
            while(listadoPonentes.firstChild) {
                listadoPonentes.removeChild(listadoPonentes.firstChild)
            }

            if(ponentesFiltrados.length > 0){
                ponentesFiltrados.forEach(ponente=> {
                    const ponenteHTML = document.createElement('LI')
                    ponenteHTML.classList.add('listado-ponentes__ponente')
                    ponenteHTML.textContent = ponente.nombre
                    ponenteHTML.dataset.ponenteId= ponente.id
                    ponenteHTML.onclick= seleccionarPonente
                    listadoPonentes.appendChild(ponenteHTML)
                })
            }else{
                const noResultados = document.createElement('P')
                noResultados.classList.add('listado-ponentes__no-resultado')
                noResultados.textContent = 'No hay resultados para tu búsqueda'
                listadoPonentes.appendChild(noResultados)      
            }
        }

        function seleccionarPonente(e){
            const ponente= e.target;

            const ponentePrevio= document.querySelector('.listado-ponentes__ponente--seleccionado')
            if(ponentePrevio){
                ponentePrevio.classList.remove('listado-ponentes__ponente--seleccionado')
            }

            ponente.classList.add('listado-ponentes__ponente--seleccionado')
            ponenteInputHiddden.value= ponente.dataset.ponenteId
        }


    }


})();