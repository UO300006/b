// -*- coding: utf-8 -*-
"use strict";

/**
 * ============================================================
 * MÓDULO: Gestor de Rutas Turísticas
 * ============================================================
 * Descripción:
 *   Módulo orientado a objetos que gestiona la carga y
 *   visualización de rutas turísticas a partir de un
 *   archivo XML. Usa jQuery encapsulado en clases
 *   para manipular el DOM sin usar paradigma procedimental.
 *   Usa Mapbox para visualizar los mapas KML.
 *
 * Características:
 *   - Carga asíncrona de XML con jQuery.ajax()
 *   - Generación de HTML dinámico mediante jQuery
 *   - Visualización de mapas con Mapbox y KML
 *   - Carga e inserción de gráficos de altimetría en SVG
 *   - Completamente orientado a objetos
 *
 * Autor: Iyán Díaz Pereda
 * ============================================================
 */

(function() {
    "use strict";

    // Prevenir ejecución múltiple del mismo módulo
    if (window.GestorRutasCargado) return;
    window.GestorRutasCargado = true;

    // Token de Mapbox
    const MAPBOX_TOKEN = "";

    /**
     * ============================================================
     * CLASE: GestorCoordenadasGeograficas
     * ============================================================
     * Responsabilidad: Gestionar operaciones con coordenadas
     *                  geográficas para calcular bounding boxes
     */
    class GestorCoordenadasGeograficas {
        constructor(coordenadas = []) {
            this.coordenadas = coordenadas;
        }

        calcularBoundingBox(margen = 0.2) {
            if (this.coordenadas.length === 0) {
                return null;
            }

            let minLat = Infinity;
            let maxLat = -Infinity;
            let minLon = Infinity;
            let maxLon = -Infinity;

            this.coordenadas.forEach(coord => {
                minLat = Math.min(minLat, coord.lat);
                maxLat = Math.max(maxLat, coord.lat);
                minLon = Math.min(minLon, coord.lon);
                maxLon = Math.max(maxLon, coord.lon);
            });

            const latMargin = Math.max((maxLat - minLat) * margen, 0.005);
            const lonMargin = Math.max((maxLon - minLon) * margen, 0.005);

            return {
                minLat: minLat - latMargin,
                maxLat: maxLat + latMargin,
                minLon: minLon - lonMargin,
                maxLon: maxLon + lonMargin
            };
        }
    }

    /**
     * ============================================================
     * CLASE: GeneradorMapasInteractivos
     * ============================================================
     * Responsabilidad: Generar mapas con Mapbox y visualizar KML
     */
    class GeneradorMapasInteractivos {
        constructor(nombreRuta, coordenadas, kmlFile) {
            this.nombreRuta = nombreRuta;
            this.coordenadas = coordenadas;
            this.kmlFile = kmlFile;
            this.gestorCoordenadas = new GestorCoordenadasGeograficas(coordenadas);
            this.mapId = "mapa-" + Math.random().toString(36).substr(2, 9);
        }

        generarMapaDiv() {
            const bbox = this.gestorCoordenadas.calcularBoundingBox();
            if (!bbox) return jQuery("<div>").text("No hay coordenadas para mostrar el mapa");

            // Crear el div del mapa con ID único (el CSS está en layout.css)
            const mapDiv = jQuery("<div>").attr("id", this.mapId);

            // Inicializar el mapa después de un pequeño retardo
            setTimeout(() => {
                this.#inicializarMapa(bbox);
            }, 100);

            return mapDiv;
        }

        #inicializarMapa(bbox) {
            // Calcular centro del bounding box
            const centerLat = (bbox.minLat + bbox.maxLat) / 2;
            const centerLon = (bbox.minLon + bbox.maxLon) / 2;

            // Establecer token de Mapbox
            mapboxgl.accessToken = MAPBOX_TOKEN;

            // Inicializar el mapa
            this.mapa = new mapboxgl.Map({
                container: this.mapId,
                style: "mapbox://styles/mapbox/streets-v12",
                center: [centerLon, centerLat],
                zoom: 12,
                attributionControl: true
            });

            // Cargar el KML cuando el mapa esté listo
            this.mapa.on("load", () => {
                if (this.kmlFile) {
                    this.#cargarKML();
                }

                // Ajustar el mapa al bounding box de los hitos
                const bounds = new mapboxgl.LngLatBounds(
                    [bbox.minLon, bbox.minLat],
                    [bbox.maxLon, bbox.maxLat]
                );
                this.mapa.fitBounds(bounds, { padding: 40 });
            });
        }

        #cargarKML() {
            fetch("xml/" + this.kmlFile)
                .then(response => response.text())
                .then(kmlText => {
                    this.#procesarKML(kmlText);
                })
                .catch(error => {
                    console.error("Error cargando KML:", error);
                    this.#dibujarRutaHitos();
                });
        }

        #procesarKML(textoKML) {
            const parser = new DOMParser();
            const xml = parser.parseFromString(textoKML, "application/xml");

            // Extraer todas las coordenadas de los Placemarks
            const coordenadasTrazado = [];
            const marcadores = [];
            const placemarks = xml.querySelectorAll("Placemark");

            placemarks.forEach(placemark => {
                const nombreElement = placemark.querySelector("name");
                const nombre = nombreElement ? nombreElement.textContent : "";
                const coordsElement = placemark.querySelector("coordinates");
                if (coordsElement) {
                    const coordsTexto = coordsElement.textContent.trim();
                    const puntos = coordsTexto.split(/\s+/);
                    puntos.forEach(punto => {
                        const [lon, lat] = punto.split(",");
                        if (lon && lat) {
                            coordenadasTrazado.push([parseFloat(lon), parseFloat(lat)]);
                            // Si es un punto individual (no una línea) o tiene nombre, lo añadimos como marcador
                            if (nombre || puntos.length === 1) {
                                marcadores.push({
                                    lon: parseFloat(lon),
                                    lat: parseFloat(lat),
                                    nombre: nombre
                                });
                            }
                        }
                    });
                }
            });

            if (coordenadasTrazado.length > 0) {
                this.#dibujarLinea(coordenadasTrazado);
            }

            if (marcadores.length > 0) {
                this.#dibujarMarcadores(marcadores);
            } else {
                this.#dibujarRutaHitos();
            }
        }

        #dibujarLinea(coordenadas) {
            // Añadir la fuente y la capa de línea
            this.mapa.addSource("ruta-" + this.mapId, {
                type: "geojson",
                data: {
                    type: "Feature",
                    geometry: {
                        type: "LineString",
                        coordinates: coordenadas
                    }
                }
            });

            this.mapa.addLayer({
                id: "linea-" + this.mapId,
                type: "line",
                source: "ruta-" + this.mapId,
                paint: {
                    "line-color": "#1d3557",
                    "line-width": 4
                }
            });

            // Ajustar el mapa al trazado
            const bounds = new mapboxgl.LngLatBounds();
            coordenadas.forEach(c => bounds.extend(c));
            this.mapa.fitBounds(bounds, { padding: 40 });
        }

        #dibujarMarcadores(marcadores) {
            // Añadir marcadores con sus nombres
            marcadores.forEach(marcador => {
                const color = marcador.nombre ? "#e63946" : "#457b9d";
                const marker = new mapboxgl.Marker({ color: color })
                    .setLngLat([marcador.lon, marcador.lat]);
                
                if (marcador.nombre) {
                    marker.setPopup(new mapboxgl.Popup().setText(marcador.nombre));
                }
                
                marker.addTo(this.mapa);
            });
        }

        #dibujarRutaHitos() {
            // Si no hay KML, dibujar una línea entre los hitos del XML
            const coordsHitos = this.coordenadas.map(c => [c.lon, c.lat]);

            if (coordsHitos.length > 1) {
                this.#dibujarLinea(coordsHitos);

                // Añadir marcadores para cada hito
                this.coordenadas.forEach((coord, index) => {
                    new mapboxgl.Marker({ color: "#e63946" })
                        .setLngLat([coord.lon, coord.lat])
                        .setPopup(new mapboxgl.Popup().setText("Hito " + (index + 1)))
                        .addTo(this.mapa);
                });
            }
        }
    }

    /**
     * ============================================================
     * CLASE: CargadorSVGAltimetria
     * ============================================================
     * Responsabilidad: Cargar y insertar archivos SVG de
     *                  altimetría en el DOM de forma asíncrona
     */
    class CargadorSVGAltimetria {
        constructor(rutaArchivo, contenedor) {
            this.rutaArchivo = rutaArchivo;
            this.contenedor = contenedor;
        }

        cargar() {
            if (!this.rutaArchivo || this.rutaArchivo.trim() === "") {
                this.contenedor.append(jQuery("<p>").text("No hay datos de altimetría disponibles para esta ruta."));
                return;
            }

            jQuery.ajax({
                type: "GET",
                url: "xml/" + this.rutaArchivo,
                dataType: "text",
                context: this,
                success: this.#manejarExito,
                error: this.#manejarError
            });
        }

        #manejarExito(svgData) {
            // Usar DOMParser para parsear el SVG correctamente
            const parser = new DOMParser();
            const doc = parser.parseFromString(svgData, "image/svg+xml");
            const svgElement = doc.documentElement;

            // Añadir atributos para hacer el SVG responsive
            const width = svgElement.getAttribute("width");
            const height = svgElement.getAttribute("height");
            if (width && height) {
                svgElement.setAttribute("viewBox", `0 0 ${width} ${height}`);
            }
            svgElement.setAttribute("width", "100%");
            svgElement.removeAttribute("height");

            // Insertar el SVG en el contenedor
            this.contenedor.get(0).appendChild(svgElement);
        }

        #manejarError(xhr, status, error) {
            const mensaje = jQuery("<p>").html(
                "Error al cargar la altimetría: " +
                (this.rutaArchivo || "ruta desconocida")
            );
            this.contenedor.append(mensaje);
            console.error("Error cargando SVG:", status, error);
        }
    }

    /**
     * ============================================================
     * CLASE: ConstructorSeccionRuta
     * ============================================================
     * Responsabilidad: Construir la sección HTML completa de
     *                  una ruta utilizando jQuery, a partir de
     *                  datos extraídos del XML
     */
    class ConstructorSeccionRuta {
        constructor(nodoRutaXml) {
            this.nodoRutaXml = nodoRutaXml;
            this.datos = this.#extraerDatos();
        }

        #extraerDatos() {
            const $ruta = this.nodoRutaXml;

            const datos = {
                nombre: $ruta.find("nombre").text(),
                tipo: $ruta.find("tipo").text(),
                transporte: $ruta.find("transporte").text(),
                duracion: $ruta.find("duracion").text(),
                agencia: $ruta.find("agencia").text(),
                descripcion: $ruta.find("descripcion").text().trim(),
                personas: $ruta.find("personasAdecuadas").text(),
                inicio: $ruta.find("lugarInicio").text(),
                recomendacion: $ruta.find("recomendacion").text(),
                kmlFile: $ruta.find("planimetria").text(),
                svgFile: $ruta.find("altimetria").text(),
                hitos: [],
                referencias: []
            };

            // Extraer coordenadas iniciales
            const $coords = $ruta.find("coordenadasInicio");
            datos.latInicio = $coords.find("latitud").text();
            datos.lonInicio = $coords.find("longitud").text();
            datos.altInicio = $coords.find("altitud").text();

            // Extraer hitos
            $ruta.find("hitos hito").each(function() {
                const $hito = jQuery(this);
                const $coordsHito = $hito.find("coordenadasHito");
                datos.hitos.push({
                    nombre: $hito.find("nombreHito").text(),
                    descripcion: $hito.find("descripcionHito").text(),
                    distancia: $hito.find("distancia").text(),
                    lat: parseFloat($coordsHito.find("latitud").text()),
                    lon: parseFloat($coordsHito.find("longitud").text()),
                    alt: parseFloat($coordsHito.find("altitud").text())
                });
            });

            // Extraer referencias
            $ruta.find("referencias referencia").each(function() {
                datos.referencias.push(jQuery(this).text());
            });

            return datos;
        }

        construir() {
            const section = jQuery("<section>");

            // Título
            section.append(jQuery("<h2>").text(this.datos.nombre));

            // Información General
            section.append(this.#construirSeccionInfo());

            // Hitos
            if (this.datos.hitos.length > 0) {
                section.append(this.#construirSeccionHitos());
            }

            // Mapa
            section.append(this.#construirSeccionMapa());

            // Altimetría
            section.append(this.#construirSeccionAltimetria());

            // Referencias
            if (this.datos.referencias.length > 0) {
                section.append(this.#construirSeccionReferencias());
            }

            return section;
        }

        #construirSeccionInfo() {
            const section = jQuery("<section>");
            section.append(jQuery("<h3>").text("Información General"));

            const ul = jQuery("<ul>");
            ul.append(jQuery("<li>").html("Tipo: " + this.datos.tipo));
            ul.append(jQuery("<li>").html("Transporte: " + this.datos.transporte));
            ul.append(jQuery("<li>").html("Duración: " + this.datos.duracion));
            ul.append(jQuery("<li>").html("Agencia: " + this.datos.agencia));
            ul.append(jQuery("<li>").html("Lugar de inicio: " + this.datos.inicio));
            ul.append(jQuery("<li>").html(
                "Coordenadas iniciales: " +
                this.datos.latInicio + ", " + this.datos.lonInicio +
                " (" + this.datos.altInicio + "m)"
            ));

            section.append(ul);

            const p1 = jQuery("<p>")
                .html("Descripción: " + this.datos.descripcion);
            const p2 = jQuery("<p>")
                .html("Adecuado para: " + this.datos.personas);
            const p3 = jQuery("<p>")
                .html("Recomendación: " + this.datos.recomendacion + "/10");

            section.append(p1).append(p2).append(p3);

            return section;
        }

        #construirSeccionHitos() {
            const section = jQuery("<section>");
            section.append(jQuery("<h3>").text("Hitos de la Ruta"));

            const ol = jQuery("<ol>");

            this.datos.hitos.forEach(hito => {
                const li = jQuery("<li>").html(
                    "" + hito.nombre + "<br>" +
                    hito.descripcion + "<br>" +
                    "<em>Altitud: " + hito.alt + "m | Distancia: " + hito.distancia + "</em>"
                );
                ol.append(li);
            });

            section.append(ol);
            return section;
        }

        #construirSeccionMapa() {
            const section = jQuery("<section>");
            section.append(jQuery("<h3>").text("Planimetría (Mapa)"));

            // Extraer coordenadas para el mapa
            const coordenadas = this.datos.hitos.map(h => ({
                lat: h.lat,
                lon: h.lon,
                alt: h.alt
            }));

            // Generar mapa
            const generador = new GeneradorMapasInteractivos(
                this.datos.nombre,
                coordenadas,
                this.datos.kmlFile
            );
            const mapaDiv = generador.generarMapaDiv();

            section.append(mapaDiv);
            return section;
        }

        #construirSeccionAltimetria() {
            const section = jQuery("<section>");
            section.append(jQuery("<h3>").text("Altimetría (Perfil)"));

            const cargador = new CargadorSVGAltimetria(this.datos.svgFile, section);
            cargador.cargar();

            return section;
        }

        #construirSeccionReferencias() {
            const section = jQuery("<section>");
            section.append(jQuery("<h3>").text("Referencias"));

            const ul = jQuery("<ul>");

            this.datos.referencias.forEach(ref => {
                const li = jQuery("<li>").html(
                    '<a href="' + jQuery.escapeSelector(ref) + '" target="_blank">' + ref + '</a>'
                );
                ul.append(li);
            });

            section.append(ul);
            return section;
        }
    }

    /**
     * ============================================================
     * CLASE: GestorRutasTuristicas
     * ============================================================
     * Responsabilidad: Orquestar la carga del XML y la
     *                  visualización de todas las rutas
     */
    class GestorRutasTuristicas {
        constructor(rutaXml = "xml/rutas.xml") {
            this.rutaXml = rutaXml;
            this.main = jQuery("main");
        }

        iniciar() {
            if (this.main.length === 0) {
                console.error("No se encontró elemento <main> en el HTML");
                return;
            }

            console.log("Iniciando gestor de rutas desde:", this.rutaXml);
            this.#cargarXml();
        }

        #cargarXml() {
            jQuery.ajax({
                type: "GET",
                url: this.rutaXml,
                dataType: "xml",
                context: this,
                success: this.#manejarExitoXml,
                error: this.#manejarErrorXml
            });
        }

        #manejarExitoXml(xml) {
            console.log("XML cargado exitosamente");
            this.#procesarRutas(xml);
        }

        #manejarErrorXml(xhr, status, error) {
            const p = jQuery("<p>")
                .html("Error al cargar las rutas: " + status);
            this.main.append(p);
            console.error("Error cargando XML:", status, error);
        }

        #procesarRutas(xml) {
            const $xml = jQuery(xml);
            const rutas = $xml.find("ruta");

            console.log("Se encontraron " + rutas.length + " rutas");

            if (rutas.length === 0) {
                console.warn("No hay rutas en el XML");
                return;
            }

            rutas.each((index, element) => {
                const $nodoRuta = jQuery(element);
                const constructor = new ConstructorSeccionRuta($nodoRuta);
                const seccion = constructor.construir();
                this.main.append(seccion);
            });

            console.log("Procesamiento de rutas completado");
        }
    }

    /**
     * ============================================================
     * INICIALIZACIÓN DEL MÓDULO
     * ============================================================
     * Espera a que jQuery esté disponible antes de iniciar
     */
    const inicializarModulo = () => {
        if (typeof jQuery === 'undefined') {
            // Reintentar en 100ms
            setTimeout(inicializarModulo, 100);
            return;
        }

        console.log("jQuery disponible, inicializando gestor de rutas");
        jQuery(document).ready(function() {
            const gestor = new GestorRutasTuristicas("xml/rutas.xml");
            gestor.iniciar();
        });
    };

    console.log("Script rutas.js cargado y ejecutándose");
    inicializarModulo();
})();
