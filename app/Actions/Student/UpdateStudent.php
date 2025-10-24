<?php

namespace App\Actions\Student;

use App\Models\Student;

class UpdateStudent {

    public function execute(Student $student, array $inputs=[])
    {
        $student = $student->update($inputs);

        return $student;
    }
}