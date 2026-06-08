// Datos personales: Iyán Díaz Pereda UOXXXXXX
"use strict";

/**
 * Clase que gestiona un quiz de 10 preguntas sobre Badajoz.
 */
class Juego {
    #preguntas;
    #puntuacion;
    #contenedorJuego;
    #formElement;
    #h2Juego;

    constructor() {
        this.#preguntas = [
            {
                pregunta: "¿Qué producto derivado del cerdo ibérico es típico de Badajoz?",
                opciones: ["Jamón Serrano", "Jamón Ibérico Dehesa de Extremadura", "Chorizo de Cantabria", "Morcilla de Burgos", "Lomo embuchado"],
                correcta: 1
            },
            {
                pregunta: "¿Cuál es un plato tradicional de Badajoz?",
                opciones: ["Paella Valenciana", "Migas extremeñas", "Gazpacho Andaluz", "Cocido Madrileño", "Fabada Asturiana"],
                correcta: 1
            },
            {
                pregunta: "¿Qué ruta turística de Badajoz visita monumentos históricos?",
                opciones: ["Ruta de la Costa", "Ruta Monumental de Badajoz", "Ruta del Vino", "Ruta de los Castillos", "Ruta Senderista"],
                correcta: 1
            },
            {
                pregunta: "¿Qué embalse importante está cerca de Badajoz?",
                opciones: ["Embalse de Orellana", "Embalse de Alqueva", "Embalse de Ricobayo", "Embalse de Iznájar", "Embalse de Valdecañas"],
                correcta: 1
            },
            {
                pregunta: "¿Qué tipo de clima predomina en Badajoz?",
                opciones: ["Clima oceánico", "Clima mediterráneo continental", "Clima tropical", "Clima árido", "Clima polar"],
                correcta: 1
            },
            {
                pregunta: "¿Cuántos días de previsión meteorológica se ofrecen?",
                opciones: ["3 días", "5 días", "7 días", "10 días", "14 días"],
                correcta: 2
            },
            {
                pregunta: "¿Qué formato se usa para la altimetría de las rutas?",
                opciones: ["PNG", "SVG", "JPG", "PDF", "GIF"],
                correcta: 1
            },
            {
                pregunta: "¿Qué sección permite consultar las rutas turísticas?",
                opciones: ["Inicio", "Gastronomía", "Rutas", "Meteorología", "Ayuda"],
                correcta: 2
            },
            {
                pregunta: "¿Qué formato se usa para la planimetría de las rutas?",
                opciones: ["KML", "XML", "JSON", "CSV", "TXT"],
                correcta: 0
            },
            {
                pregunta: "¿Cuál es el título de la página principal?",
                opciones: ["Badajoz-Inicio", "Badajoz-Desktop", "Turismo Badajoz", "Ciudad de Badajoz", "Badajoz-Web"],
                correcta: 1
            }
        ];
        this.#puntuacion = 0;
        // Seleccionamos el h2 "Juego" y luego el main para insertar después
        const main = document.querySelector("main");
        const h2Juego = main.querySelector("h2");
        this.#contenedorJuego = main;
        this.#h2Juego = h2Juego;
        this.#formElement = null;
    }

    inicializar() {
        // Eliminar cualquier contenido anterior del juego después del h2
        let siguiente = this.#h2Juego.nextSibling;
        while (siguiente) {
            let temp = siguiente.nextSibling;
            this.#contenedorJuego.removeChild(siguiente);
            siguiente = temp;
        }
        
        const section = document.createElement("section");
        const h2 = document.createElement("h2");
        h2.textContent = "Test de Conocimientos: Badajoz";
        section.appendChild(h2);

        this.#formElement = document.createElement("form");
        
        this.#preguntas.forEach((p, index) => {

            const fieldset = document.createElement("fieldset");

            const legend = document.createElement("legend");
            legend.textContent = (index + 1) + ". " + p.pregunta;
            fieldset.appendChild(legend);

            p.opciones.forEach((opcion, i) => {
                const label = document.createElement("label");

                const input = document.createElement("input");
                input.type = "radio";
                input.name = "pregunta" + index;
                input.value = i;
                input.required = true;

                label.appendChild(input);
                label.appendChild(  
                    document.createTextNode(" " + opcion)
                );

                fieldset.appendChild(label);
                fieldset.appendChild(document.createElement("br"));
            });

            this.#formElement.appendChild(fieldset);
        });

        const submitBtn = document.createElement("button");
        submitBtn.type = "submit";
        submitBtn.textContent = "Finalizar Juego";
        this.#formElement.appendChild(submitBtn);

        this.#formElement.addEventListener("submit", (e) => {
            e.preventDefault();
            this.#finalizarJuego();
        });

        section.appendChild(this.#formElement);
        // Insertar la sección después del h2 original
        this.#h2Juego.after(section);
    }

    #finalizarJuego() {
        this.#puntuacion = 0;
        
        this.#preguntas.forEach((p, index) => {
            const respuesta = document.querySelector("input[name='pregunta" + index + "']:checked");
            if (respuesta && parseInt(respuesta.value) === p.correcta) {
                this.#puntuacion++;
            }
        });

        this.#mostrarResultado();
    }

    #mostrarResultado() {
        this.#formElement.innerHTML = "";

        const h2Resultado = document.createElement("h2");
        h2Resultado.textContent = "¡Has sacado " + this.#puntuacion + " / 10 !";
        this.#formElement.appendChild(h2Resultado);
        
        const pAciertos = document.createElement("p");
        pAciertos.textContent = "Aciertos: " + this.#puntuacion;
        this.#formElement.appendChild(pAciertos);
        
        const pErrores = document.createElement("p");
        pErrores.textContent = "Errores: " + (10 - this.#puntuacion);
        this.#formElement.appendChild(pErrores);
        
        const resetBtn = document.createElement("button");
        resetBtn.type = "button";
        resetBtn.textContent = "Volver a jugar";
        resetBtn.addEventListener("click", () => this.inicializar());
        this.#formElement.appendChild(resetBtn);
    }
}

document.addEventListener("DOMContentLoaded", () => {
    const juego = new Juego();
    juego.inicializar();
});