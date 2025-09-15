<?php

use App\Models\Employee;
use App\Models\Department;
use App\Models\Region;
use App\Models\Country;
use App\Models\Location;
use App\Models\Job;
use App\Models\Dependent;

Route::get('/test-db', function (){
    return [
        'employees'   => Employee::with('department')->get(),
        'departments' => Department::with('employees')->get(),
        'regions'     => Region::with('countries')->get(),
        'countries'   => Country::with('locations')->get(),
        'locations'   => Location::with('departments')->get(),
        'jobs'        => Job::with('employees')->get(),
        'dependents'  => Dependent::with('employee')->get(),
    ];
    Route::get('/test-db', function () {
    return Employee::with('department')->get();
});
});

