<?php

use Illuminate\Support\Facades\Route;

// --------------------------------------------------------- basic route ---------------------------------------------------------
Route::get("/get" , function(){
    $a = "welcome";
    return $a;
});

// ---------------------------------------------------------Routing Parameters ---------------------------------------------------

// Route::get("user/{name}/{id}" , function($name , $id){
//     return "Hello " . $name . " <br> id " . $id;
// });

// ---------------------------------------------------------Default Routing Parameters -----------------------------------------------
// Route::get("user/{f}/{l?}" , function($f , $l = "RAJ"){
//     return "hello " . $f . " " . $l;
// });

// ---------------------------------------------------------optional Routing Parameters ---------------------------------------------

Route::get("user/{f}/{l?}" , function($f , $l = null){
    return "hello " . $f . " " . $l;
});

Route::get("num/{n}" , function($n){
    if($n % 2 == 0) return "EVEN";
    else return "ODD";
});

Route::get("/arr" , function(){
    return [1,2,3,4,5];
});

// ---------------------------------------------------------Routing Arrays ---------------------------------------------------------

Route::get("arr2" , function(){
    return ["name" => 'Abhi' , "age" => 21];
});

Route::get("arr3" , function(){
    $data = ["name" => "Abhi" , "age" => 21];
    echo "<ul>";
    echo "<li>". $data["name"] . "</li>";
    echo "<li>". $data["age"] . "</li>";
    echo "<ul>";
});

Route::get("arr4" , function(){
    $data = ["Name" => "abhi" , "age"=>201];
    foreach($data as $value){
        echo "<li>" .$value. "</li>";
    }
    echo "<ul>";
});

// ------------------------------------------------------- sending data to view file -------------------------------------------------
Route::get("new" , function(){
    return view('new1' , ["name" =>"Abhishak" , "course" => "MVC"]);
});

Route::get("new1" , function(){
    $name = "abhishak";
    $age = 21;

    return view("new1" , compact("name" , "age"));
});

Route::get("role/{user}" , function($user){
    if($user == "admin"){
        return "ADMIN";
    }else{
        return "GENERAL USER";
    }
});

// ------------------------------------------------------- redirecting -------------------------------------------------

Route::get("re" , function(){
    return "Hello bachooo";
});

Route::get("re1" , function(){
    return redirect("re");
});

// ------------------------------------------------------- redirecting parameter routes-------------------------------------------------

Route::get("red/{name?}" , function($name = null){
    return "Hello, $name";
});

Route::get("redii/{name?}" , function($name = null){
    return redirect("red/$name");
});

// ------------------------------------------------------- header -------------------------------------------------

Route::get("head" , function(){
    return response("Header added")
        ->header("Content-Type" , "text/plain")
        ->header("Course" , "Laravel");
});

// ------------------------------------------------------- cookie -------------------------------------------------

Route::get("set", function(){
    return response("SET")->cookie("name" , "ACC" , 60);
});

use Illuminate\Http\Request;
Route::get("get", function(Request $request){
    return $request->cookie("name");
});

// Route::get("del" , function(){
//     return response("Deleted")->cookie("name" , null , -1);
// });

Route::get('/deletecookie', function () {
    return response("Cookie Deleted")
            ->withoutCookie('name');
});

// ------------------------------------------------------- json -------------------------------------------------

Route::get('js' , function(){
    return response()->json([
        "name" => "AC",
        "age" => 21,
        "course" => "Laravel"
    ]);
});

// |--------------------------------------------------------------------------
// | UNIT - 3
// |--------------------------------------------------------------------------

// ------------------------------------------------------- Named routes -------------------------------------------------
Route::get("dashboard/public/profile" , function(){
    return view("new1");
})->name("profile");

Route::get("redir" , function(){
    return redirect()->route("profile");
});

Route::get("std/{id}" , function($id){
    return "Student id $id"; 
})->name("id");

Route::get("redir1" , function(){
    return redirect()->route("id" , ["id" => 123]);
});

// ------------------------------------------------------- route groups -------------------------------------------------
Route::group([], function () {

    Route::get('/users/dashboard', function () {
        return "Users Dashboard";
    });

    Route::get('/users/profile', function () {
        return "Users Profile";
    });

});

// ------------------------------------------------------- Route Prefixing -------------------------------------------------
Route::prefix("seller")->group(function(){
    Route::get("dashboard" , function(){
        return "Seller Dashboard";
    });
    Route::get("profile" , function(){
        return "Seller Profile";
    });
    Route::get("settings" , function(){
        return "Seller Settings";
    });
});

//------------------------------------------------------- Domain Routing -------------------------------------------------
// URL: http://admin.localhost:8000/dashboard

Route::domain('admin.localhost')->group(function () {
    Route::get('dashboard', function () {
        return 'Admin Dashboard';
    });
    
    Route::get("profile" , function(){
        return "Admin Abhishak Profile";
    });
    Route::get("settings" , function(){
        return "Admin Settings";
    });
});

