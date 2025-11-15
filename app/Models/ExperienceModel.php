<?php
namespace App\Models;

use CodeIgniter\Model;

class ExperienceModel extends Model
{
    protected $table = 'experience';
    protected $allowedFields = ['title','company','location','start_date','end_date','description','order_index'];
}
