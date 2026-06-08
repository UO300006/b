#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
xml2altimetria.py - Generador de gráficos SVG de altimetría a partir de XML de rutas

Descripción:
    Este script procesa el archivo rutas.xml y genera un archivo SVG
    para cada ruta que contiene un gráfico de altimetría (altitud vs distancia).
    El gráfico muestra los hitos como puntos etiquetados en el eje X.

Uso:
    python3 xml2altimetria.py

Salida:
    - altimetria_<nombre_ruta>.svg (uno por cada ruta en rutas.xml)

@version 2.0 2025
@author Iyán Díaz Pereda
"""

import xml.etree.ElementTree as ET
import os
import sys


def sanitize_filename(name):
    """
    Convierte un nombre en un nombre de archivo válido

    Args:
        name (str): Nombre a sanitizar

    Returns:
        str: Nombre sanitizado válido para usar como nombre de archivo
    """
    caracteres_invalidos = '<>:"/\\|?*'
    for char in caracteres_invalidos:
        name = name.replace(char, '_')
    return name.replace(' ', '_')


def generar_svg_altimetria(nombre_ruta, puntos, nombres_hitos=None):
    """
    Genera un SVG con el gráfico de altimetría de una ruta

    Args:
        nombre_ruta (str): Nombre de la ruta (para el título)
        puntos (list): Lista de altitudes (float)
        nombres_hitos (list, optional): Lista de nombres de hitos

    Returns:
        bool: True si el archivo se creó correctamente, False si hay error
    """
    if not puntos:
        return False

    # Dimensiones del gráfico
    width = 1200
    height = 400
    max_alt = max(puntos)
    min_alt = min(puntos)

    # Evitar división por cero si todos los puntos tienen la misma altitud
    if max_alt == min_alt:
        rango_alt = 1
        min_alt = min_alt - 50  # Añadir margen
        max_alt = max_alt + 50
    else:
        rango_alt = max_alt - min_alt

    # Márgenes y escalas
    margen_izq = 80
    margen_der = 50
    margen_sup = 60
    margen_inf = 100
    ancho_util = width - margen_izq - margen_der
    alto_util = height - margen_sup - margen_inf

    escala_x = ancho_util / (len(puntos) - 1) if len(puntos) > 1 else ancho_util
    escala_y = alto_util / rango_alt if rango_alt > 0 else alto_util

    # Iniciar SVG
    svg = [
        '<?xml version="1.0" encoding="UTF-8"?>',
        f'<svg xmlns="http://www.w3.org/2000/svg" width="{width}" height="{height}">',
        '  <style>',
        '    .grafico { font-family: Arial, sans-serif; font-size: 12px; }',
        '    .titulo { font-family: Arial, sans-serif; font-size: 16px; font-weight: bold; }',
        '    .eje-etiqueta { font-family: Arial, sans-serif; font-size: 11px; }',
        '  </style>',
        f'  <rect width="{width}" height="{height}" fill="white" stroke="black" stroke-width="1"/>',
    ]

    # Calcular puntos para la polilínea
    pts_svg = []
    for i, alt in enumerate(puntos):
        x = margen_izq + (i * escala_x)
        y = height - margen_inf - ((alt - min_alt) * escala_y)
        pts_svg.append(f"{x},{y}")

    # Crear el polígono de área bajo la línea
    area_puntos = [f"{margen_izq},{height - margen_inf}"]  # Inicio en base
    area_puntos.extend(pts_svg)
    area_puntos.append(f"{margen_izq + (len(puntos) - 1) * escala_x},{height - margen_inf}")

    # Área bajo la línea (relleno)
    svg.append('  <!-- Área de altimetría (relleno) -->')
    svg.append(f'  <polygon fill="rgba(100, 150, 255, 0.3)" points="' +
               ' '.join(area_puntos) + '" />')

    # Línea de altimetría
    svg.append('  <!-- Línea de altimetría -->')
    svg.append(f'  <polyline fill="none" stroke="#0066cc" stroke-width="3" points="' +
               ' '.join(pts_svg) + '" />')

    # Puntos de hitos
    svg.append('  <!-- Puntos de hitos -->')
    for i, alt in enumerate(puntos):
        x = margen_izq + (i * escala_x)
        y = height - margen_inf - ((alt - min_alt) * escala_y)
        svg.append(f'  <circle cx="{x}" cy="{y}" r="4" fill="#ff6600" stroke="darkred" stroke-width="2"/>')
        svg.append(f'  <text x="{x}" y="{y - 15}" text-anchor="middle" class="grafico">{int(alt)}m</text>')

    # Ejes
    svg.append('  <!-- Ejes -->')
    svg.append(f'  <line x1="{margen_izq}" y1="{height - margen_inf}" ' +
               f'x2="{width - margen_der}" y2="{height - margen_inf}" ' +
               'stroke="black" stroke-width="2"/>')  # Eje X
    svg.append(f'  <line x1="{margen_izq}" y1="{margen_sup}" ' +
               f'x2="{margen_izq}" y2="{height - margen_inf}" ' +
               'stroke="black" stroke-width="2"/>')  # Eje Y

    # Etiquetas del eje Y (altitudes)
    svg.append('  <!-- Etiquetas del eje Y (altitudes) -->')
    num_marcas_y = 6
    for i in range(num_marcas_y):
        alt_valor = min_alt + (i * (rango_alt / (num_marcas_y - 1)))
        y_pos = height - margen_inf - (i * (alto_util / (num_marcas_y - 1)))
        
        # Línea de cuadrícula
        svg.append(f'  <line x1="{margen_izq - 5}" y1="{y_pos}" ' +
                   f'x2="{margen_izq}" y2="{y_pos}" stroke="black" stroke-width="1"/>')
        
        # Etiqueta
        svg.append(f'  <text x="{margen_izq - 10}" y="{y_pos + 5}" ' +
                   f'text-anchor="end" class="eje-etiqueta">{int(alt_valor)}m</text>')

    # Etiquetas del eje X (hitos)
    svg.append('  <!-- Etiquetas del eje X (hitos) -->')
    if nombres_hitos:
        for i, nombre_hito in enumerate(nombres_hitos):
            if i < len(puntos):
                x = margen_izq + (i * escala_x)
                # Limitar nombre a 15 caracteres para que quepa
                nombre_corto = nombre_hito[:15] + ('...' if len(nombre_hito) > 15 else '')
                
                svg.append(f'  <g transform="translate({x}, {height - margen_inf + 15})">')
                svg.append(f'    <text x="0" y="0" text-anchor="middle" class="eje-etiqueta" ' +
                          f'transform="rotate(-45)">{nombre_corto}</text>')
                svg.append('  </g>')

    # Etiquetas de ejes
    svg.append('  <!-- Etiquetas de ejes -->')
    svg.append(f'  <text x="{margen_izq - 30}" y="20" text-anchor="middle" ' +
               'class="grafico">Altitud (m)</text>')
    svg.append(f'  <text x="{width / 2}" y="{height - 10}" text-anchor="middle" ' +
               'class="grafico">Hitos</text>')

    # Título
    svg.append('  <!-- Título -->')
    svg.append(f'  <text x="{width / 2}" y="30" text-anchor="middle" class="titulo">' +
               f'Perfil de Altimetría: {nombre_ruta}</text>')

    # Cerrar SVG
    svg.append('</svg>')

    # Guardar archivo
    nombre_archivo = f"altimetria_{sanitize_filename(nombre_ruta)}.svg"
    try:
        with open(nombre_archivo, "w", encoding="utf-8") as f:
            f.write("\n".join(svg))
        return True
    except Exception as e:
        print(f"    [ERROR] No se pudo escribir {nombre_archivo}: {e}")
        return False


def main():
    """
    Función principal: procesa rutas.xml y genera archivos SVG de altimetría
    """
    print("=" * 60)
    print("GENERADOR DE GRÁFICOS SVG DE ALTIMETRÍA A PARTIR DE RUTAS.XML")
    print("=" * 60)

    # Verificar que rutas.xml existe
    if not os.path.exists('rutas.xml'):
        print("[ERROR] No se encontró el archivo rutas.xml")
        sys.exit(1)

    try:
        # Parsear el archivo XML
        tree = ET.parse("rutas.xml")
        root = tree.getroot()
    except ET.ParseError as e:
        print(f"[ERROR] Error al parsear rutas.xml: {e}")
        sys.exit(1)

    # Buscar todas las rutas
    rutas = root.findall("ruta")
    print(f"\nSe encontraron {len(rutas)} rutas en rutas.xml\n")

    if len(rutas) == 0:
        print("[ADVERTENCIA] No hay rutas en rutas.xml")
        return

    # Procesar cada ruta
    archivos_creados = 0
    for idx, ruta in enumerate(rutas, 1):
        try:
            # Extraer datos de la ruta
            nombre_ruta = ruta.find("nombre").text
            print(f"[{idx}] Procesando ruta: {nombre_ruta}")

            # Extraer altitudes de los hitos y nombres de hitos
            puntos = []
            nombres_hitos = []
            hitos = ruta.findall("hitos/hito")

            if len(hitos) == 0:
                print("    [ADVERTENCIA] No hay hitos en esta ruta")
                continue

            for hito in hitos:
                try:
                    coords = hito.find("coordenadasHito")
                    if coords is None:
                        print(f"    [ADVERTENCIA] Sin coordenadas en hito")
                        continue

                    try:
                        altitud = float(coords.find("altitud").text)
                        puntos.append(altitud)
                        nombres_hitos.append(hito.find("nombreHito").text)
                    except (ValueError, TypeError) as e:
                        print(f"    [ADVERTENCIA] Altitud inválida: {e}")
                        continue

                except Exception as e:
                    print(f"    [ERROR] Error procesando hito: {e}")
                    continue

            # Generar SVG
            if puntos:
                if generar_svg_altimetria(nombre_ruta, puntos, nombres_hitos):
                    nombre_archivo = f"altimetria_{sanitize_filename(nombre_ruta)}.svg"
                    print(f"    [OK] Creado: {nombre_archivo}")
                    archivos_creados += 1
            else:
                print("    [ADVERTENCIA] No hay altitudes válidas para graficar")

        except Exception as e:
            print(f"[ERROR] Error procesando ruta #{idx}: {e}")
            continue

    print("\n" + "=" * 60)
    print(f"PROCESO COMPLETADO: Se crearon {archivos_creados} archivos SVG")
    print("=" * 60)


if __name__ == "__main__":
    main()