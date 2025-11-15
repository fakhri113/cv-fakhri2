<?php
namespace App\Models;

use CodeIgniter\Model;

class EducationModel extends Model
{
    protected $table = 'education';
    protected $allowedFields = ['institution', 'study_program', 'year_graduated', 'order_index'];
}
