<?php

namespace App\Imports;
use App\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
class AlumniImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new User([
                "name" => $row["name"],
                "email" => $row["email"],
                "password" => Hash::make($row["password"]),
                "level" => $row["level"],
                "kode_prodi" => $row["kode_prodi"],
                "handphone" => $row["handphone"],
                "alamat" => $row["alamat"],
                "tempat_lahir" => $row["tempat_lahir"],
                "tanggal_lahir" => $row["tanggal_lahir"],
                "jenis_kelamin" => $row["jenis_kelamin"],
                "agama" => $row["agama"],
                "tahun_lulus" => $row["tahun_lulus"],
                "karya" => $row["karya"],
                "nim" => $row["nim"]
             
        ]);
    }
}
