<?php
namespace App\Services;

class ViewService
{
    /**
     * Render a view with the given data
     *
     * @param string $view The view file to render
     * @param array $data Data to pass to the view
     * @return void
     */
     public function render($view, $data = [])
    {
        // Extract data to make variables available in the view
        extract($data);

        // Include header
        include __DIR__ . '/../Views/partials/header.php';

        // Include the main view
        include __DIR__ . '/../Views/' . $view . '.php';

      // include terms and conditions page
      //  $viewPath = __DIR__ . '/../Views/pages/terms.php';

// if (file_exists($viewPath)) {
//     include_once $viewPath;  // Use include_once to prevent multiple inclusions
// } else {
//     echo "Error: View file not found at $viewPath";
//     // Or redirect to an error page, e.g., header('Location: /error');
// }


        // Include footer
        include __DIR__ . '/../Views/partials/footer.php';
    }

    
    /**
     * Render a view without header and footer
     *
     * @param string $view The view file to render
     * @param array $data Data to pass to the view
     * @return void
     */
    public function renderPartial($view, $data = [])
    {
        // Extract data to make variables available in the view
        extract($data);
        
        // Include the view
        include __DIR__ . "/../Views/{$view}.php";
    }
    
    /**
     * Send a JSON response
     *
     * @param array $data The data to send as JSON
     * @param int $statusCode HTTP status code
     * @return void
     */
    public function json($data, $statusCode = 200)
    {
        // Set the appropriate content type
        header('Content-Type: application/json');
        
        // Set the HTTP status code
        http_response_code($statusCode);
        
        // Output the JSON data
        echo json_encode($data);
        exit;
    }
}