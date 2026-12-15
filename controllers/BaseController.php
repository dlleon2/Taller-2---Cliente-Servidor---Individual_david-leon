<?php

/**
 * Controlador Base
 *
 * Funciones comunes que usan los controladores de los módulos nuevos.
 * Todo se ejecuta en el SERVIDOR: valida la petición del CLIENTE,
 * verifica el token CSRF y redirige al CLIENTE con la respuesta.
 */

abstract class BaseController
{
    /**
     * Redirige al CLIENTE a otra acción (patrón Post/Redirect/Get).
     *
     * @param array<string, scalar> $params
     * @return never
     */
    protected function redirect(string $controller, string $action = 'index', array $params = []): void
    {
        $query = http_build_query(array_merge(['controller' => $controller, 'action' => $action], $params));
        header('Location: /index.php?' . $query);
        exit;
    }

    /**
     * SEGURIDAD: las acciones que modifican datos solo aceptan POST con token CSRF válido.
     */
    protected function requirePostWithCsrf(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            die('Método no permitido');
        }
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            die('Token CSRF inválido. Recargue la página e intente de nuevo.');
        }
    }

    /**
     * Lee un entero positivo de un arreglo (GET o POST). Devuelve null si no es válido.
     *
     * @param array<string, mixed> $source
     */
    protected function intParam(array $source, string $key): ?int
    {
        $value = filter_var($source[$key] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $value === false ? null : (int) $value;
    }

    /**
     * Valida que un valor numérico esté dentro de un rango.
     *
     * @param array<string, mixed> $data
     */
    protected function isNumberInRange(array $data, string $key, float $min, float $max): bool
    {
        if (!isset($data[$key]) || !is_numeric($data[$key])) {
            return false;
        }
        $number = (float) $data[$key];
        return $number >= $min && $number <= $max;
    }

    /**
     * Valida una fecha con formato Y-m-d.
     */
    protected function isValidDate(?string $value): bool
    {
        if ($value === null || $value === '') {
            return false;
        }
        $date = DateTime::createFromFormat('Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value;
    }
}
