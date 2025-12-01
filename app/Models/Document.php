<?php
// app/Models/Document.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title','content','author_id','status','published_at','archived_at',
    ];

    protected $dates = ['published_at','archived_at','deleted_at'];
}