// --------------------------------------------------------- Controllers -------------------------------------------------
use App\Http\Controllers\UserController;
Route::get("myctrl" , [UserController::class, "index"]);

Route::get('getuserdetail/{name}' , [UserController::class , "get"]);

Route::get("send" , [UserController::class , "send"]);

// form data
// Route::get("form1" , [UserController::class , "formdata"]);
// Route::post("submitdata" , [UserController::class , "submitdata"]);

// ------------------------------------------------------- middleware -------------------------------------------------   
// Normal middleware -- we use alias in bootstrap/app.php to apply middleware to specific routes
// Route::get('/vote/{age}', function ($age) {
//     return "You are $age years old. You can vote!";
// })->middleware('age');

// Global middleware  ---- /vote?age=15 --- we use append in bootstrap/app.php to apply middleware to all routes
// Route::get('/vote', function () {
//     return 'You can vote!';
// });

// Group Middleware
Route::middleware(['age', 'country'])->group(function () {

    Route::get('/vote/{age}/{country}', function ($age, $country) {
        return 'You can vote!';
    });

});

// ---------------------------------------------------------- Where clause -------------------------------------------------
Route::get('/user1/{name}', function ($name) {
    return "Hello, $name";
})->where('name', '[A-Za-z]+'); 

Route::get('/user2/{id}', function ($id) {
    return "User ID: $id";
})->where('id', '[0-9]+');

Route::get('user3/{id}' , function($id){
    return "My id is $id";
})->where("id" , '[a-zA-Z0-9]+');

//----------------------------------------------------------- URL Generation -------------------------------------------------
Route::get('/profile1', function () {
    return url()->current();
});

// Asset URLs -------- also used in blade file to generate url for assets like css and js files
Route::get('/assets', function () {
    return asset('css/style.css');
});

// |--------------------------------------------------------------------------
// | UNIT - 4
// |--------------------------------------------------------------------------

// ------------------------------------------------------- Uploaded Files -------------------------------------------------
use App\Http\Controllers\FileController;
Route::get("upload" , [FileController::class , "show"]);
Route::post("uploaded-data" , [FileController::class , "store"]);

// --------------------------------------------------------- SESSION -----------------------------------------------------
Route::get('set-session' , function(Request $req){
    $name = $req->session()->put('name','AC');
    return 'Session Set';
});

Route::get('get-session' , function(Request $req){
    $name = $req->session()->get('name');
    return 'get Session: ' . $name;
});

Route::get("d-session" , function(Request $req){
    $req->session()->forget('name');
    return "Session deleted";
});

Route::get('del-session' , function(Request $req){
    $req->session()->flush();
    return "All session deleted"; 
});


// --------------------------------------------------------- MAIL -----------------------------------------------------
use Illuminate\Support\Facades\Mail;

Route::get('/send-mail', function () {
    
    Mail::raw('This is a test email from my Laravel application.', function ($message) {
        $message->to('abhishak1305@gmail.com')
                ->subject('Testing Laravel Mail');
    });

    return "Email has been sent!";
});

// mail using controller
use App\Http\Controllers\ContactController;
Route::get('/contact', [ContactController::class, 'showForm']);
Route::post('/send-email', [ContactController::class, 'send']);

// --------------------------------------------------------- Localization -----------------------------------------------------
// 1. Home Page Route
Route::get('/lang', function () {
    // Look for a language in the session. If none exists, default to English ('en')
    $currentLang = session('locale', 'en'); 
    
    // Tell Laravel to use this language
    App::setLocale($currentLang);

    return view('welcome');
});

// 2. Language Switcher Route
Route::get('/lang/{locale}', function ($locale) {
    // Save the chosen language into the browser session
    session(['locale' => $locale]);

    // Send the user back to the page they were just looking at
    return redirect()->back();
});

// |--------------------------------------------------------------------------
// | UNIT - 5
// |--------------------------------------------------------------------------

use App\Http\Controllers\FormController;

Route::get("form-data" , [FormController::class , "show"]);
Route::post("submit-data" , [FormController::class , "store"]);

// @yield, @section, @extends, and @include are blade directives used in 
// Laravel's Blade templating engine to manage layouts and content sections in views.


// |--------------------------------------------------------------------------
// | UNIT - 6
// |--------------------------------------------------------------------------

// ------------------------------------------------- CRUD using Eloquent ORM -------------------------------------------------
use App\Models\Customer;
// 1. CREATE
Route::get('/customer/create', function () {
    $customer = Customer::create([
        'name' => 'John Doe',
        'age' => 28,
        'phone' => '1234567890',
        'city' => 'New York'
    ]);

    return "Customer created successfully! ID: " . $customer->id . ". Check your SQLite Viewer now.";
});

// 2. READ ALL
Route::get('/customers', function () {
    $customers = Customer::all();
    return response()->json($customers);
});

// 3. READ ONE
Route::get('/customer/{id}', function ($id) {
    $customer = Customer::findOrFail($id);
    return response()->json($customer);
});

