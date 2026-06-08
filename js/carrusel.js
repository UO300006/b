class Carrusel {

    #actual;
    #maximo;
    #fotos = [];
    #imagenActual;

    constructor() {
        this.#actual = 0;
        this.#maximo = 4;
        this.#fotos = [
            "multimedia/badajoz1.jpg",
            "multimedia/badajoz2.jpg",
            "multimedia/badajoz3.jpg",
            "multimedia/badajoz4.jpg",
            "multimedia/badajoz.png"
        ];
    }

    getFotografias() {
        this.#mostrarFotografias();
    }

    #mostrarFotografias() {
        const $contenedorFotos = $("<section></section>");
        const encabezado = $("<h2></h2>").text("Imágenes de Badajoz");

        const imagen = $("<img>");
        imagen.attr("alt", "Imagen de Badajoz 1");
        imagen.attr("src", this.#fotos[this.#actual]);
        this.#imagenActual = imagen;

        $contenedorFotos.append(encabezado, imagen);

        setInterval(this.#cambiarFotografia.bind(this), 3000);
        $("main").append($contenedorFotos);
    }

    #cambiarFotografia() {
        this.#actual++;
        if (this.#actual > this.#maximo) this.#actual = 0;
        this.#imagenActual.attr("src", this.#fotos[this.#actual]);
        const textoAlt = this.#actual === 4 ? "Mapa de Badajoz" : `Imagen de Badajoz ${this.#actual + 1}`;
        this.#imagenActual.attr("alt", textoAlt);
    }

}
$(document).ready(() => {
    new Carrusel().getFotografias();
});