<?php
namespace App\Models;

use CodeIgniter\Model;

class PortfolioModel extends Model
{
    protected $table = 'portfolio';
    protected $allowedFields = ['title','description','year','link','order_index'];
}
