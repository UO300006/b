class Noticias {

    #miClaveAPI;
    #busqueda;
    #url;

    constructor() {
        this.#miClaveAPI = "Cz0hmWvvZyRW7nJKQHbYjCmLe8EdhiYmoIHYdYne";
        this.#busqueda = "badajoz";
        this.#url = `https://api.thenewsapi.com/v1/news/all?locale=es&language=es&search=${this.#busqueda}&api_token=${this.#miClaveAPI}`;
    }

    buscar() {
        fetch(this.#url)
            .then(respuesta => {
                if (!respuesta.ok) {
                    throw new Error("Error en la respuesta del servidor");
                }
                return respuesta.json();
            })
            .then(datos => {
                this.#procesarInformacion(datos);
            })
            .catch(error => {
                console.log("Error al obtener las noticias:", error);
            });
    }

    #procesarInformacion(datos) {
        const encabezado = $("<h2></h2>").text("Noticias de Badajoz");
        const $contenedorNoticias = $("<section></section>");
        $contenedorNoticias.append(encabezado);

        datos.data.forEach(noticia => {
            const $articulo = $("<section></section>");
            $articulo.append(
                $("<h3></h3>").text(noticia.title),
                $("<p></p>").text(noticia.description),
                $("<a></a>")
                    .attr("href", noticia.url)
                    .attr("target", "_blank")
                    .text("Leer noticia completa"),
                $("<p></p>").text("Fuente: " + noticia.source)
            );
            $contenedorNoticias.append($articulo);
        });

        $("main").append($contenedorNoticias);
    }

}

// Ejecutar cuando el DOM esté listo
$(document).ready(() => {
    new Noticias().buscar();
});