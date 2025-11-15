<?php
namespace App\Models;

use CodeIgniter\Model;

class BiodataModel extends Model
{
    protected $table = 'biodata';
    protected $allowedFields = ['full_name','phone','email','location','summary'];
}
