<?php

/**
 * Obtiene una lista de tareas.
 *
 * @author David Gonzalez
 * @version 1.0
 * @return array
 */
function obtenerTareas() {
    return [
        "Estudiar Git",
        "Documentar con phpDocumentor",
        "Subir proyecto a GitHub"
    ];
}

/**
 * Cuenta las tareas.
 *
 * @author David Gonzalez
 * @version 1.0
 * @param array $tareas
 * @return int
 */
function contarTareas(array $tareas) {
    return count($tareas);
}

/**
 * Añade una nueva tarea.
 *
 * @param array $tareas
 * @param string $nuevaTarea
 * @return array
 */
function anadirTarea(array $tareas, string $nuevaTarea) {
    $tareas[] = $nuevaTarea;
    return $tareas;
}