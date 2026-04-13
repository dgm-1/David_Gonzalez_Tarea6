<?php

/**
 * Obtiene una lista de tareas predefinidas.
 *
 * Esta función devuelve un array con varias tareas de ejemplo
 * para mostrar el funcionamiento básico del proyecto.
 *
 * @author David Gonzalez
 * @version 1.0
 * @return array Lista de tareas disponibles.
 */
function obtenerTareas() {
    return [
        "Estudiar Git",
        "Documentar con phpDocumentor",
        "Subir proyecto a GitHub"
    ];
}

/**
 * Cuenta cuántas tareas hay en la lista.
 *
 * Recibe un array de tareas y devuelve el número total
 * de elementos almacenados.
 *
 * @author David Gonzalez
 * @version 1.0
 * @param array $tareas Lista de tareas.
 * @return int Número total de tareas.
 */
function contarTareas(array $tareas) {
    return count($tareas);
}