<?php

namespace Framework;

use App\controllers\ErrorController;

class Router
{
  protected $routes = [];


  /**
   * Register a route
   * 
   * @param string $method
   * @param string $uri
   * @param string $action
   */

  public function registerRoute($method, $uri, $action)
  {

    // $arr = explode('@', $action);
    list($controller, $controllerMethod) = explode('@', $action);
    // inspectAndDie($controllerMethod);

    $this->routes[] = [
      'method' => strtoupper($method),
      'uri' => $uri,
      'controller' => $controller,
      'controllerMethod' => $controllerMethod,
    ];
  }


  /**
   * Add a GET request
   * 
   * @param string $uri
   * @param string $controller
   * @return void
   */

  public function get($uri, $controller)
  {
    $this->registerRoute('GET', $uri, $controller);
  }

  /**
   * Add a POST request
   * 
   * @param string $uri
   * @param string $controller
   * @return void
   */

  public function post($uri, $controller)
  {
    $this->registerRoute('POST', $uri, $controller);
  }

  /**
   * Add a PUT request
   * 
   * @param string $uri
   * @param string $controller
   * @return void
   */

  public function put($uri, $controller)
  {
    $this->registerRoute('PUT', $uri, $controller);
  }

  /**
   * Add a DELETE request
   * 
   * @param string $uri
   * @param string $controller
   * @return void
   */

  public function delete($uri, $controller)
  {
    $this->registerRoute('DELETE', $uri, $controller);
  }

  /**
   * Load the Error Page
   * @param int
   * 
   * @return void
   */

  public function error($httpCode = 404)
  {
    http_response_code($httpCode);

    loadView("error/$httpCode");
    exit;
  }

  /**
   * Route the Request
   * 
   * @param string $uri
   * @param string $method
   * @return void
   */

  public function route($uri)
  {
    $requestMethod = $_SERVER['REQUEST_METHOD'];

    // inspectAndDie($uri);
    //check for _method input
    if ($requestMethod === 'POST' && isset($_POST['_method'])) {
      //override the request method with the value of _method
      $requestMethod = strtoupper($_POST['_method']);
    }

    foreach ($this->routes as $route) {

      // Split the current URI into segments
      $uriSegments = explode('/', trim($uri, '/'),);
      // inspectAndDie($uriSegments[1]);

      // Split the current route URI into segments 
      $routeSegements = explode('/', trim($route['uri'], '/'));
      // inspectAndDie($routeSegements);

      $match = true;

      if (count($uriSegments) === count($routeSegements) && strtoupper($route['method']) === $requestMethod) {
        $params = [];

        $match = true;

        for ($i = 0; $i < count($uriSegments); $i++) {
          // If the URIs do not match and theres' no param
          if ($routeSegements[$i] !== $uriSegments[$i] && !preg_match('/\{(.+?)\}/', $routeSegements[$i])) {
            $match = false;
            break;
          }

          // Check for the param and add to $prams array
          if (preg_match('/\{(.+?)\}/', $routeSegements[$i], $matches)) {
            // inspect($matches[1]);
            // inspect($uriSegments[$i]);
            $params[$matches[1]] = $uriSegments[$i];
            // inspectAndDie($params);
          }
        }

        if ($match) {
          // Extract controller and controllerMethod
          $controller = 'App\\Controllers\\' . $route['controller'];
          $controllerMethod = $route['controllerMethod'];

          // Instantiate the controller and call the method
          $controllerInstance = new $controller();
          $controllerInstance->$controllerMethod($params);
          return;
        }
      }
    }

    // if no route matched, load the 404 error page
    // $this->error();
    ErrorController::notFound();
  }
}