// 4. UPDATE
Route::get('/customer/update/{id}', function ($id) {
    $customer = Customer::findOrFail($id);
    
    $customer->update([
        'name' => 'John Updated',
        'city' => 'Los Angeles'
    ]);

    return "Customer ID " . $id . " has been updated. Refresh your SQLite Viewer!";
});

// 5. DELETE
Route::get('/customer/delete/{id}', function ($id) {
    $customer = Customer::findOrFail($id);
    $customer->delete();

    return "Customer ID " . $id . " was deleted from the database. Refresh your SQLite Viewer!";
});

// ------------------------------------------------- CRUD using Query Builder-------------------------------------------------
use Illuminate\Support\Facades\DB;
// 1. CREATE
Route::get('/query/create', function (Request $request) {
    // 1. Manually grab values from the browser URL parameters
    $name = $request->query('name', 'Default Name');
    $age = $request->query('age', 30);
    $phone = $request->query('phone', '0000000000');
    $city = $request->query('city', 'Unknown City');

    // 2. Execute the manual database insert instruction
    $inserted = DB::table('customer')->insert([
        'name' => $name,
        'age' => $age,
        'phone' => $phone,
        'city' => $city,
        'created_at' => now(), // Manual timestamp instruction
        'updated_at' => now()  // Manual timestamp instruction
    ]);

    if ($inserted) {
        return "SUCCESS: New customer record created successfully! Check your SQLite Viewer.";
    }
    return "ERROR: Failed to insert data.";
});

// 2. READ ALL
Route::get('/query/all', function () {
    // 1. Run the database selection instruction
    $customers = DB::table('customer')->get();

    // 2. If table is completely empty, handle it manually
    if ($customers->isEmpty()) {
        return "The customer table is currently empty. Try running the create route first!";
    }

    // 3. Return raw data formatted as clean JSON text
    return response()->json($customers);
});

// 3. READ ONE
Route::get('/query/show/{id}', function ($id) {
    // 1. Target the specific record using a where clause instruction
    $customer = DB::table('customer')->where('id', $id)->first();

    // 2. Manual 404 Error management
    if (!$customer) {
        return response("Customer with ID " . $id . " does not exist in the database.", 404);
    }

    return response()->json($customer);
});

// 4. UPDATE
Route::get('/query/update/{id}', function (Request $request, $id) {
    // 1. Look for the new city value in the URL parameters
    $newCity = $request->query('city');

    if (!$newCity) {
        return "ERROR: Please append a new city parameter to the URL. (e.g., ?city=Chicago)";
    }

    // 2. Run the update query instruction
    $affectedRows = DB::table('customer')
        ->where('id', $id)
        ->update([
            'city' => $newCity,
            'updated_at' => now() // Manually update the modified time tracking
        ]);

    // 3. Evaluate if the row actually existed to be updated
    if ($affectedRows > 0) {
        return "SUCCESS: Customer ID " . $id . " has been updated to " . $newCity . ". Refresh your SQLite Viewer!";
    }
    
    return "UPDATE FAILED: No record found with ID " . $id;
});

// 5. DELETE
Route::get('/query/delete/{id}', function ($id) {
    // 1. Execute the manual deletion instruction bound by a where constraint
    $deletedRows = DB::table('customer')->where('id', $id)->delete();

    // 2. Check if anything was actually deleted
    if ($deletedRows > 0) {
        return "SUCCESS: Customer ID " . $id . " has been completely deleted from your SQLite database.";
    }

    return "DELETE FAILED: Could not find a customer with ID " . $id . " to remove.";
});

// ------------------------------------------------- CRUD using MongoDB -------------------------------------------------

// 1. CREATE
Route::get('/mongo/create', function (Request $request) {
    $customer = Customer::create([
        'name' => $request->query('name', 'Anonymous'),
        'age' => (int) $request->query('age', 30),
        'phone' => $request->query('phone', '555-555-5555'),
        'city' => $request->query('city', 'Unknown')
    ]);

    return "MongoDB Document Created! MongoDB generated a unique Hexadecimal ID: " . $customer->id;
});

// 2. READ ALL
Route::get('/mongo/all', function () {
    $customers = Customer::all();
    return response()->json($customers);
});

// 3. READ ONE
Route::get('/mongo/show/{id}', function ($id) {
    $customer = Customer::findOrFail($id);
    return response()->json($customer);
});

// 4. UPDATE
Route::get('/mongo/update/{id}', function (Request $request, $id) {
    $customer = Customer::findOrFail($id);
    
    $customer->update([
        'city' => $request->query('city', 'Default City')
    ]);

    return "MongoDB Document with ID " . $id . " successfully updated!";
});

// 5. DELETE
Route::get('/mongo/delete/{id}', function ($id) {
    $customer = Customer::findOrFail($id);
    $customer->delete();

    return "MongoDB Document with ID " . $id . " has been deleted permanently.";
});
