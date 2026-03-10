<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
	use HasFactory;

	protected $table = 'vendors';

	protected $fillable = [
		'tanggal',
		'nama_pt',
		'nama_pekerjaan',
		'area_pekerjaan',
		'email',
		'tanggal_masuk',
		'pic',
		'jumlah_mp',
		'safety_officer_nama',
		'safety_officer_hp',
	];

	protected $casts = [
		'tanggal' => 'date',
		'jumlah_mp' => 'integer',
	];
}
