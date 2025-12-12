<?php

namespace  App\controllers;

use Framework\Authorization;
use Framework\Database;
use Framework\Session;
use Framework\Validation;

class ListingController
{

  protected $db;

  public function __construct()
  {
    $config = require basePath('config/db.php');
    $this->db = new Database($config);
  }

  /**
   * Show All Listings
   * 
   * @return void
   */

  public function index()
  {
    // inspectAndDie(Validation::string('techwarea', 5, 8));
    // inspectAndDie(Validation::email('test@gmail.com'));
    // inspectAndDie(Validation::match('12345', '12345'));

    $listings = $this->db->query('SELECT * FROM listings ORDER BY created_at DESC')->fetchAll();


    loadView('listings/index', [
      'listings' => $listings,
    ]);
  }

  /**
   * Show the Listings create form
   * 
   * @return void
   */
  public function create()
  {
    loadView('listings/create');
  }

  public function show($params)
  {
    // $id = $_GET['id'] ?? '';
    $id = $params['id'] ?? '';

    $params = [
      'id' => $id,
    ];

    $listing = $this->db->query('SELECT * FROM listings WHERE id = :id', $params)->fetch();

    // Check if Listing exist
    if (!$listing) {
      ErrorController::notFound('Listing not found!🥲');
      return;
    }

    loadView('listings/show', [
      'listing' => $listing,
    ]);
  }


  /**
   * Store data in database (Listing)
   * 
   * @return void
   */

  public function store()
  {
    $allowedFields = ['title', 'description', 'salary', 'tags', 'company', 'address', 'city', 'state', 'phone', 'email', 'requirements', 'benefits'];

    $newListingData = array_intersect_key($_POST, array_flip($allowedFields));
    // $newListingData['user_id'] = 1;
    $newListingData['user_id'] = Session::get('user')['id'];

    $newListingData = array_map('sanitize', $newListingData);

    $requiredFields = ['title', 'description', 'salary', 'email', 'city', 'state'];

    $errors = [];

    foreach ($requiredFields as $field) {
      // inspectAndDie($newListingData[$field]);
      if (empty($newListingData[$field]) || !Validation::string($newListingData[$field])) {
        $errors[$field] = ucfirst($field) . ' is required!🥲';
      }
    }
    // inspectAndDie($newListingData);
    // inspectAndDie($errors);
    if (!empty($errors)) {
      loadView('listings/create', [
        'errors' => $errors,
        'listing' => $newListingData,
      ]);
    } else {
      // echo 'Success';
      $fields = [];
      foreach ($newListingData as $field => $value) {
        $fields[] = $field;
      }

      $fields = implode(', ', $fields);

      foreach ($newListingData as $field => $value) {
        // Convert empty strigns to null
        if ($value = '') {
          $newListingData[$field] = null;
        }
        $values[] = ':' . $field;
      }

      $values = implode(', ', $values);

      $query = "INSERT INTO listings ({$fields}) VALUES({$values})";
      // inspectAndDie($query);

      $this->db->query($query, $newListingData);

      // $_SESSION['success_message'] = 'Listing Created Successfully!😃';
      Session::setFlashMessage('success_message', 'Listing Created Successfully!😃');

      redirect('/listings');
    }
  }

  public function destroy($params)
  {
    $id = $params['id'];

    $params = [
      'id' => $id,
    ];

    $listing = $this->db->query("SELECT * FROM listings WHERE id = :id", $params)->fetch();

    if (!$listing) {
      ErrorController::notFound('Listing not found!🥲');
      return;
    }

    if (!Authorization::isOwner($listing->user_id)) {
      Session::setFlashMessage('error_message', 'You are not authorized to delete this Listing!😡');

      return redirect('/listings/' . $listing->id);
    }

    $this->db->query('DELETE FROM listings WHERE id = :id', $params);


    Session::setFlashMessage('success_message', 'Listing Deleted Successfully!😌');

    redirect('/listings');
  }

  /**
   * Edit a listing
   * 
   * @param array $params
   * @return void
   */

  public function edit($params)
  {
    $id = $params['id'] ?? '';

    $params = [
      'id' => $id,
    ];

    $listing = $this->db->query('SELECT * FROM listings WHERE id = :id', $params)->fetch();

    // Check if Listing exist
    if (!$listing) {
      ErrorController::notFound('Listing not found!🥲');
      return;
    }

    if (!Authorization::isOwner($listing->user_id)) {
      Session::setFlashMessage('error_message', 'You are not allowed to edit this Listing!😡');

      return redirect('/listings/' . $listing->id);
    }

    loadView('listings/edit', [
      'listing' => $listing,
    ]);
  }

  /**
   * Update a Listing
   * 
   * @param array @params
   * @return void
   */

  public function update($params)
  {
    $id = $params['id'] ?? '';

    $params = [
      'id' => $id,
    ];

    $listing = $this->db->query('SELECT * FROM listings WHERE id = :id', $params)->fetch();

    // Check if Listing exist
    if (!$listing) {
      ErrorController::notFound('Listing not found!🥲');
      return;
    }

    $allowedFields = ['title', 'description', 'salary', 'tags', 'company', 'address', 'city', 'state', 'phone', 'email', 'requirements', 'benefits'];

    $upadateValues = [];

    $upadateValues = array_intersect_key($_POST, array_flip($allowedFields));

    $upadateValues = array_map('sanitize', $upadateValues);

    $requiredFields = ['title', 'description', 'salary', 'email', 'city', 'state'];

    $errors = [];

    foreach ($requiredFields as $field) {
      if (empty($upadateValues[$field]) || !Validation::string($upadateValues[$field])) {
        $errors[$field] = ucfirst($field) . ' is required!🥲';
      }
    }

    if (!empty($errors)) {
      loadView('listings/edit', [
        'listing' => $listing,
        'errors' => $errors,
      ]);
      exit;
    } else {
      // Submit to Database
      // echo 'Update Success';
      $upadateFields = [];

      foreach (array_keys($upadateValues) as $field) {
        $upadateFields[] = "{$field} = :{$field}";
      }
      $upadateFields = implode(', ', $upadateFields);
      // inspectAndDie($upadateFields);

      $updateQuery = "UPDATE listings SET $upadateFields WHERE id = :id";

      $upadateValues['id'] = $id;

      $this->db->query($updateQuery, $upadateValues);

      Session::setFlashMessage('success_message', 'Listing Updated Successfully!😃');

      redirect('/listings/' . $id);
    }
  }
}