#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
xml2kml.py - Generador de archivos KML a partir de XML de rutas

Descripción:
    Este script procesa el archivo rutas.xml y genera un archivo KML
    para cada ruta que contiene los hitos como puntos (Placemark)
    y una línea (LineString) que conecta todos los hitos.

Uso:
    python3 xml2kml.py

Salida:
    - ruta_<nombre_ruta>.kml (uno por cada ruta en rutas.xml)

@version 2.0 2025
@author Iyán Díaz Pereda
"""

import xml.etree.ElementTree as ET
import os
import sys


class Kml:
    """
    Clase para generar archivos KML (Keyhole Markup Language)
    Utilizada para visualizar datos geográficos en aplicaciones como Google Maps
    """

    def __init__(self):
        """
        Inicializa el documento KML con el elemento raíz y espacio de nombres
        """
        self.raiz = ET.Element(
            'kml',
            xmlns="http://www.opengis.net/kml/2.2"
        )
        self.doc = ET.SubElement(self.raiz, 'Document')

    def addPlacemark(self, nombre, descripcion, longitud, latitud, altitud, modoAltitud):
        """
        Añade un marcador (punto) al documento KML

        Args:
            nombre (str): Nombre del punto
            descripcion (str): Descripción del punto
            longitud (float): Longitud en coordenadas WGS84
            latitud (float): Latitud en coordenadas WGS84
            altitud (float): Altitud en metros
            modoAltitud (str): Modo de altitud ('relativeToGround', 'absolute', etc.)
        """
        pm = ET.SubElement(self.doc, 'Placemark')
        ET.SubElement(pm, 'name').text = nombre
        ET.SubElement(pm, 'description').text = descripcion
        
        punto = ET.SubElement(pm, 'Point')
        ET.SubElement(punto, 'coordinates').text = f'{longitud},{latitud},{altitud}'
        ET.SubElement(punto, 'altitudeMode').text = modoAltitud

    def addLineString(self, nombre, extrude, tessellation, listaCoordenadas,
                      modoAltitud, color, ancho):
        """
        Añade una línea (ruta) al documento KML

        Args:
            nombre (str): Nombre de la ruta
            extrude (str): '1' para extrusión, '0' para no
            tessellation (str): '1' para teselación, '0' para no
            listaCoordenadas (str): Coordenadas en formato 'lon,lat,alt\n...'
            modoAltitud (str): Modo de altitud
            color (str): Color en formato AABBGGRR hexadecimal
            ancho (str): Ancho de la línea en píxeles
        """
        ET.SubElement(self.doc, 'name').text = nombre
        pm = ET.SubElement(self.doc, 'Placemark')
        
        ls = ET.SubElement(pm, 'LineString')
        ET.SubElement(ls, 'extrude').text = extrude
        ET.SubElement(ls, 'tessellation').text = tessellation
        ET.SubElement(ls, 'coordinates').text = listaCoordenadas
        ET.SubElement(ls, 'altitudeMode').text = modoAltitud

        estilo = ET.SubElement(pm, 'Style')
        linea = ET.SubElement(estilo, 'LineStyle')
        ET.SubElement(linea, 'color').text = color
        ET.SubElement(linea, 'width').text = ancho

    def escribir(self, nombreArchivoKML):
        """
        Escribe el documento KML a un archivo

        Args:
            nombreArchivoKML (str): Ruta del archivo de salida
        """
        arbol = ET.ElementTree(self.raiz)
        # Indentar el árbol para mejorar legibilidad
        try:
            ET.indent(arbol)
        except AttributeError:
            # En versiones viejas de Python, indent no existe
            pass
        arbol.write(nombreArchivoKML, encoding='utf-8', xml_declaration=True)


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


def main():
    """
    Función principal: procesa rutas.xml y genera archivos KML
    """
    print("=" * 60)
    print("GENERADOR DE ARCHIVOS KML A PARTIR DE RUTAS.XML")
    print("=" * 60)

    # Verificar que rutas.xml existe
    if not os.path.exists('rutas.xml'):
        print("[ERROR] No se encontró el archivo rutas.xml")
        sys.exit(1)

    try:
        # Parsear el archivo XML
        tree = ET.parse('rutas.xml')
        root = tree.getroot()
    except ET.ParseError as e:
        print(f"[ERROR] Error al parsear rutas.xml: {e}")
        sys.exit(1)

    # Buscar todas las rutas
    rutas = root.findall('ruta')
    print(f"\nSe encontraron {len(rutas)} rutas en rutas.xml\n")

    if len(rutas) == 0:
        print("[ADVERTENCIA] No hay rutas en rutas.xml")
        return

    # Procesar cada ruta
    archivos_creados = 0
    for idx, ruta in enumerate(rutas, 1):
        try:
            # Extraer datos de la ruta
            nombre_ruta = ruta.find('nombre').text
            print(f"[{idx}] Procesando ruta: {nombre_ruta}")

            # Crear nuevo KML para esta ruta
            kml = Kml()

            # Extraer hitos
            hitos = ruta.findall('hitos/hito')
            coordenadas_linea = []

            if len(hitos) == 0:
                print("    [ADVERTENCIA] No hay hitos en esta ruta")
                continue

            for hito in hitos:
                try:
                    nombre_hito = hito.find('nombreHito').text
                    descripcion_hito = hito.find('descripcionHito').text

                    coords = hito.find('coordenadasHito')
                    if coords is None:
                        print(f"    [ADVERTENCIA] No hay coordenadas para hito: {nombre_hito}")
                        continue

                    try:
                        longitud = float(coords.find('longitud').text)
                        latitud = float(coords.find('latitud').text)
                        altitud = float(coords.find('altitud').text)
                    except (ValueError, TypeError) as e:
                        print(f"    [ERROR] Coordenadas inválidas para {nombre_hito}: {e}")
                        continue

                    # Añadir punto del hito
                    kml.addPlacemark(nombre_hito, descripcion_hito,
                                   longitud, latitud, altitud, 'relativeToGround')

                    # Guardar coordenadas para la línea
                    coordenadas_linea.append(f"{longitud},{latitud},{altitud}")

                except Exception as e:
                    print(f"    [ERROR] Error procesando hito: {e}")
                    continue

            # Crear línea que conecta todos los hitos
            if len(coordenadas_linea) > 1:
                # Cerrar la ruta volviendo al primer punto
                coordenadas_linea.append(coordenadas_linea[0])
                coords_str = "\n".join(coordenadas_linea)

                kml.addLineString(
                    f"Ruta: {nombre_ruta}",
                    "1",
                    "1",
                    coords_str,
                    'relativeToGround',
                    '#ff0000ff',  # Rojo en formato AABBGGRR
                    '2'
                )

            # Generar nombre del archivo
            nombre_archivo = f"ruta_{sanitize_filename(nombre_ruta)}.kml"

            try:
                # Escribir archivo
                kml.escribir(nombre_archivo)
                print(f"    [OK] Creado: {nombre_archivo}")
                archivos_creados += 1
            except Exception as e:
                print(f"    [ERROR] No se pudo escribir {nombre_archivo}: {e}")

        except Exception as e:
            print(f"[ERROR] Error procesando ruta #{idx}: {e}")
            continue

    print("\n" + "=" * 60)
    print(f"PROCESO COMPLETADO: Se crearon {archivos_creados} archivos KML")
    print("=" * 60)


if __name__ == "__main__":
    main()
