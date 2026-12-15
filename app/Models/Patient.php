<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Patient extends Model
{
    protected $fillable = ['no_rm','name','birth_date','sex'];
}
