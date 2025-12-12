<?php

/**
 * Define BASE URL
 * 
 */
define('BASE_URL', '/workopia/public');


/**
 * Get the base path
 * 
 * @param string $path
 * @return string
 */
function basePath($path = '')
{
  return __DIR__ . '/' . $path;
}


/**
 * Load a View
 * 
 * @param string $name
 * @return void
 */

function loadView($name, $data = [])
{
  $viewPath = basePath("App/views/{$name}.view.php");

  if (file_exists($viewPath)) {
    extract($data);
    require $viewPath;
  } else {
    echo "View {$name} not found!";
  }
}


/**
 * Load a Partial
 * 
 * @param string $name
 * @return void
 */

function loadPartial($name, $data = [])
{
  $partialPath = basePath("App/views/partials/{$name}.php");

  if (file_exists($partialPath)) {
    extract($data);
    require $partialPath;
  } else {
    echo "Partial {$name} not found!";
  }
}


/**
 * Inspect a value
 * 
 * @param mixed $value
 * @return void
 */
function inspect($value)
{
  echo '<pre>';
  echo var_dump($value);
  echo '</pre>';
}


/**
 * Inspect a value and die
 * 
 * @param mixed $value
 * @return void
 */
function inspectAndDie($value)
{
  echo '<pre>';
  echo die(var_dump($value));
  echo '</pre>';
}


/**
 * Format Salary
 * 
 * @param string salary
 * @retrun string FommattedSalary
 */

function formatSalary($salary)
{
  return '$' . number_format($salary, 2);
}


/**
 * Sanitize Data
 * 
 * @param string $dirty
 * @return string
 */

function sanitize($dirty)
{
  return filter_var(trim($dirty), FILTER_SANITIZE_SPECIAL_CHARS);
}


/**
 * Redirect to a Given URL
 * 
 * @param string $url
 * @return void
 */

function redirect($url)
{
  header("Location: {$url}");
  exit;
}
