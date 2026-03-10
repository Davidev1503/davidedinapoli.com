<?php

namespace App\Core;

class View
{
    /**
     * @param string $viewName Nome della view (es. 'home')
     * @param array $data Dati da passare alla view
     * @param string $layout Nome del layout (es. 'main')
     * @return string L'HTML completo pronto per l'echo
     */
    public static function render(string $viewName, array $data = [], string $layout = 'main'): string
    {
        // 1. Estraiamo i dati per renderli disponibili come variabili
        extract($data);

        // 2. Iniziamo a catturare il contenuto della VIEW specifica
        ob_start();
        $viewPath = __DIR__ . '/../../views/' . $viewName . '.php';

        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            ob_end_clean();
            return "Errore: View [$viewName] non trovata.";
        }

        // Salviamo il contenuto specifico nella variabile $content
        // Questa variabile verrà usata dentro il file del layout
        $content = ob_get_clean();

        // 3. Iniziamo a catturare il LAYOUT
        ob_start();
        $layoutPath = __DIR__ . "/../../views/layouts/$layout.php";

        if (file_exists($layoutPath)) {
            // Qui 'require' caricherà il layout che vedrà sia $data che $content
            require $layoutPath;
        } else {
            // Se il layout non esiste, restituiamo almeno il contenuto della view
            ob_end_clean();
            return $content;
        }

        // 4. Restituiamo l'intero pacchetto (Layout + Content) come stringa
        return ob_get_clean();
    }
}