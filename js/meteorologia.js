class Meteorologia {

  #latitud = 38.8794;
  #longitud = -6.9700;
  #url = "https://api.open-meteo.com/v1/forecast";

  init() {
    this.#consultarMeteorologia();
  }

  #consultarMeteorologia() {
    $.ajax({
      url: this.#url,
      method: "GET",
      dataType: "json",
      data: {
        latitude: this.#latitud,
        longitude: this.#longitud,
        current_weather: true,
        daily: "temperature_2m_max,temperature_2m_min,precipitation_sum,weathercode,windspeed_10m_max",
        timezone: "Europe/Madrid",
        forecast_days: 7
      },
      success: (respuesta) => this.#procesarDatos(respuesta),
      error: () => this.#mostrarError("Error al obtener la información meteorológica de Badajoz.")
    });
  }

  #procesarDatos(datos) {
    this.#mostrarResumenActual(datos.current_weather);
    this.#mostrarPronostico(datos.daily);
  }

  #mostrarResumenActual(actual) {
    const section = $("<section>");
    section.append("<h3>Meteorología actual en Badajoz</h3>");
    section.append(`<p>Temperatura: ${actual.temperature} °C</p>`);
    section.append(`<p>Viento: ${actual.windspeed} km/h (${this.#direccionViento(actual.winddirection)})</p>`);
    section.append(`<p>Dirección del viento: ${this.#direccionViento(actual.winddirection)}</p>`);
    section.append(`<p>Estado: ${this.#descripcionCodigo(actual.weathercode)}</p>`);
    section.append(`<p>Hora de la lectura: ${this.#formatearHora(actual.time)}</p>`);
    $("main").append(section);
  }

  #mostrarPronostico(daily) {
    const section = $("<section>");
    section.append("<h3>Previsión meteorológica 7 días para Badajoz</h3>");

    daily.time.forEach((fecha, indice) => {
      section.append(`
        <article>
          <h4>${this.#formatearFecha(fecha)}</h4>
          <p>Máxima: ${daily.temperature_2m_max[indice]} °C</p>
          <p>Mínima: ${daily.temperature_2m_min[indice]} °C</p>
          <p>Precipitación prevista: ${daily.precipitation_sum[indice]} mm</p>
          <p>Viento máximo: ${daily.windspeed_10m_max[indice]} km/h</p>
          <p>Pronóstico: ${this.#descripcionCodigo(daily.weathercode[indice])}</p>
        </article>
      `);
    });

    $("main").append(section);
  }

  #mostrarError(mensaje) {
    const section = $("<section>");
    section.append(`<h3>Error</h3>`);
    section.append(`<p>${mensaje}</p>`);
    $("main").append(section);
  }

  #formatearHora(fechaISO) {
    return new Date(fechaISO).toLocaleTimeString("es-ES", {
      hour: "2-digit",
      minute: "2-digit"
    });
  }

  #formatearFecha(fecha) {
    return new Date(fecha + "T00:00:00").toLocaleDateString("es-ES", {
      weekday: "long",
      day: "2-digit",
      month: "2-digit"
    });
  }

  #direccionViento(grados) {
    const dirs = ["N", "NE", "E", "SE", "S", "SO", "O", "NO"];
    return dirs[Math.round(grados / 45) % 8];
  }

  #descripcionCodigo(codigo) {
    const mapa = {
      0: "Despejado",
      1: "Principalmente despejado",
      2: "Parcialmente nublado",
      3: "Cubierto",
      45: "Niebla",
      48: "Niebla con depositación",
      51: "Llovizna ligera",
      53: "Llovizna moderada",
      55: "Llovizna densa",
      56: "Llovizna helada ligera",
      57: "Llovizna helada densa",
      61: "Lluvia débil",
      63: "Lluvia moderada",
      65: "Lluvia fuerte",
      66: "Lluvia helada ligera",
      67: "Lluvia helada fuerte",
      71: "Nieve débil",
      73: "Nieve moderada",
      75: "Nieve fuerte",
      77: "Copo de nieve",
      80: "Chubascos ligeros",
      81: "Chubascos moderados",
      82: "Chubascos fuertes",
      85: "Nevadas ligeras",
      86: "Nevadas fuertes",
      95: "Tormenta eléctrica",
      96: "Tormenta eléctrica con granizo ligero",
      99: "Tormenta eléctrica con granizo fuerte"
    };
    return mapa[codigo] || "Meteorología desconocida";
  }
}

$(document).ready(() => {
  new Meteorologia().init();
});