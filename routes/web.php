<?php

use Illuminate\http\Response;
use Illuminate\Support\Facades\Route;

//Student
//id (string)
//first name (string)
//middle name (?string)
//last name (string)
//address (string)
//mobile (string)

//Route
// /students





class Task{
    public function __construct(
        public int $id,
        public string $title,
        public string $description,
        public ?string $long_description,
        public bool $completed,
        public string $created_at,
        public string $updated_at
    ){}
}

$tasks = [
    new Task(
    1,
    'Buy groceries',
    'Task 1 description',
    'Task 1 long description',
    false,
    '2023-03-01 12:00:00',
    '2023-03-01 12:00:00'
    ),
    new Task(
    2,
    'Sell kikiam',
    'Task 2 description',
    'Task 2 long description',
    false,
    '2023-03-01 12:00:00',
    '2023-03-01 12:00:00'
    ),
    new Task(
    3,
    'Drink milktea',
    'Task 3 description',
    'Task 3 long description',
    false,
    '2023-03-01 12:00:00',
    '2023-03-01 12:00:00'
    ),
    new Task(
    4,
    'Bake empanada',
    'Task 4 description',
    'Task 4 long description',
    false,
    '2023-03-01 12:00:00',
    '2023-03-01 12:00:00'
    ),
    new Task(
    5,
    'Feed my dog',
    'Task 5 description',
    'Task 5 long description',
    false,
    '2023-03-01 12:00:00',
    '2023-03-01 12:00:00'
    )
];

Route::get('/', function () {
    return redirect() -> route('task.all');
});

Route::get('/tasks', function () use ($tasks) {
    return view('index', [
        'tasks' => $tasks
    ]);
}) -> name('task.all');

Route::get('/tasks/{id}', function ($id) use ($tasks){
    $task = collect($tasks) -> firstWhere('id', $id);

    if(!$task){
        abort(Response::HTTP_NOT_FOUND);
    }

    return view('show', ['task'=> $task]);
}) -> name('task.show');

Route::get('/hello', function () {
    return 'Hello, world!';
}) -> name('greeting');

Route::get('/helo', function(){
    return redirect() -> route('greeting');
});

Route::get('/hey/{name?}', function ($name = null){
    if($name){
        return 'Hello, '.$name.'!';
    }else{
        return 'No name provided';
    }
    
});

Route::get('/hello/{name}/{age}', function ($name, $age){
    return 'Hello, '.$name.'! Your age is '.$age.'.';
});

Route::fallback(function (){
    return 'This page is an orphan.';
});

// /hi/firstName/middleName/lastName/age/address
// Hi! Your first name is <firstName>. Your middle name is <middleName>.
// Your last name is <lastName>. Your age is <age>. Your address is <address>.


// GET
// POST
// PUT
// DELETE