    
    // const UrlBase = "http://localhost/vista/Router.php/";
    import { APP_ENV }        from './Config/ConfigEntorno.js';
    import { MostrarMensaje } from './Modal.js';
    const UrlBase = APP_ENV.API_BASE_URL;
    console.log("URL Base: "+APP_ENV.API_BASE_URL);
    

    async function PostData(servicio,postData){
        // try{
        const controlador=servicio.split("/")[0];
        const accion=servicio.split("/")[1];
        const parametros=`?controlador=${controlador}&accion=${accion}`;
        const url=UrlBase +parametros;
        const opciones= {
                    method: 'POST', 
                    headers: {
                        'Content-Type': 'application/json', 
                    },
                    body: JSON.stringify(postData), 
                }
        console.log("POST-> "+url);
        const respuesta= await fetch(url, opciones)
        console.log("Termino POST");
        console.log(respuesta);
        let data;
        try {
                data = await respuesta.json();
                console.log("terminó await respuesta");
                console.log(data);
            }catch {
                data = { mensaje: 'Respuesta no válida del servidor', codigo: 'PARSE_ERROR' };
            }

        if (!respuesta.ok || data.success === false) {
            // 👇 Mapeamos el error del backend al modal
            const tipo    = respuesta.status === 422 ? 'warning' : 'error';
            const titulo  = data.codigo === 'VALIDATION_ERROR'
                            ? 'Errores de validación'
                            : data.codigo === 'NOT_FOUND'
                            ? 'No encontrado'
                            : 'Error';

            // Si vienen errores por campo, los unimos en el mensaje
            let mensaje = data.mensaje || 'Ocurrió un error inesperado.';
            if (Array.isArray(data.errores) && data.errores.length > 0) {
                mensaje = data.errores.map(e =>
                typeof e === 'string' ? `• ${e}` : `• ${e.campo ?? ''}: ${e.mensaje ?? e}`
                ).join('\n');
            }

            MostrarMensaje(tipo, titulo, mensaje);
            // throw new Error(data.mensaje || 'Error de API');
        }
        return data;
    }

     async function getData(servicio) {
    try{
        const controlador=servicio.split("/")[0];
        const accion=servicio.split("/")[1];
        let par="";
        
        if(servicio.split("/").length >2){
            par="&"+servicio.split("/")[2];
            // par="&"+par;
        }
        
        const parametros=`?controlador=${controlador}&accion=${accion}${par}`;
        const url=UrlBase +parametros;
        console.log("GET -> "+url);
        const opciones= {
                    method: 'GET', 
                    headers: {
                        'Content-Type': 'application/json', 
                    },
        }
        const response= await fetch(url,opciones)
       
        if (!response.ok) {
            throw new Error( `Error HTTP: ${response.status}`);
            // console.log(response);
         }
    
        return await response.json();
    
        }catch (error) {
            console.log('Error en GET:', error);
            MostrarMensaje('error','Error de red',error.message)
        }
    
    }

    
//  window.PostData = PostData;
    
    export {PostData,getData};