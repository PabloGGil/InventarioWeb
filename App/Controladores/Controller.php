<?php
namespace App\Controladores;
abstract class Controller {
    
    // Método Helper para renderizar vistas
    protected function render(string $viewName, array $data = [], int $statusCode = 200) {
        
        // 1. Obtener datos globales que TODAS las vistas necesitan
        $globalData = [
            'currentUser' => "yo",
            'siteName'    => 'Mi Aplicación Web',
            'currentYear' => date('Y'),
            // 'flashMessages' => $this->getFlashMessages()
        ];

        // 2. Combinar datos globales con los datos específicos enviadas por el controlador hijo
        // (Los datos del controlador hijo tienen prioridad si hay duplicados)
        $finalData = array_merge($globalData, $data);

       // 3. Renderizar la plantilla usando PHP nativo (Output Buffering)
        $htmlContent = $this->renderTemplate($viewName, $finalData);

        // 4. Enviar la respuesta HTTP con el código de estado correspondiente
        http_response_code($statusCode);
        header('Content-Type: text/html; charset=utf-8');
        echo $htmlContent;
        exit();
    }
    private function renderTemplate(string $viewName, array $data): string {
        // Convierte las claves del arreglo en variables independientes en este ámbito
        // Ej: ['pageTitle' => 'Inicio'] crea la variable $pageTitle = 'Inicio'
        extract($data);
        $x=dirname(__DIR__,2);
        // Construir la ruta absoluta al archivo de la vista
        $viewFile =$x .'/public/Vista/'  . $viewName . '.php';

        if (!file_exists($viewFile)) {
            throw new \Exception("La vista '{$viewName}' no existe en la ruta: {$viewFile}");
        }

        // Iniciar el almacenamiento en búfer de salida
        ob_start();

        // Incluir el archivo de la vista. Las variables extraídas estarán disponibles aquí.
        include $viewFile;

        // Obtener el contenido del búfer y limpiarlo
        return ob_get_clean();
    }

}