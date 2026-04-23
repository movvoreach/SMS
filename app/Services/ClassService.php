<?php
namespace App\Services;

use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassService
{
     public function store(array $data)
    {
        $class = Classroom::create([
            'class_name' => $data['class_name'],
            'table'      => $data['table'],
            'status'     => $data['status'],
        ]);
        return $class;
    }
}
